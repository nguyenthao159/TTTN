<?php

namespace App\Notifications;

use App\Models\Rating;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewRatingNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $rating;

    public function __construct(Rating $rating)
    {
        $this->rating = $rating;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Đánh giá sản phẩm mới cần duyệt')
            ->line('Có một đánh giá mới từ ' . $this->rating->user->name)
            ->line('Sản phẩm: ' . $this->rating->product->name)
            ->line('Số sao: ' . $this->rating->rating)
            ->line('Nhận xét: ' . $this->rating->review)
            ->action('Xem đánh giá', route('admin.products.show', $this->rating->product_id))
            ->line('Vui lòng kiểm tra và duyệt đánh giá này.');
    }

    public function toArray($notifiable)
    {
        return [
            'rating_id' => $this->rating->id,
            'user_name' => $this->rating->user->name,
            'product_name' => $this->rating->product->name,
            'rating' => $this->rating->rating,
            'review' => $this->rating->review,
        ];
    }
}
