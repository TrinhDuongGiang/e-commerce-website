<?php

namespace App\Notifications;

use App\Models\ProductReview;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewProductReviewNotification extends Notification
{
    /**
     * Create a new notification instance.
     */
    public function __construct(private ProductReview $review)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Review on Your Product')
            ->greeting("Hello {$notifiable->name}!")
            ->line("{$this->review->user->name} left a review on your product: **{$this->review->product->name}**")
            ->line("**Rating:** {$this->review->rating}/5 Stars")
            ->line("**Review:**")
            ->line($this->review->comment ?? 'No comment')
            ->action('View Product', route('product.show', $this->review->product->id))
            ->line('Thank you for your business!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'new_review',
            'review_id' => $this->review->id,
            'product_id' => $this->review->product->id,
            'product_name' => $this->review->product->name,
            'reviewer_name' => $this->review->user->name,
            'rating' => $this->review->rating,
            'comment' => $this->review->comment,
        ];
    }
}
