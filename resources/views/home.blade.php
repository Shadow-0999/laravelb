<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Home</title>
</head>
<body>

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



  {{-- ===================== GURU ===================== --}}
  @if (session('admin_role') === 'guru')
    <h2>Halo, Guru {{ session('admin_username') }}</h2>
    <a href="{{ route('logout') }}">Logout</a>

    <h3>Nama: {{ $guru->nama }}</h3>
    <h3>Mapel: {{ $guru->mapel }}</h3>

    {{-- Jadwal Mengajar --}}
    @if($guru->kbm && $guru->kbm->count() > 0)
      <h3>Jadwal Mengajar:</h3>
      <table border="1" cellpadding="8">
        <thead>
          <tr>
            <th>No</th>
            <th>Kelas</th>
            <th>Mata Pelajaran</th>
            <th>Jam Mulai</th>
            <th>Jam Selesai</th>
          </tr>
        </thead>
        <tbody>
          @foreach($guru->kbm as $i => $jadwal)
            <tr>
              <td>{{ $i + 1 }}</td>
              <td>{{ $jadwal->walas->jenjang }} {{ $jadwal->walas->namakelas }}</td>
              <td>{{ $jadwal->guru?->mapel }}</td>
              <td>{{ $jadwal->mulai }}</td>
              <td>{{ $jadwal->selesai }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @else
      <p><em>Tidak ada jadwal mengajar.</em></p>
    @endif

    {{-- Jika guru juga wali kelas --}}
    @if($guru->walas)
      <h3>Wali Kelas: {{ $guru->walas->jenjang }} {{ $guru->walas->namakelas }}</h3>
      <h4>Daftar Murid di Kelas Ini:</h4>
      <table border="1" cellpadding="8">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Tinggi</th>
            <th>Berat</th>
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
    @endif
  @endif



  {{-- ===================== WALAS ===================== --}}
  @if (session('admin_role') === 'walas')
    <h2>Halo, Wali Kelas {{ session('admin_username') }}</h2>
    <a href="{{ route('logout') }}">Logout</a>

    <h3>Kelas: {{ $walas->jenjang }} {{ $walas->namakelas }}</h3>

    <h3>Daftar Siswa:</h3>
    <table border="1" cellpadding="8">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Tinggi</th>
          <th>Berat</th>
        </tr>
      </thead>
      <tbody>
        @foreach($walas->kelas as $i => $kelas)
          <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $kelas->siswa->nama }}</td>
            <td>{{ $kelas->siswa->tb }}</td>
            <td>{{ $kelas->siswa->bb }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>

    <h3>Daftar Guru:</h3>
    <table border="1" cellpadding="8">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Guru</th>
          <th>Mapel</th>
        </tr>
      </thead>
      <tbody>
        @foreach($walas->kbm as $i => $k)
          <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $k->guru->nama }}</td>
            <td>{{ $k->guru->mapel }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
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

</body>
</html>
