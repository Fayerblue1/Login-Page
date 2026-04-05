<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Halaman Login</title>
</head>
<body>
    <h2>Halaman Login</h2>
    <form action="/login" method="POST">
        @csrf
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
        <button type="submit">Login</button>
    </form>
    <p>belum punya akun? <a href="/register">Register Disini</a></p>
</body>
</html>
