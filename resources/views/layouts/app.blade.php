<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>@yield('title','Laundry') | Laundry</title><link rel="stylesheet" href="{{ asset('css/laundry.css') }}"></head>
<body><header class="top"><a href="{{ route('dashboard') }}" class="brand">Laundry</a><div>{{ auth()->user()->nama }} <span class="muted">({{ auth()->user()->role }})</span></div><form action="{{ route('logout') }}" method="post">@csrf<button class="secondary">Keluar</button></form></header>
<div class="shell"><aside><div class="navlabel">MENU UTAMA</div>
@foreach(['dashboard'=>'Dashboard','pelanggan.index'=>'Pelanggan','layanan.index'=>'Layanan','pesanan.index'=>'Transaksi','status.index'=>'Status Laundry','pembayaran.index'=>'Pembayaran'] as $route=>$label)
<a class="{{ request()->routeIs($route) || ($route==='pesanan.index' && request()->routeIs('pesanan.*')) || ($route==='pelanggan.index' && request()->routeIs('pelanggan.*')) || ($route==='layanan.index' && request()->routeIs('layanan.*')) ? 'active':'' }}" href="{{ route($route) }}">{{ $label }}</a>@endforeach
@if(auth()->user()->role==='pemilik')<div class="navlabel">ADMINISTRASI</div><a class="{{request()->routeIs('laporan.*')?'active':''}}" href="{{route('laporan.index')}}">Laporan</a><a class="{{request()->routeIs('users.*')?'active':''}}" href="{{route('users.index')}}">Pengguna</a>@endif
</aside><main><h1>@yield('title')</h1>
@if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert error"><strong>Periksa kembali data.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')</main></div><footer>Sistem Informasi Pengelolaan Layanan Jasa Laundry</footer></body></html>
