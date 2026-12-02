<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Администратор и обычный читатель
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Иван Иванов (Администратор)',
                'password' => Hash::make('password123'),
                'is_admin' => true,
            ]
        );
        $admin->update(['is_admin' => true]);

        $reader1 = User::firstOrCreate(
            ['email' => 'alex@example.com'],
            [
                'name' => 'Алексей Смирнов',
                'password' => Hash::make('password123'),
                'is_admin' => false,
            ]
        );

        $reader2 = User::firstOrCreate(
            ['email' => 'olga@example.com'],
            [
                'name' => 'Ольга Кузнецова',
                'password' => Hash::make('password123'),
                'is_admin' => false,
            ]
        );

        // 2. Разнообразные категории
        $catPhp = Category::firstOrCreate(['slug' => 'php'], ['name' => 'PHP и Laravel']);
        $catWeb = Category::firstOrCreate(['slug' => 'web'], ['name' => 'Веб-разработка']);
        $catDb = Category::firstOrCreate(['slug' => 'databases'], ['name' => 'Базы данных']);
        $catDevOps = Category::firstOrCreate(['slug' => 'devops'], ['name' => 'DevOps и Инфраструктура']);
        $catCareer = Category::firstOrCreate(['slug' => 'career'], ['name' => 'Карьера и IT']);

        // 3. Теги
        $tagBackend = Tag::firstOrCreate(['slug' => 'backend'], ['name' => 'Backend']);
        $tagTutorial = Tag::firstOrCreate(['slug' => 'tutorial'], ['name' => 'Туториал']);
        $tagEloquent = Tag::firstOrCreate(['slug' => 'eloquent'], ['name' => 'Eloquent']);
        $tagArchitecture = Tag::firstOrCreate(['slug' => 'architecture'], ['name' => 'Архитектура']);
        $tagDocker = Tag::firstOrCreate(['slug' => 'docker'], ['name' => 'Docker']);
        $tagTips = Tag::firstOrCreate(['slug' => 'tips'], ['name' => 'Советы']);

        // 4. Разнообразные статьи
        $post1 = Post::firstOrCreate(
            ['title' => 'Погружение в Eloquent ORM: тонкости и практические приёмы'],
            [
                'user_id' => $admin->id,
                'category_id' => $catPhp->id,
                'content' => "Eloquent — одна из самых мощных частей фреймворка Laravel. В этой статье мы подробно рассмотрим, как правильно работать с жадной загрузкой (eager loading), чтобы избежать проблемы N+1 запросов, а также как грамотно проектировать полиморфные связи для комментариев и тегов.\n\nИспользование связей BelongsTo, HasMany и BelongsToMany делает код чистым, выразительным и легко поддерживаемым.",
                'is_published' => true,
                'published_at' => now()->subDays(5),
                'views_count' => 248,
            ]
        );
        $post1->tags()->sync([$tagBackend->id, $tagEloquent->id, $tagTutorial->id]);

        $post2 = Post::firstOrCreate(
            ['title' => 'Оптимизация баз данных: как ускорить SQL запросы в 10 раз'],
            [
                'user_id' => $admin->id,
                'category_id' => $catDb->id,
                'content' => "Когда проект начинает расти, медленные запросы к базе данных становятся главным узким местом приложения. Правильное составление составных индексов, использование EXPLAIN для анализа плана выполнения и денормализация там, где это оправдано, позволяют добиться колоссального прироста производительности.\n\nНе забывайте также регулярно проверять размер таблиц и настраивать кэширование через Redis.",
                'is_published' => true,
                'published_at' => now()->subDays(3),
                'views_count' => 184,
            ]
        );
        $post2->tags()->sync([$tagBackend->id, $tagTips->id]);

        $post3 = Post::firstOrCreate(
            ['title' => 'Паттерны проектирования в реальных веб-приложениях'],
            [
                'user_id' => $admin->id,
                'category_id' => $catWeb->id,
                'content' => "Часто начинающие разработчики заучивают паттерны наизусть, но не понимают, когда их применять в реальном коде. В этом руководстве мы разберем паттерны Репозиторий, Сервисный слой (Service Layer) и Фасад на понятных примерах из мира Laravel.\n\nГлавное правило архитектуры — не усложнять систему раньше времени и следовать принципу KISS.",
                'is_published' => true,
                'published_at' => now()->subDays(1),
                'views_count' => 95,
            ]
        );
        $post3->tags()->sync([$tagArchitecture->id, $tagTips->id]);

        $post4 = Post::firstOrCreate(
            ['title' => 'Docker для локальной разработки: базовый стек за 15 минут'],
            [
                'user_id' => $admin->id,
                'category_id' => $catDevOps->id,
                'content' => "Разворачивание единого окружения для всей команды избавляет от извечной проблемы «а на моем компьютере всё работало». Мы соберем компактный docker-compose файл, включающий PHP-FPM, Nginx и СУБД, и настроим проброс портов и монтирование рабочих каталогов.",
                'is_published' => true,
                'published_at' => now()->subHours(6),
                'views_count' => 62,
            ]
        );
        $post4->tags()->sync([$tagDocker->id, $tagTutorial->id]);

        // Черновик (для проверки переключения публикации)
        $postDraft = Post::firstOrCreate(
            ['title' => 'Черновик: Переход с монолита на микросервисы'],
            [
                'user_id' => $admin->id,
                'category_id' => $catArchitecture->id ?? $catWeb->id,
                'content' => "Статья находится в процессе написания. Здесь будет подробный разбор плюсов и минусов микросервисной архитектуры по сравнению с модульным монолитом.",
                'is_published' => false,
                'published_at' => null,
                'views_count' => 0,
            ]
        );
        $postDraft->tags()->sync([$tagArchitecture->id]);

        // Запланированный пост в прошлом (для проверки консольной команды posts:publish-scheduled)
        $postScheduled = Post::firstOrCreate(
            ['title' => 'Автоматический дайджест новостей веб-разработки'],
            [
                'user_id' => $admin->id,
                'category_id' => $catCareer->id,
                'content' => "Этот материал подготовлен заранее и запланирован к автоматической публикации консольной командой по времени.",
                'is_published' => false,
                'published_at' => now()->subMinutes(10), // время уже наступило!
                'views_count' => 0,
            ]
        );
        $postScheduled->tags()->sync([$tagTips->id]);

        // 5. Комментарии (Одобренные и На модерации для демонстрации админки!)

        // Одобренные (видны в блоге)
        Comment::firstOrCreate(
            [
                'commentable_id' => $post1->id,
                'commentable_type' => Post::class,
                'body' => 'Отличная статья про Eloquent! Очень помог пример с полиморфными связями.',
            ],
            [
                'user_id' => $reader1->id,
                'is_approved' => true,
            ]
        );

        Comment::firstOrCreate(
            [
                'commentable_id' => $post1->id,
                'commentable_type' => Post::class,
                'body' => 'Спасибо за понятное объяснение eager loading, раньше постоянно ловил N+1.',
            ],
            [
                'user_id' => $reader2->id,
                'is_approved' => true,
            ]
        );

        Comment::firstOrCreate(
            [
                'commentable_id' => $post2->id,
                'commentable_type' => Post::class,
                'body' => 'Про EXPLAIN в MySQL — прямо в точку, на днях ускорили тяжёлый отчёт втрое.',
            ],
            [
                'user_id' => $reader1->id,
                'is_approved' => true,
            ]
        );

        // НЕОДОБРЕННЫЕ комментарии (специально для демонстрации работы панели модератора!)
        Comment::firstOrCreate(
            [
                'commentable_id' => $post1->id,
                'commentable_type' => Post::class,
                'body' => 'Подскажите, а будет ли продолжение по кастомным коллекциям в Laravel?',
            ],
            [
                'user_id' => $reader2->id,
                'is_approved' => false,
            ]
        );

        Comment::firstOrCreate(
            [
                'commentable_id' => $post3->id,
                'commentable_type' => Post::class,
                'body' => 'Классный разбор паттернов. Хотелось бы ещё подробнее про Event/Listener подход.',
            ],
            [
                'user_id' => $reader1->id,
                'is_approved' => false,
            ]
        );

        Comment::firstOrCreate(
            [
                'commentable_id' => $post4->id,
                'commentable_type' => Post::class,
                'body' => 'Поделитесь, пожалуйста, вашим docker-compose.yml для продакшена.',
            ],
            [
                'user_id' => $reader2->id,
                'is_approved' => false,
            ]
        );
    }
}
