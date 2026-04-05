<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Halaman Register</title>
</head>
<body>
    <h2>Halaman Register</h2>
    <form action="/register" method="POST">
        @csrf
        <div class="">
            <label for="name">Nama</label>
            <input type="text" name="name" value=" {{ old('name') }}" required>
            @error('name')
                <span style="color: red">{{ $message }}</span>
            @enderror
        </div>
        <br>
        <div class="">
            <label for="email">Email</label>
            <input type="email" name="email" value=" {{ old('email') }}" required>
            @error('email')
                <span style="color: red">{{ $message }}</span>
            @enderror
        </div>
        <br>
        <div class="">
            <label for="password">Password</label>
            <input type="password" name="password" value="{{ old('password') }}" required>
            @error('password')
                <span style="color: red">{{ $message }}</span>
            @enderror
        </div>
        <br>
        <div class="">
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" value="{{ old('password_confirmation') }}" name="password_confirmation" required>
        </div>
        <br>
        <button type="submit">Daftra Sekarang</button>
    </form>
    <p>Sudah punya akun? <a href="/login">Login Disini</a></p>
</body>
</html>
