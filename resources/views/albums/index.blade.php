<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Альбомы</title>
        <style>
            :root {
                color-scheme: light;
                --bg: #f7f1e8;
                --surface: #fffdf8;
                --surface-strong: #f0e5d5;
                --text: #24180f;
                --muted: #715b49;
                --accent: #b55d32;
                --accent-soft: #ecd1bb;
                --border: #d8c4ae;
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                font-family: Georgia, "Times New Roman", serif;
                background:
                    radial-gradient(circle at top left, #fff4df 0, transparent 28%),
                    linear-gradient(180deg, #f9f4ec 0%, var(--bg) 100%);
                color: var(--text);
            }

            .page {
                max-width: 1100px;
                margin: 0 auto;
                padding: 48px 20px 64px;
            }

            .hero {
                display: grid;
                gap: 16px;
                margin-bottom: 32px;
                padding: 28px;
                border: 1px solid var(--border);
                border-radius: 24px;
                background: rgba(255, 253, 248, 0.85);
                backdrop-filter: blur(8px);
            }

            .eyebrow {
                margin: 0;
                color: var(--accent);
                font-size: 14px;
                letter-spacing: 0.14em;
                text-transform: uppercase;
            }

            h1 {
                margin: 0;
                font-size: clamp(34px, 5vw, 56px);
                line-height: 0.95;
            }

            .lead {
                margin: 0;
                max-width: 700px;
                color: var(--muted);
                font-size: 18px;
                line-height: 1.6;
            }

            .cards {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(240px, 320px));
                justify-content: center;
                align-items: start;
                gap: 20px;
            }

            .card,
            .empty {
                overflow: hidden;
                border: 1px solid var(--border);
                border-radius: 22px;
                background: var(--surface);
                box-shadow: 0 18px 40px rgba(80, 50, 24, 0.08);
            }

            .cover {
                width: 100%;
                aspect-ratio: 1 / 1;
                object-fit: cover;
                background: linear-gradient(135deg, var(--surface-strong), #f9efe4);
            }

            .content {
                display: grid;
                gap: 10px;
                padding: 18px;
            }

            .title {
                margin: 0;
                font-size: 28px;
            }

            .artist {
                margin: 0;
                color: var(--accent);
                font-size: 14px;
                letter-spacing: 0.08em;
                text-transform: uppercase;
            }

            .description {
                margin: 0;
                color: var(--muted);
                line-height: 1.6;
            }

            .empty {
                padding: 28px;
            }

            .pagination {
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 16px;
                margin-top: 28px;
            }

            .pagination-link,
            .pagination-current {
                padding: 10px 16px;
                border: 1px solid var(--border);
                border-radius: 999px;
                background: var(--surface);
                color: var(--text);
                text-decoration: none;
            }

            .pagination-current {
                font-weight: 700;
            }

            @media (max-width: 640px) {
                .page {
                    padding-inline: 16px;
                    padding-top: 24px;
                }

                .hero {
                    padding: 20px;
                }

                .title {
                    font-size: 24px;
                }
            }
        </style>
    </head>
    <body>
        <main class="page">
            <section class="hero">
                <p class="eyebrow">NutNet Test</p>
                <h1>Справочник по музыкальным альбомам</h1>


                @auth
                    <p>Вы вошли как {{ auth()->user()->email }}</p>
                    <p>
                        <a href="{{ route('albums.create') }}">Создать новый альбом</a>
                    </p>
                    <p>
                        <a href="{{ route('albums.logs') }}">История изменений</a>
                    </p>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Выйти</button>
                    </form>
                @else
                    <p>
                        <a href="{{ route('login') }}">Войти</a>, чтобы создавать, редактировать и удалять альбомы.
                    </p>
                @endauth
            </section>

            @if (session('success'))
                <p>{{ session('success') }}</p>
            @endif

            @if ($albums->isEmpty())
                <section class="empty">
                    <h2>Пока нет ни одного альбома</h2>

                </section>
            @else
                <section class="cards">
                    @foreach ($albums as $album)
                        <article class="card">
                            @if ($album->cover_url)
                                <img
                                    class="cover"
                                    src="{{ $album->cover_url }}"
                                    alt="Обложка альбома {{ $album->title }}"
                                >
                            @else
                                <div class="cover"></div>
                            @endif

                            <div class="content">
                                <p class="artist">{{ $album->artist ?? 'Исполнитель не указан' }}</p>
                                <h2 class="title">{{ $album->title }}</h2>
                                <p class="description">{{ $album->description ?? 'Описание пока не добавлено.' }}</p>

                                @auth
                                    <p>
                                        <a href="{{ route('albums.edit', $album) }}">Редактировать</a>
                                    </p>
                                    <form method="POST" action="{{ route('albums.destroy', $album) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit">Удалить</button>
                                    </form>
                                @endauth
                            </div>
                        </article>
                    @endforeach
                </section>

                @if ($albums->hasPages())
                    <div class="pagination">
                        @if ($albums->onFirstPage())
                            <span class="pagination-current">Первая страница</span>
                        @else
                            <a class="pagination-link" href="{{ $albums->previousPageUrl() }}">Назад</a>
                        @endif

                        <span class="pagination-current">
                            Страница {{ $albums->currentPage() }} из {{ $albums->lastPage() }}
                        </span>

                        @if ($albums->hasMorePages())
                            <a class="pagination-link" href="{{ $albums->nextPageUrl() }}">Вперед</a>
                        @else
                            <span class="pagination-current">Последняя страница</span>
                        @endif
                    </div>
                @endif
            @endif
        </main>
    </body>
</html>
