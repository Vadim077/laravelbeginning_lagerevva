@extends('layouts.admin')

@section('title', 'Создать пост')

@section('content')
    <div class="card">
        <a href="{{ route('admin.posts.index') }}" style="text-decoration: none; color: #2980b9;">&larr; Назад к списку</a>
        <h2 style="margin-top: 15px;">Создание публикации</h2>

        @if($errors->any())
            <div class="alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.posts.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="title">Заголовок:</label>
                <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}" required>
            </div>

            <div class="form-group">
                <label for="category_id">Категория:</label>
                <select name="category_id" id="category_id" class="form-control">
                    <option value="">-- Без категории --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Теги:</label>
                <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-top: 5px;">
                    @foreach($tags as $tag)
                        <label style="font-weight: normal;">
                            <input type="checkbox" name="tags[]" value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}>
                            #{{ $tag->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label for="content">Текст поста:</label>
                <textarea id="content" name="content" rows="6" class="form-control" required>{{ old('content') }}</textarea>
            </div>

            <div class="form-group">
                <label for="published_at">Запланировать автоматическую публикацию:</label>
                <input type="datetime-local" id="published_at" name="published_at" class="form-control" value="{{ old('published_at') }}">
                <small style="color: #7f8c8d;">Если снять галочку "Опубликовать сразу", пост опубликуется консольной командой при наступлении этого времени.</small>
            </div>

            <div class="form-group">
                <label style="font-weight: normal;">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', true) ? 'checked' : '' }}>
                    <strong>Опубликовать сразу</strong>
                </label>
            </div>

            <button type="submit" class="btn" style="background: #27ae60; color: white;">Сохранить пост</button>
        </form>
    </div>
@endsection
