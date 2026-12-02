<?php

namespace App\Listeners;

use App\Events\CommentCreated;
use Illuminate\Support\Facades\Log;

class NotifyAdminNewComment
{
    public function handle(CommentCreated $event): void
    {
        $comment = $event->comment;

        // Записываем уведомление для администратора в системный лог
        Log::info("Новый комментарий #{$comment->id} ожидает модерации: \"{$comment->body}\"");
    }
}