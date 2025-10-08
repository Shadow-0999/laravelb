<table class="table table-bordered table-striped align-middle">
    <thead class="table-primary text-center">
        <tr>
            <th>No</th>
            <th>Nama Guru</th>
            <th>Mata Pelajaran</th>
            <th>Kelas</th>
            <th>Hari</th>
            <th>Jam Mulai</th>
            <th>Jam Selesai</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($jadwals as $i => $jadwal)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $jadwal->guru->nama }}</td>
                <td>{{ $jadwal->guru->mapel }}</td>
                <td>{{ $jadwal->walas->namakelas }}</td>
                <td>{{ $jadwal->hari }}</td>
                <td>{{ $jadwal->mulai }}</td>
                <td>{{ $jadwal->selesai }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center text-muted">Belum ada jadwal pelajaran</td>
            </tr>
        @endforelse
    </tbody>
</table>
