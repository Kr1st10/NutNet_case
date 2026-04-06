<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <title>Редактирование альбома</title>
    </head>
    <body>
        <h1>Редактирование альбома</h1>


        <p>
            <a href="{{ route('albums.index') }}">Вернуться к списку альбомов</a>
        </p>

        <form method="POST" action="{{ route('albums.update', $album) }}">
            @csrf
            @method('PUT')

            <div>
                <label for="title">Название альбома</label>
                <input id="title" type="text" name="title" value="{{ old('title', $album->title) }}">
                @error('title')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="artist">Исполнитель</label>
                <input id="artist" type="text" name="artist" value="{{ old('artist', $album->artist) }}">
                @error('artist')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="cover_url">Ссылка на обложку</label>
                <input id="cover_url" type="url" name="cover_url" value="{{ old('cover_url', $album->cover_url) }}">
                @error('cover_url')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description">Описание</label>
                <textarea id="description" name="description">{{ old('description', $album->description) }}</textarea>
                @error('description')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Сохранить изменения</button>
        </form>
    </body>
</html>
