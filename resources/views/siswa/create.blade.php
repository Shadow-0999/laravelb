<!DOCTYPE html>
<html>
<head>
  <title>Tambah Siswa</title>
</head>
<body>
  <h2>Tambah Siswa</h2>

  {{-- Tampilkan error kalau ada --}}
  @if ($errors->any())
    <div style="color: red;">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('siswa.store') }}">
    @csrf

    <h3>Akun Login</h3>
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>

    <h3>Data Siswa</h3>
    <input type="text" name="nama" placeholder="Nama" required><br>
    <input type="number" name="tb" placeholder="Tinggi Badan (cm)" required><br>
    <input type="number" name="bb" placeholder="Berat Badan (kg)" required><br>

    <button type="submit">Simpan</button>
  </form>
</body>
</html>
