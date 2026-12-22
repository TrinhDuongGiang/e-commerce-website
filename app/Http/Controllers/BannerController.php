<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Traits\CanProcessImages;

class BannerController extends Controller
{
    use CanProcessImages;

    public function index()
    {
        $adminId = auth()->id();

        $banners = Banner::where('admin_id', $adminId)
            ->orderBy('order')
            ->get();

        return view('admin.banners', compact('banners'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'title' => 'required|string|max:255',
            'badge_text' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'is_active' => 'required|boolean',
        ]);

        $imageUrl = $this->processImage(
            $request->file('image'),
            'banners',
            $validated['title']
        );

        Banner::create([
            'admin_id' => auth()->id(),
            'image_url' => $imageUrl,
            'title' => $validated['title'],
            'badge_text' => $validated['badge_text'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'button_text' => $validated['button_text'] ?? 'Shop Now',
            'button_link' => $validated['button_link'] ?? '#',
            'order' => $validated['order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Banner added successfully!',
        ]);
    }

    public function update(Request $request, $id)
    {
        // Only allow the admin to update their own banners.
        $banner = Banner::where('admin_id', auth()->id())
            ->findOrFail($id);

        $validated = $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'title' => 'required|string|max:255',
            'badge_text' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'is_active' => 'required|boolean',
        ]);

        // Keep the existing image if no new image is uploaded.
        $imageUrl = $banner->image_url;
        $oldImageUrl = $banner->image_url;

        if ($request->hasFile('image')) {
            $imageUrl = $this->processImage(
                $request->file('image'),
                'banners',
                $validated['title']
            );
        }

        $banner->update([
            'image_url' => $imageUrl,
            'title' => $validated['title'],
            'badge_text' => $validated['badge_text'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'button_text' => $validated['button_text'] ?? 'Shop Now',
            'button_link' => $validated['button_link'] ?? '#',
            'order' => $validated['order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        // Delete the old image only after the new image has been processed.
        if ($request->hasFile('image') && $oldImageUrl && $oldImageUrl !== $imageUrl) {
            $oldImagePath = public_path($oldImageUrl);

            if (File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Banner updated successfully!',
        ]);
    }

    public function destroy($id)
    {
        // Only allow the admin to delete their own banners.
        $banner = Banner::where('admin_id', auth()->id())
            ->findOrFail($id);

        $imagePath = public_path($banner->image_url);

        if ($banner->image_url && File::exists($imagePath)) {
            File::delete($imagePath);
        }

        $banner->delete();

        return response()->json([
            'success' => true,
            'message' => 'Banner deleted successfully!',
        ]);
    }
}
