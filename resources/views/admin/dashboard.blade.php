@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <h4 class="mb-2">Selamat datang, {{ auth()->user()->nama }}!</h4>
        <p class="text-muted mb-0">
            Anda masuk sebagai <strong class="text-uppercase">{{ auth()->user()->role }}</strong>.
            Autentikasi dan pembagian hak akses pada Fase 2 telah aktif.
        </p>
    </div>
</div>
@endsection