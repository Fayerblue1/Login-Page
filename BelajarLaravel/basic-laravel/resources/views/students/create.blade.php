@extends('layouts.app')

@yield('content')

<form action="/profiles/store" method="POST">
    @csrf
    
    <div>
        @error('name')
            <span style="color: red">{{ $message }}</span><br>
        @enderror
        <label for="name">Nama Lengkap</label><br>
        <input type="text" name="name"><br>
        <label for="birth_date">Tanggal Lahir</label><br>
        <input type="date" name="birth_date"><br>
        <textarea name="bio" id="bio" cols="30" rows="10"></textarea><br>
        <button type="submit">Simpan Data</button>
    </div>

</form>
