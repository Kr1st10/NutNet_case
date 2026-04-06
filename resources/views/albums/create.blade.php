<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <title>Создание альбома</title>
    </head>
    <body>
        <h1>Создание альбома</h1>

        @if (session('success'))
            <p>{{ session('success') }}</p>
        @endif

        @error('lastfm')
            <p>{{ $message }}</p>
        @enderror

        <p>
            <a href="{{ route('albums.index') }}">Вернуться к списку альбомов</a>
        </p>

        <form method="POST" action="{{ route('albums.store') }}">
            @csrf

            <div>
                <label for="title">Название альбома</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}">
                @error('title')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="artist">Исполнитель</label>
                <input id="artist" type="text" name="artist" value="{{ old('artist') }}">
                @error('artist')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="cover_url">Ссылка на обложку</label>
                <input id="cover_url" type="url" name="cover_url" value="{{ old('cover_url') }}">
                @error('cover_url')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description">Описание</label>
                <textarea id="description" name="description">{{ old('description') }}</textarea>
                @error('description')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" formaction="{{ route('albums.fetch-lastfm') }}">Подставить из Last.fm</button>
            <button type="submit">Отправить форму</button>
        </form>
    </body>
</html>
