@extends('layouts.app')

@section('content')
<a href="/profiles/create">Tambah Data Siswa</a>
<h1>Data Siswa Dari Database</h1>

@foreach ($students as $student)
 <p>Nama: {{ $student->name }}</p>
<p>Tanggal Lahir: {{ $student->birth_date }}</p>
<p>Umur: {{ \Carbon\Carbon::parse($student->birth_date)->age }} tahun</p>
<p>Bio: {{ $student->bio }}</p>

<hr>
<h3>Daftar Tugas : {{ $student->name }}</h3>
<ul>
    @foreach ($student->tasks as $tugas)
        <li>
            {{ $tugas->title }} - Status: {{ $tugas->is_completed ? 'Selesai' : 'Belum Selesai' }}
        </li>
        
    @endforeach
</ul>   
@endforeach
@endsection

