@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <a href="{{ route('posts.index') }}" style="text-decoration: none; color: #2980b9;">&larr; Назад к блогу</a>

    @if(session('success'))
        <div class="alert-success" style="margin-top: 15px;">{{ session('success') }}</div>
    @endif

    <article style="margin-top: 20px;">
        <h2>{{ $post->title }}</h2>

        <div style="margin-bottom: 15px; color: #7f8c8d; font-size: 14px;">
            Автор: <strong>{{ $post->user?->name ?? 'Неизвестен' }}</strong> |
            Категория: <strong>{{ $post->category?->name ?? 'Без категории' }}</strong> |
            Просмотров: <strong>{{ $post->views_count }}</strong> |
            Дата: <strong>{{ $post->created_at->format('d.m.Y H:i') }}</strong>
        </div>

        <div style="margin-bottom: 20px;">
            @foreach($post->tags as $tag)
                <span style="background: #eee; padding: 4px 8px; border-radius: 4px; font-size: 13px; margin-right: 5px;">#{{ $tag->name }}</span>
            @endforeach
        </div>

        <div style="font-size: 16px; line-height: 1.7; padding: 20px; background: #fafafa; border-radius: 6px; border: 1px solid #eee;">
            {!! nl2br(e($post->content)) !!}
        </div>
    </article>

    <div style="margin-top: 40px; border-top: 2px solid #eee; padding-top: 20px;">
        <h3>Комментарии ({{ $post->approvedComments->count() }})</h3>

        @forelse($post->approvedComments as $comment)
            <div style="background: #f8f9fa; border-left: 4px solid #2ecc71; padding: 12px 15px; margin-bottom: 12px; border-radius: 0 4px 4px 0;">
                <div style="font-size: 13px; color: #555; margin-bottom: 5px;">
                    <strong>{{ $comment->author_display }}</strong> • {{ $comment->created_at?->diffForHumans() }}
                </div>
                <div>{{ $comment->body }}</div>
            </div>
        @empty
            <p style="color: #999;">Пока нет одобренных комментариев. Будьте первым!</p>
        @endforelse

        <form action="{{ route('comments.store', $post->id) }}" method="POST" style="margin-top: 25px; background: #fafafa; padding: 20px; border-radius: 6px; border: 1px solid #eee;">
            @csrf
            <h4 style="margin-top: 0;">Оставить комментарий</h4>

            <div class="form-group">
                <label for="author_name">Ваше имя:</label>
                <input type="text" name="author_name" id="author_name" class="form-control" placeholder="Например: Денис, Анна или Гость" value="{{ old('author_name') }}">
            </div>

            <div class="form-group">
                <label for="comment_body">Текст комментария:</label>
                <textarea name="body" id="comment_body" rows="3" class="form-control" placeholder="Напишите комментарий..." required></textarea>
                <small style="color: #7f8c8d;">Комментарий будет опубликован после быстрой проверки модератором.</small>
            </div>

            <button type="submit" class="btn" style="background: #3498db; color: white;">Отправить комментарий</button>
        </form>
    </div>
@endsection
