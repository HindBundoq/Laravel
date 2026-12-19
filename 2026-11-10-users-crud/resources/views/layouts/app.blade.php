<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Users') | Hind Bundoq</title>
    <style>
        body{font-family:system-ui,Arial,sans-serif;background:#f5f6fa;color:#202638;margin:0}
        main{max-width:920px;margin:48px auto;padding:0 18px}
        header{display:flex;justify-content:space-between;align-items:center;gap:20px}
        a{color:#2759af;text-decoration:none}a:hover{text-decoration:underline}
        .card{background:white;border:1px solid #e1e4eb;border-radius:12px;padding:24px;margin-top:18px}
        .btn{display:inline-block;background:#2457ad;color:white;padding:9px 15px;border:0;border-radius:7px;cursor:pointer;text-decoration:none}
        .btn:hover{color:white;text-decoration:none;background:#173f82}.danger{background:#b73d43}
        .muted{color:#677185}table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:12px;border-bottom:1px solid #e9ecf1}
        label{display:block;font-weight:600;margin:14px 0 6px}input{box-sizing:border-box;width:100%;padding:10px;border:1px solid #cbd2dc;border-radius:7px}
        .error{color:#aa2929;font-size:14px}.alert{background:#e7f7ed;padding:12px;border-radius:7px}
        .actions{display:flex;gap:10px;align-items:center;flex-wrap:wrap}.actions form{margin:0}
    </style>
</head>
<body>
<main>
    <header><h1>@yield('title', 'Users')</h1><a href="{{ route('users.index') }}">All Users</a></header>
    @if(session('success'))<p class="alert">{{ session('success') }}</p>@endif
    <div class="card">@yield('content')</div>
</main>
</body>
</html>
