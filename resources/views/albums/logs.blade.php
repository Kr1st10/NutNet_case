<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <title>История изменений</title>
    </head>
    <body>
        <h1>История изменений альбомов</h1>

        <p>История изменений по альбомам.</p>

        <p>
            <a href="{{ route('albums.index') }}">Вернуться к списку альбомов</a>
        </p>

        @if ($logs->isEmpty())
            <p>Логов пока нет.</p>
        @else
            <table border="1" cellpadding="8">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Когда</th>
                        <th>Пользователь</th>
                        <th>Альбом</th>
                        <th>Действие</th>
                        <th>Было</th>
                        <th>Стало</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td>{{ $log->id }}</td>
                            <td>{{ $log->created_at }}</td>
                            <td>{{ $log->user?->email ?? 'Пользователь удален' }}</td>
                            <td>{{ $log->album?->title ?? 'Альбом удален' }}</td>
                            <td>{{ $log->action }}</td>
                            <td>
                                <pre>{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            </td>
                            <td>
                                <pre>{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $logs->links() }}
        @endif
    </body>
</html>
