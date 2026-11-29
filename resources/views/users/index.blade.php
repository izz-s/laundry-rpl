@extends('layouts.app')
@section('title','Data Pengguna')
@section('content')<div class="panel"><div class="toolbar"><p class="muted">Akun pemilik dan petugas.</p><a class="button" href="{{route('users.create')}}">+ Tambah Pengguna</a></div><div class="table-wrap"><table><thead><tr><th>Nama</th><th>Username</th><th>Role</th><th>Aksi</th></tr></thead><tbody>@foreach($data as $u)<tr><td>{{$u->nama}}</td><td>{{$u->username}}</td><td>{{$u->role}}</td><td><a href="{{route('users.edit',$u)}}">Ubah</a></td></tr>@endforeach</tbody></table></div>@include('partials.pagination')</div>@endsection
