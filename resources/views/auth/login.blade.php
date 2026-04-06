<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <title>Вход</title>
    </head>
    <body>
        <h1>Вход</h1>

        <p>Тестовый доступ: test@example.com / password.</p>

        <p>
            <a href="{{ route('albums.index') }}">Вернуться к списку альбомов</a>
        </p>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}">
                @error('email')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password">Пароль</label>
                <input id="password" type="password" name="password">
                @error('password')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Войти</button>
        </form>
    </body>
</html>
