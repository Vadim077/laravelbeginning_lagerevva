<?php

namespace App\Console\Commands;

use App\Models\Post;
use Illuminate\Console\Command;

class PublishScheduledPostsCommand extends Command
{
    // Название команды
    protected $signature = 'posts:publish-scheduled';

    // Описание команды
    protected $description = 'Публикует запланированные посты, время публикации которых уже наступило';

    public function handle(): int
    {
        // Ищем посты, которые еще НЕ опубликованы
        $postsToPublish = Post::where('is_published', false)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->get();

        if ($postsToPublish->isEmpty()) {
            $this->info('Нет постов, готовых к автоматической публикации.');
            return Command::SUCCESS;
        }

        $count = 0;
        foreach ($postsToPublish as $post) {
            $post->update([
                'is_published' => true,
            ]);
            $this->line("Опубликован пост ID {$post->id}: \"{$post->title}\"");
            $count++;
        }

        $this->info("Успешно опубликовано постов: {$count}");

        return Command::SUCCESS;
    }
}