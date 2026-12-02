<header style="background: #2c3e50; padding: 15px 30px; display: flex; justify-content: flex-end; align-items: center; color: white;">
    <nav style="display: flex; gap: 20px; align-items: center;">
        <a href="{{ route('posts.index') }}" style="color: white; text-decoration: none; font-weight: bold;">Блог</a>
        <a href="{{ route('form.show') }}" style="color: white; text-decoration: none; font-weight: bold;">Форма</a>
        <a href="{{ route('submissions.index') }}" style="color: white; text-decoration: none; font-weight: bold;">Таблица заявок</a>
        <a href="{{ route('admin.posts.index') }}" style="background: #e74c3c; color: white; padding: 6px 14px; border-radius: 4px; text-decoration: none; font-weight: bold; font-size: 13px;">Панель администратора</a>
    </nav>
</header>
