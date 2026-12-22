<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use App\Models\Order;
use App\Notifications\NewProductReviewNotification;
use App\Notifications\ReviewReplyNotification;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Store a new review for a product.
     */
    public function store(Request $request, $productId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:150',
            'comment' => 'nullable|string|max:1000',
        ]);

        $product = Product::findOrFail($productId);

        $existing = ProductReview::where('product_id', $productId)
            ->where('user_id', auth()->id())
            ->first();

        if ($existing) {
            $existing->update([
                'rating' => $request->rating,
                'title' => $request->title,
                'comment' => $request->comment,
            ]);

            $existing->load('product', 'user');

            // Notify the seller and product owner admin.
            if ($product->seller_id) {
                $seller = User::find($product->seller_id);

                if ($seller) {
                    $seller->notify(new NewProductReviewNotification($existing));
                }
            }

            if ($product->admin_id) {
                $admin = User::find($product->admin_id);

                if ($admin) {
                    $admin->notify(new NewProductReviewNotification($existing));
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Review updated successfully!',
                'review' => $existing->load('user'),
            ]);
        }

        $review = ProductReview::create([
            'product_id' => $productId,
            'user_id' => auth()->id(),
            'rating' => $request->rating,
            'title' => $request->title,
            'comment' => $request->comment,
        ]);

        $review->load('product', 'user');

        // Notify the seller and product owner admin.
        if ($product->seller_id) {
            $seller = User::find($product->seller_id);

            if ($seller) {
                $seller->notify(new NewProductReviewNotification($review));
            }
        }

        if ($product->admin_id) {
            $admin = User::find($product->admin_id);

            if ($admin) {
                $admin->notify(new NewProductReviewNotification($review));
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Review submitted successfully!',
            'review' => $review->load('user'),
        ]);
    }

    /**
     * Delete a review. Customers can only delete their own reviews.
     */
    public function destroy($id)
    {
        $review = ProductReview::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $review->delete();

        return response()->json([
            'success' => true,
            'message' => 'Review deleted successfully!',
        ]);
    }

    public function storeReply(Request $request, $reviewId)
    {
        $request->validate([
            'reply' => 'required|string|max:1000',
        ]);

        $review = ProductReview::with(['product', 'user'])
            ->findOrFail($reviewId);

        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        // Normalize role to avoid case-sensitive comparison issues.
        $role = strtolower(trim((string) $user->role));

        // Admin can reply to every review.
        $isAdmin = $role === 'admin';

        // Seller can reply only to reviews of their own products.
        $isSeller = $role === 'seller'
            && $review->product
            && (int) $review->product->seller_id === (int) $user->id;

        if (!$isAdmin && !$isSeller) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to reply to this review.',
            ], 403);
        }

        // Create or update the existing reply.
        $review->update([
            'reply' => $request->reply,
            'replied_by' => $user->id,
            'replied_at' => now(),
        ]);

        // Notify the customer who submitted the review.
        $review->user->notify(new ReviewReplyNotification($review));

        return response()->json([
            'success' => true,
            'message' => 'Reply posted successfully!',
            'review' => $review->load('repliedByUser'),
        ]);
    }

    /**
     * Get reviews for a specific product.
     */
    public function getProductReviews($productId)
    {
        $product = Product::findOrFail($productId);
        $user = auth()->user();

        $isAdmin = $user->role === 'admin';

        $isSeller = $user->role === 'seller'
            && (int) $product->seller_id === (int) $user->id;

        if (!$isAdmin && !$isSeller) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to view these reviews.',
            ], 403);
        }

        $reviews = $product->reviews()
            ->with(['user', 'repliedByUser'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'reviews' => $reviews,
        ]);
    }

    /**
     * Get reviews for the Admin or Seller review management page.
     */
    public function getAllReviewsForAdmin()
    {
        $user = auth()->user();

        if (!in_array($user->role, ['admin', 'seller'])) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized.',
            ], 403);
        }

        $query = ProductReview::with([
            'product',
            'user',
            'repliedByUser',
        ]);

        if ($user->role === 'seller') {
            // Only include products created by this seller.
            $query->whereHas('product', function ($productQuery) use ($user) {
                $productQuery->where('seller_id', $user->id);
            });
        }

        // Admin sees all reviews; Seller sees only their own product reviews.
        $reviews = $query->latest()->get();

        // Add buyer verification information.
        $reviews = $reviews->map(function ($review) {
            $hasPurchased = Order::where('user_id', $review->user_id)
                ->whereJsonContains('items_json', [
                    'id' => $review->product_id,
                ])
                ->exists();

            return array_merge(
                $review->toArray(),
                ['has_purchased' => $hasPurchased]
            );
        });

        return response()->json([
            'success' => true,
            'reviews' => $reviews->values(),
        ]);
    }
}
