<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MaterialDeletedNotification extends Notification
{
    use Queueable;

    protected $materialTitle;

    public function __construct($materialTitle)
    {
        $this->materialTitle = $materialTitle;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "Materi '{$this->materialTitle}' telah dihapus oleh Admin.",
        ];
    }
}
