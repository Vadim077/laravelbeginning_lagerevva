@extends('layouts.admin')

@section('title', 'Модерация комментариев')

@section('content')
    <div class="card">
        <h2 style="margin-top: 0;">Модерация комментариев</h2>
        <p style="color: #7f8c8d;">Комментарии, ожидающие проверки перед появлением на сайте.</p>

        @if($pendingComments->isEmpty())
            <div style="padding: 20px; background: #e8f8f0; border-radius: 4px; text-align: center; color: #27ae60;">
                ✓ Нет комментариев, ожидающих проверки. Все проверено!
            </div>
        @else
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 40px;">ID</th>
                            <th>Автор</th>
                            <th>Пост</th>
                            <th>Комментарий</th>
                            <th>Дата</th>
                            <th style="width: 180px;">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingComments as $comment)
                            <tr>
                                <td>{{ $comment->id }}</td>
                                <td><strong>{{ $comment->author_display }}</strong></td>
                                <td>
                                    @if($comment->commentable)
                                        <a href="{{ route('posts.show', $comment->commentable->id) }}" target="_blank" style="color: #2980b9;">
                                            {{ $comment->commentable->title }}
                                        </a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $comment->body }}</td>
                                <td>{{ $comment->created_at->format('d.m.Y H:i') }}</td>
                                <td style="white-space: nowrap;">
                                    <form action="{{ route('admin.comments.approve', $comment->id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn" style="background: #27ae60; color: white;">✓ Одобрить</button>
                                    </form>

                                    <form action="{{ route('admin.comments.destroy', $comment->id) }}" method="POST" style="display: inline-block; margin-left: 5px;" onsubmit="return confirm('Удалить комментарий?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn" style="background: #e74c3c; color: white;">✕ Отклонить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    @if($approvedComments->isNotEmpty())
        <div class="card" style="margin-top: 30px;">
            <h3 style="margin-top: 0; color: #576574;">Недавно одобренные комментарии</h3>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Автор</th>
                            <th>Пост</th>
                            <th>Комментарий</th>
                            <th>Дата</th>
                            <th>Удалить</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($approvedComments as $comment)
                            <tr>
                                <td>{{ $comment->id }}</td>
                                <td>{{ $comment->author_display }}</td>
                                <td>{{ $comment->commentable?->title ?? '—' }}</td>
                                <td>{{ $comment->body }}</td>
                                <td>{{ $comment->created_at->format('d.m.Y H:i') }}</td>
                                <td>
                                    <form action="{{ route('admin.comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Удалить?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background: none; border: none; color: #e74c3c; cursor: pointer; padding: 0;">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
