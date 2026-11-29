@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<p class="muted">Ringkasan pesanan laundry saat ini.</p><div class="stats">@foreach(\App\Models\Pesanan::STATUS as $s)<a class="stat" href="{{route('status.index',['status'=>$s])}}"><span>{{ $s }}</span><strong>{{ $jumlah[$s]??0 }}</strong></a>@endforeach</div>
<div class="panel"><div class="toolbar"><h2>Transaksi Terbaru</h2><a class="button" href="{{route('pesanan.create')}}">+ Transaksi Baru</a></div><div class="table-wrap"><table><thead><tr><th>No. Pesanan</th><th>Pelanggan</th><th>Tanggal Masuk</th><th>Status</th><th>Total</th><th>Pembayaran</th></tr></thead><tbody>@forelse($terbaru as $p)<tr><td><a href="{{route('pesanan.show',$p)}}">{{$p->nomor_pesanan}}</a></td><td>{{$p->pelanggan->nama_pelanggan}}</td><td>{{$p->tanggal_masuk->format('d/m/Y H:i')}}</td><td>@include('partials.status',['status'=>$p->status_pesanan])</td><td>Rp {{number_format($p->total_biaya,2,',','.')}}</td><td>{{$p->lunas?'Lunas':'Belum Lunas'}}</td></tr>@empty<tr><td colspan="6" class="empty">Belum ada transaksi.</td></tr>@endforelse</tbody></table></div></div>
@endsection
