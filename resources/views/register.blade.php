<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
    <h2>Register</h2>
    @if(session('errors'))
        <p style="color:red">{{ session('errors') }}</p>
    @endif
    <form method="POST" action="{{ route('register.post') }}">
        @csrf
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        
        <label><input type="radio" name="role" value="admin" onchange="showFields(this.value)" required>Admin</label>
        <label><input type="radio" name="role" value="guru" onchange="showFields(this.value)">Guru</label>
        <label><input type="radio" name="role" value="siswa" onchange="showFields(this.value)">Siswa</label>
        
        <div id="guruFields" style="display:none;">
            <input type="text" name="nama_guru" placeholder="Nama Guru"><br>
            <input type="text" name="mapel" placeholder="Mata Pelajaran"><br>
        </div>

        <div id="siswaFields" style="display:none;">
            <input type="text" name="nama_siswa" placeholder="Nama Siswa"><br>
            <input type="number" name="tb" placeholder="Tinggi Badan"><br>
            <input type="number" name="bb" placeholder="Berat Badan"><br>
        </div>

        <button type="submit">Register</button>
    </form>

    <a href="{{ route('landing') }}">
      <button type="button">Back</button>
    </a>

    <script>
        function showFields(role) {
            const guruFields = document.getElementById('guruFields');
            const siswaFields = document.getElementById('siswaFields');

            guruFields.style.display = 'none';
            siswaFields.style.display = 'none';

            if (role === 'guru') {
                guruFields.style.display = 'block';
            } else if (role === 'siswa') {
                siswaFields.style.display = 'block';
            }
        }
    </script>
</body>
</html>