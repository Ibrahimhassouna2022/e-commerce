<?php

namespace App\Notifications;

use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewProductReviw extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(protected Review $review)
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
        return ['database', 'broadcast'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toBroadcast(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }

    public function toDatabase(object $notifiable): array
    {
        $productName = $this->review->product->trans_name ?? ($this->review->product->name[app()->currentLocale()] ?? ($this->review->product->name['ar'] ?? 'منتج'));

        return [
            'msg' => 'تعليق جديد على '.$productName,
            'title' => 'تعليق جديد على منتج',
            'user_name' => $this->review->user->name ?? '',
            'product_name' => $productName,
            'comment' => $this->review->comment ?? '',
            'star' => $this->review->star ?? 0,
            'url' => route('site.product', $this->review->product_id),
        ];
    }
}
