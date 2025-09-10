<!DOCTYPE html>
<html>
<head>
  <title>Home</title>
</head>
<body>

  {{-- ===================== GURU ===================== --}}
  @if (session('admin_role') === 'guru')
    <h2>Halo, Guru {{ session('admin_username') }}</h2>
    <a href="{{ route('logout') }}">Logout</a>

    <h3>Nama: {{ $guru->nama }}</h3>
    <h3>Mapel: {{ $guru->mapel }}</h3>

    @if($guru->walas)
      <h3>Wali Kelas: {{ $guru->walas->jenjang }} {{ $guru->walas->namakelas }}</h3>
      <h4>Daftar Murid Kelas Ini:</h4>
      <table border="1" cellpadding="8">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Tinggi Badan</th>
            <th>Berat Badan</th>
          </tr>
        </thead>
        <tbody>
          @foreach($guru->walas->kelas as $i => $kelas)
            <tr>
              <td>{{ $i + 1 }}</td>
              <td>{{ $kelas->siswa->nama }}</td>
              <td>{{ $kelas->siswa->tb }}</td>
              <td>{{ $kelas->siswa->bb }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @else
      <p><em>Bukan wali kelas.</em></p>
    @endif
  @endif

{{-- ===================== SISWA ===================== --}}
@if (session('admin_role') === 'siswa')
  <h2>Halo, Siswa {{ session('admin_username') }}</h2>
  <a href="{{ route('logout') }}">Logout</a>

  <h3>Nama: {{ $siswa->nama }}</h3>
  <h3>Tinggi Badan: {{ $siswa->tb }} cm</h3>
  <h3>Berat Badan: {{ $siswa->bb }} kg</h3>

  @if($siswa->kelas)
    <h3>Kelas: {{ $siswa->kelas->walas->jenjang }} {{ $siswa->kelas->walas->namakelas }}</h3>
    <h3>Wali Kelas: {{ $siswa->kelas->walas->guru->nama }}</h3>
  @else
    <p><em>Belum terdaftar di kelas.</em></p>
  @endif
@endif

  {{-- ===================== ADMIN ===================== --}}
  @if (session('admin_role') === 'admin')
    <h2>Halo, Admin {{ session('admin_username') }}</h2>
    <a href="{{ route('logout') }}">Logout</a>

    <a href="{{ route('siswa.create') }}">
      <button>+ Tambah Siswa</button>
    </a>

    <h2>Daftar Semua Siswa</h2>
    <table border="1" cellpadding="8">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Tinggi Badan</th>
          <th>Berat Badan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($daftarSiswa as $i => $s)
          <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $s->nama }}</td>
            <td>{{ $s->tb }}</td>
            <td>{{ $s->bb }}</td>
            <td>
              <a href="{{ route('siswa.edit', $s->idsiswa) }}">Edit</a> |
              <a href="{{ route('siswa.delete', $s->idsiswa) }}" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif

</body>
</html>
