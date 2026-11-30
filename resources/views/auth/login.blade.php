<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    <form method="POST" action="{{ route('login.proses') }}">
        @csrf

        <p>
            Email
            <input type="email" name="email"
                   value="{{ old('email') }}" required>
        </p>

        <p>
            Kata sandi
            <input type="password" name="password" required>
        </p>

        <button type="submit">Login</button>
    </form>
</body>
</html>