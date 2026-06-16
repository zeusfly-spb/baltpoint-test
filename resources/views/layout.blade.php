<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Книги' }}</title>
    <style>
        body { font-family: sans-serif; max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border: 1px solid #ccc; padding: 0.5rem; text-align: left; }
        th { background: #f5f5f5; }
        .flash { padding: 0.75rem; background: #e8f5e9; border: 1px solid #4caf50; margin-bottom: 1rem; }
        .errors { color: #c00; margin-bottom: 1rem; }
        label { display: block; margin-top: 0.75rem; }
        input, select, textarea { width: 100%; padding: 0.4rem; margin-top: 0.25rem; box-sizing: border-box; }
        button, .btn { margin-top: 1rem; padding: 0.5rem 1rem; cursor: pointer; }
        .actions a, .actions button { margin-right: 0.5rem; }
        .inline { display: inline; }
    </style>
</head>
<body>
    @if (session('success'))
        <div class="flash">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="errors">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @yield('content')
</body>
</html>
