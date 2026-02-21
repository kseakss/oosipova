<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, sans-serif; background: #f5f7fa; }
        .admin-header { background: #2c3e50; color: white; padding: 16px 24px; }
        .admin-container { display: flex; min-height: 100vh; }
        .admin-sidebar { width: 250px; background: white; border-right: 1px solid #e2e8f0; padding: 24px; }
        .admin-content { flex: 1; padding: 24px; }
        .admin-nav a { display: block; padding: 12px; color: #4a5568; text-decoration: none; border-radius: 6px; margin-bottom: 4px; }
        .admin-nav a:hover { background: #f7fafc; }
        .admin-nav a.active { background: #2c3e50; color: white; }
        .table { width: 100%; background: white; border-radius: 8px; border-collapse: collapse; }
        .table th { text-align: left; padding: 12px; background: #f8fafc; border-bottom: 2px solid #e2e8f0; }
        .table td { padding: 12px; border-bottom: 1px solid #e2e8f0; }
        .btn { padding: 8px 16px; border-radius: 4px; border: none; cursor: pointer; }
        .btn-primary { background: #2c3e50; color: white; }
        .btn-danger { background: #e53e3e; color: white; }
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; margin-bottom: 4px; color: #4a5568; }
        .form-control { width: 100%; padding: 8px; border: 1px solid #e2e8f0; border-radius: 4px; }
        .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .badge-success { background: #c6f6d5; color: #22543d; }
        .badge-warning { background: #feebc8; color: #7b341e; }
    </style>
</head>
<body>
    <div class="admin-header">
        <h2>Админ-панель</h2>
    </div>
    <div class="admin-container">
        <div class="admin-sidebar">
            <nav class="admin-nav">
                <a href="{{ route('admin.skates.index') }}">Управление коньками</a>
                <a href="{{ route('admin.bookings.tickets') }}">Оплаченные билеты</a>
                <a href="{{ route('admin.bookings.rentals') }}">Бронирования коньков</a>
                <a href="/">На сайт</a>
            </nav>
        </div>
        <div class="admin-content">
            @if(session('success'))
                <div style="background: #c6f6d5; color: #22543d; padding: 12px; border-radius: 4px; margin-bottom: 16px;">
                    {{ session('success') }}
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</body>
</html>