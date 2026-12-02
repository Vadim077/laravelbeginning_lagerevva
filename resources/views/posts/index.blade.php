@extends('layouts.app')

@section('title', 'Блог')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0;">Публикации блога</h2>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div style="background: #f1f2f6; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
        <strong>Фильтры:</strong>
        <div style="margin-top: 8px; display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('posts.index') }}" style="padding: 5px 10px; background: #dfe4ea; text-decoration: none; border-radius: 4px; color: #333;">Все опубликованные</a>
            <a href="{{ route('posts.index', ['scope' => 'popular']) }}" style="padding: 5px 10px; background: #ff4757; color: white; text-decoration: none; border-radius: 4px;">Популярные</a>
            <span style="border-left: 2px solid #ccc; margin: 0 5px;"></span>
            @foreach($categories as $category)
                <a href="{{ route('posts.index', ['category_id' => $category->id]) }}" style="padding: 5px 10px; background: #70a1ff; color: white; text-decoration: none; border-radius: 4px;">{{ $category->name }}</a>
            @endforeach
        </div>
    </div>

    @if($posts->isEmpty())
        <p>Постов пока нет.</p>
    @else
        <div style="display: flex; flex-direction: column; gap: 20px;">
            @foreach($posts as $post)
                <div style="border: 1px solid #e1e2e6; border-radius: 6px; padding: 20px; background: #fff;">
                    <div style="display: flex; justify-content: space-between; align-items: baseline;">
                        <h3 style="margin: 0 0 10px 0;">
                            <a href="{{ route('posts.show', $post->id) }}" style="color: #2980b9; text-decoration: none;">
                                {{ $post->title }}
                            </a>
                        </h3>
                        @if($post->category)
                            <span style="background: #e8f4fd; color: #1e88e5; padding: 3px 8px; border-radius: 12px; font-size: 12px;">
                                {{ $post->category->name }}
                            </span>
                        @endif
                    </div>

                    <p style="color: #555; line-height: 1.5; margin: 10px 0;">
                        {{ Str::limit($post->content, 180) }}
                    </p>

                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px; color: #7f8c8d; margin-top: 15px; border-top: 1px solid #f1f2f6; padding-top: 10px;">
                        <div>
                            Автор: <strong>{{ $post->user?->name ?? 'Автор' }}</strong> • 
                            Просмотров: <strong>{{ $post->views_count }}</strong> • 
                            Комментариев: <strong>{{ $post->approved_comments_count ?? $post->comments_count }}</strong>
                        </div>
                        <div>
                            @foreach($post->tags as $tag)
                                <span style="background: #f1f2f6; padding: 2px 6px; border-radius: 4px; font-size: 11px;">#{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
