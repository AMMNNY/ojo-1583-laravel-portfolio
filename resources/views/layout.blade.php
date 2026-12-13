<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Developer Portfolio')</title>
<style>
body{max-width:55rem;margin:2rem auto;padding:0 1rem;color:#253145;background:#f1f5f9;font:1rem/1.55 system-ui}header{padding:1rem 0;border-bottom:1px solid #aebac7}article,form.editor{background:white;padding:1.25rem;margin:1rem 0;border-radius:.6rem}label{display:block;margin:.8rem 0}input,textarea,select,button{font:inherit;padding:.45rem;box-sizing:border-box}input,textarea,select{width:100%}button,.button{background:#254b80;color:white;padding:.4rem .7rem;border:0;border-radius:.35rem;text-decoration:none;cursor:pointer}.actions{display:flex;gap:.6rem;align-items:center}a{color:#233e69}[role=alert]{color:#a31d24}
</style></head><body>
<header><a href="{{ route('profile') }}">Developer Portfolio</a></header>
<main>
@if (session('message')) <p role="status">{{ session('message') }}</p> @endif
@if ($errors->any())
    <ul role="alert">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
@endif
@yield('content')
</main></body></html>
