<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
</head>
<body>
  <h2>Login</h2>

  @if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
  @endif

  <form method="POST" action="{{ route('login.post') }}">
    @csrf
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
  </form>

  <a href="{{ route('landing') }}">
    <button type="button">Kembali</button>
  </a>

</body>
</html>
