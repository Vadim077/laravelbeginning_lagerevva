@extends('layouts.admin')

@section('title', 'Управление постами')

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0;">Управление публикациями</h2>
            <a href="{{ route('admin.posts.create') }}" class="btn" style="background: #27ae60; color: white;">+ Создать пост</a>
        </div>

        <div style="margin-bottom: 20px; display: flex; gap: 10px;">
            <a href="{{ route('admin.posts.index') }}" style="padding: 6px 12px; background: #dfe4ea; text-decoration: none; border-radius: 4px; color: #333; font-size: 13px;">Все</a>
            <a href="{{ route('admin.posts.index', ['status' => 'published']) }}" style="padding: 6px 12px; background: #2ed573; color: white; text-decoration: none; border-radius: 4px; font-size: 13px;">Опубликованные</a>
            <a href="{{ route('admin.posts.index', ['status' => 'draft']) }}" style="padding: 6px 12px; background: #ffa502; color: white; text-decoration: none; border-radius: 4px; font-size: 13px;">Черновики / Запланированные</a>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width: 40px;">ID</th>
                        <th>Заголовок</th>
                        <th>Категория</th>
                        <th>Автор</th>
                        <th>Просмотры</th>
                        <th>Статус публикации</th>
                        <th style="min-width: 200px;">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($posts as $post)
                        <tr>
                            <td>{{ $post->id }}</td>
                            <td>
                                <a href="{{ route('posts.show', $post->id) }}" target="_blank" style="font-weight: bold; color: #2980b9; text-decoration: none;">
                                    {{ $post->title }}
                                </a>
                            </td>
                            <td>{{ $post->category?->name ?? '—' }}</td>
                            <td>{{ $post->user?->name ?? '—' }}</td>
                            <td>{{ $post->views_count }}</td>
                            <td>
                                @if($post->is_published)
                                    <span style="color: #27ae60; font-weight: bold;">● Опубликован</span>
                                @else
                                    <span style="color: #e67e22; font-weight: bold;">○ Черновик</span>
                                    @if($post->published_at)
                                        <br><small style="color: #7f8c8d;">План: {{ $post->published_at->format('d.m.Y H:i') }}</small>
                                    @endif
                                @endif
                            </td>
                            <td style="white-space: nowrap;">
                                @if($post->is_published)
                                    <form action="{{ route('admin.posts.unpublish', $post->id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn" style="background: #e67e22; color: white; padding: 4px 8px; font-size: 11px;">Снять</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.posts.publish', $post->id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn" style="background: #27ae60; color: white; padding: 4px 8px; font-size: 11px;">Опубликовать</button>
                                    </form>
                                @endif

                                <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn" style="background: #3498db; color: white; padding: 4px 8px; font-size: 11px; margin-left: 5px;">Изменить</a>

                                <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" style="display: inline-block; margin-left: 5px;" onsubmit="return confirm('Удалить пост?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn" style="background: #e74c3c; color: white; padding: 4px 8px; font-size: 11px;">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
