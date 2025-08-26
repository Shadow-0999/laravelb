<!DOCTYPE html>
<html>
<head>
  <title>Home</title>
</head>
<body>

  @if (session('admin_role') === 'guru')
    <h2>Halo, guru {{  session('admin_username') }}</h2>
    <a href="{{ route('logout') }}">Logout</a>
    <h3>Nama: {{ $guru->nama }}</h3>
    <h3>Mata Pelajaran: {{ $guru->mapel }}</h3>
  @endif

  @if (session('admin_role') === 'siswa')
    <h2>Halo, siswa {{  session('admin_username') }}</h2>
    <a href="{{ route('logout') }}">Logout</a>
    <h3>Nama: {{ $siswa->nama }}</h3>
    <h3>Tinggi Badan: {{ $siswa->tb }} cm</h3>
    <h3>Berat Badan: {{ $siswa->bb }} kg</h3>
  @endif

  <h2>Daftar Siswa</h2>
  @if (session('admin_role') === 'admin')
    <a href="{{ route('siswa.create') }}">
      <button>+ Tambah Siswa</button>
    </a>
  @endif

  <table border="1" cellpadding="8">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Tinggi Badan</th>
        <th>Berat Badan</th>
        @if (session('admin_role') === 'admin')
          <th>Aksi</th>
        @endif
      </tr>
    </thead>
    <tbody>
      @foreach($daftarSiswa as $i => $s)
        <tr>
          <td>{{ $i + 1 }}</td>
          <td>{{ $s->nama }}</td>
          <td>{{ $s->tb }}</td>
          <td>{{ $s->bb }}</td>
          @if (session('admin_role') === 'admin')
            <td>
              <a href="{{ route('siswa.edit', $s->id) }}">Edit</a> |
              <a href="{{ route('siswa.delete', $s->id) }}" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
            </td>
          @endif
        </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>