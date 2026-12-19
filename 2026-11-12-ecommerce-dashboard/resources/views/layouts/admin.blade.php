<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title','Dashboard') | Hind Bundoq</title>
<style>
:root{font-family:system-ui,Arial,sans-serif;color:#1e2b3d;background:#f3f6fb}
*{box-sizing:border-box}body{margin:0}nav{background:#182b49;padding:16px 24px;color:white;display:flex;align-items:center;gap:18px;flex-wrap:wrap}
nav a{color:#dfe9fa;text-decoration:none}nav a:hover{text-decoration:underline}nav strong{margin-right:16px}
main{max-width:1150px;margin:34px auto;padding:0 20px}h1{font-size:30px}
.panel{background:white;border:1px solid #dde4ed;border-radius:12px;padding:22px;margin:18px 0;overflow-x:auto}
table{width:100%;border-collapse:collapse}th,td{padding:12px;text-align:left;border-bottom:1px solid #e5eaf1;vertical-align:middle}
img.thumb{width:58px;height:50px;object-fit:cover;border-radius:5px}
.btn{display:inline-block;background:#255ab0;color:white;border:0;border-radius:7px;padding:9px 15px;text-decoration:none;cursor:pointer;font:inherit}
.btn.danger{background:#b33d4b}.btn.ghost{background:#eaf0f9;color:#263e63}
.actions{display:flex;align-items:center;gap:7px;flex-wrap:wrap}.actions form{margin:0}
label{display:block;font-weight:600;margin:16px 0 6px}
input,select,textarea{width:100%;padding:10px;border:1px solid #bac6d5;border-radius:7px;background:white;font:inherit}
input[type=checkbox]{width:auto}.error{color:#af293b;font-size:14px}.alert{padding:12px 14px;background:#e9f8f0;border-radius:7px;margin:14px 0}.alert.bad{background:#fce9e9}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:14px}
.stat{border:1px solid #e4eaf2;background:white;padding:20px;border-radius:10px}.stat strong{font-size:30px}
a{color:#2359a9}.muted{color:#647187}
</style></head>
<body>
<nav>
<strong>Hind Bundoq · Admin</strong>
<a href="{{ route('dashboard') }}">Dashboard</a>
<a href="{{ route('users.index') }}">Users</a>
<a href="{{ route('sellers.index') }}">Sellers</a>
<a href="{{ route('categories.index') }}">Categories</a>
<a href="{{ route('products.index') }}">Products</a>
<a href="{{ route('orders.index') }}">Orders</a>
</nav>
<main>
<h1>@yield('title','Dashboard')</h1>
@if(session('success'))<p class="alert">{{ session('success') }}</p>@endif
@if(session('error'))<p class="alert bad">{{ session('error') }}</p>@endif
<div class="panel">@yield('content')</div>
</main>
</body></html>
