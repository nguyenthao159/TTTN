<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewCommentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $comment;

    public function __construct(Comment $comment)
    {
        $this->comment = $comment;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $url = $this->comment->commentable_type === 'product'
            ? route('admin.products.show', $this->comment->commentable_id)
            : route('admin.posts.show', $this->comment->commentable_id);

        return (new MailMessage)
            ->subject('Bình luận mới cần duyệt')
            ->line('Có một bình luận mới từ ' . $this->comment->user->name)
            ->line('Nội dung: ' . $this->comment->content)
            ->action('Xem bình luận', $url)
            ->line('Vui lòng kiểm tra và duyệt bình luận này.');
    }

    public function toArray($notifiable)
    {
        return [
            'comment_id' => $this->comment->id,
            'user_name' => $this->comment->user->name,
            'content' => $this->comment->content,
            'commentable_type' => $this->comment->commentable_type,
            'commentable_id' => $this->comment->commentable_id,
        ];
    }
}
