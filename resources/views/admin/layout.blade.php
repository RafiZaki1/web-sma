<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Panel Admin') — SMAN 1 Kota Mojokerto</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",sans-serif;background:#f4f6f8;color:#1c2430;font-size:15px}
        a{color:#0b5cad}
        .top{background:#12324f;color:#fff;padding:14px 24px;display:flex;justify-content:space-between;align-items:center;gap:16px}
        .top a,.top button{color:#fff;text-decoration:none}
        .top nav{display:flex;gap:16px;align-items:center;flex-wrap:wrap}
        .top nav a.on{text-decoration:underline;text-underline-offset:6px;text-decoration-thickness:2px}
        @media(max-width:900px){.top{flex-direction:column;align-items:flex-start}}
        .top button{background:none;border:1px solid rgba(255,255,255,.5);border-radius:6px;padding:6px 12px;cursor:pointer;font:inherit}
        main{max-width:1100px;margin:28px auto;padding:0 20px}
        .card{background:#fff;border:1px solid #dde3ea;border-radius:10px;padding:24px}
        h1{font-size:22px;margin:0 0 18px}
        .row{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px}
        .btn{display:inline-block;background:#0b5cad;color:#fff;border:0;border-radius:6px;padding:9px 16px;font:inherit;cursor:pointer;text-decoration:none}
        .btn:hover{background:#094b8e}
        .btn-light{background:#e8edf3;color:#1c2430}.btn-light:hover{background:#d8e0e9}
        .btn-danger{background:#b42318}.btn-danger:hover{background:#912018}
        .btn:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible{outline:3px solid #f5b70a;outline-offset:2px}
        table{width:100%;border-collapse:collapse}
        th,td{text-align:left;padding:10px 8px;border-bottom:1px solid #e6eaef;vertical-align:middle}
        th{font-size:13px;color:#5a6675;font-weight:600}
        td img{width:72px;height:50px;object-fit:cover;border-radius:6px;background:#e8edf3}
        .tag{display:inline-block;background:#e8f1fb;color:#0b4a8a;border-radius:99px;padding:2px 10px;font-size:12px}
        .tag-star{background:#fff4d1;color:#7a5300}
        label{display:block;font-weight:600;margin-bottom:6px}
        input[type=text],input[type=email],input[type=password],input[type=url],input[type=date],select,textarea{width:100%;padding:9px 11px;border:1px solid #c5cfd9;border-radius:6px;font:inherit;background:#fff}
        textarea{min-height:90px;resize:vertical}
        .field{margin-bottom:16px}
        .grid2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
        @media(max-width:700px){.grid2{grid-template-columns:1fr}.hide-sm{display:none}}
        .hint{font-size:13px;color:#5a6675;margin-top:4px}
        .err{color:#b42318;font-size:13px;margin-top:4px}
        .flash{background:#e7f6ec;border:1px solid #a6dcb7;color:#14532d;padding:10px 14px;border-radius:6px;margin-bottom:18px}
        .actions{display:flex;gap:8px;flex-wrap:wrap}
        nav[role=navigation] svg{width:18px}
    </style>
</head>
<body>
@auth
<div class="top">
    <strong>Admin Smansa</strong>
    <nav>
        <a href="{{ route('admin.news.index') }}" @class(['on' => request()->routeIs('admin.news.*')])>Berita</a>
        @foreach(\App\Admin\AdminResources::all() as $key => $res)
            <a href="{{ route('admin.resource.index', $key) }}" @class(['on' => request()->route('resource') === $key])>{{ $res['label'] }}@if($key === 'inbox-spmb' && ($baru = \App\Models\SpmbInquiry::where('status', 'Baru')->count())) <span class="tag tag-star">{{ $baru }}</span>@endif</a>
        @endforeach
        <a href="{{ route('admin.settings.edit') }}" @class(['on' => request()->routeIs('admin.settings.*')])>Pengaturan</a>
        <a href="{{ route('admin.password.edit') }}" @class(['on' => request()->routeIs('admin.password.*')])>Akun</a>
        <a href="{{ route('home') }}" target="_blank" rel="noopener">Lihat situs</a>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit">Keluar</button></form>
    </nav>
</div>
@endauth
<main>
    @if(session('status'))<div class="flash" role="status">{{ session('status') }}</div>@endif
    @yield('content')
</main>
</body>
</html>
