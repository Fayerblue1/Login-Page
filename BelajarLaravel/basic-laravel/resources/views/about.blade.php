@extends('layouts.app')
@section('content')
    <h1>Tentang kami</h1>
    <p>Sekolah ini beridiri pada tahun 200</p>

    <h3>Daftar Guru: </h3>
    <ul>
        @if(count($guru) > 0)
        @foreach ($guru as $name => $pelajaran)
            <li><strong>{{ $name }}</strong> - Pengajar <strong>{{ $pelajaran}}</strong></li>
        @endforeach
        @else
        <h4>Belum ada data guru</h4>
        @endif
    </ul>
@endsection