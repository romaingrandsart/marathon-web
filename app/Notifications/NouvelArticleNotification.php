<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;
use App\Models\Article;

class NouvelArticleNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $article;
    public $user;

    public function __construct(Article $article)
    {
        $this->article = $article;
        $this->user = $article->editeur;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'article_id' => $this->article->id,
            'article_title' => $this->article->titre,
            'user_id' => $this->user->id,
            'user_name' => $this->user->name,
        ];
    }
}
