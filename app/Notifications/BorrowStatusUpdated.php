<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\BorrowTransaction;

class BorrowStatusUpdated extends Notification
{
    use Queueable;

    public $borrowing;
    public $message;
    public $title;

    /**
     * Create a new notification instance.
     */
    public function __construct(BorrowTransaction $borrowing, $title, $message)
    {
        $this->borrowing = $borrowing;
        $this->title = $title;
        $this->message = $message;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'borrow_id' => $this->borrowing->id,
            'book_title' => $this->borrowing->book->title,
            'title' => $this->title,
            'message' => $this->message,
            'status' => $this->borrowing->status,
        ];
    }
}
