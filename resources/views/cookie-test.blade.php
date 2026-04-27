<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Тест Cookie в Laravel</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 700px; margin: 40px auto; padding: 0 20px; background: #f5f7fa; }
        .card { background: #fff; padding: 24px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { padding: 10px 14px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #f8fafc; color: #475569; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 6px; font-size: 13px; }
        .yes { background: #dcfce7; color: #166534; }
        .no  { background: #fee2e2; color: #991b1b; }
        .refresh { margin-top: 20px; display: inline-block; background: #2563eb; color: #fff; padding: 10px 18px; text-decoration: none; border-radius: 8px; }
        .refresh:hover { background: #1d4ed8; }
    </style>
</head>
<body>
    <div class="card">
        <h1>🍪 Панель проверки Cookie</h1>
        <p>{{ $status }}</p>

        <table>
            <tr>
                <th>Кука существует?</th>
                <td>
                    <span class="badge {{ $exists ? 'yes' : 'no' }}">
                        {{ $exists ? 'Да' : 'Нет' }}
                    </span>
                </td>
            </tr>
            <tr>
                <th>Значение <code>test_cookie</code></th>
                <td><code>{{ $value }}</code></td>
            </tr>
            <tr>
                <th>Счётчик обновлений</th>
                <td><strong>{{ $visits }}</strong> раз(а)</td>
            </tr>
        </table>

        <a href="{{ route('cookie.test') }}" class="refresh">🔄 Обновить страницу</a>
    </div>
</body>
</html>