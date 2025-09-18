<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Komputer</title>
    <style>
        body {
            font-family: sans-serif;
            padding: 20px;
            text-align: center;
            background-color: #f9f9f9;
        }

        h2, h3 {
            color: #333;
        }

        .nav-menu {
            margin-bottom: 20px;
        }

        .nav-menu button {
            padding: 10px 15px;
            margin: 5px;
            cursor: pointer;
            background-color: #007BFF;
            border: none;
            color: white;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .nav-menu button:hover {
            background-color: #0056b3;
        }

        hr {
            margin: 20px 0;
        }

        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            margin-top: 10px;
            background-color: white;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        thead tr {
            background-color: #cce5ff;
        }

        .form-group {
            margin-bottom: 15px;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            gap: 10px;
            width: 100%;
        }

        .form-group label {
            width: 120px;
            text-align: right;
        }

        .form-section form {
            width: 400px;
            margin: 0 auto;
            text-align: left;
        }

        input[type="text"] {
            flex: 1;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .form-section button {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        .form-section button:hover {
            background-color: #218838;
        }

        a.edit-button {
            background-color: #007BFF;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
            margin-right: 5px;
        }

        a.edit-button:hover {
            background-color: #0056b3;
        }

        form button.delete-button {
            background-color: #dc3545;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
        }

        form button.delete-button:hover {
            background-color: #c82333;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 10px 20px;
            width: fit-content;
            margin: 20px auto 20px auto;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
            animation: fadeOut 3s forwards;
        }

        @keyframes fadeOut {
            0%   { opacity: 1; }
            80%  { opacity: 1; }
            100% { opacity: 0; display: none; }
        }
    </style>
    <script>
        function showSection(id) {
            const sections = document.querySelectorAll('.section');
            sections.forEach(sec => sec.style.display = 'none');
            const target = document.getElementById(id);
            if (target) target.style.display = 'block';
        }

        window.onload = function() {
            @if(session('editMode'))
                showSection('edit');
            @else
                showSection('view');
            @endif
        };
    </script>
</head>
<body>
    <h2>TOKO KOMPUTER</h2>
    <h3>DIGITAL CONNECT</h3>

    <div class="nav-menu">
        <button onclick="showSection('view')">View Data</button>
        <button onclick="showSection('edit')">Ubah Data</button>
        <button onclick="showSection('input')">Input Data</button>
        <button onclick="showSection('info')">Informasi</button>
    </div>

    <hr>

    <!-- View -->
    <div id="view" class="section">
        <h3>Daftar Komputer</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Merek</th>
                    <th>Tipe</th>
                    <th>Spesifikasi</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($komputer as $d)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $d->kode }}</td>
                    <td>{{ $d->merek }}</td>
                    <td>{{ $d->tipe }}</td>
                    <td>{{ $d->spesifikasi }}</td>
                    <td>{{ rupiah($d->harga) }}</td>
                    <td>{{ $d->stok }}</td>
                    <td>
                        <a href="{{ route('komputer.edit', $d->id) }}" class="edit-button">Edit</a>
                        <form action="{{ route('komputer.destroy', $d->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-button" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Edit -->
    <div id="edit" class="section form-section">
        <h3>Edit Data Komputer</h3>
        @if(isset($editKomputer))
        <form method="POST" action="{{ route('komputer.update', $editKomputer->id) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Kode :</label>
                <input type="text" name="kode" required value="{{ old('kode', $editKomputer->kode) }}">
            </div>
            <div class="form-group">
                <label>Merek :</label>
                <input type="text" name="merek" required value="{{ old('merek', $editKomputer->merek) }}">
            </div>
            <div class="form-group">
                <label>Tipe :</label>
                <input type="text" name="tipe" required value="{{ old('tipe', $editKomputer->tipe) }}">
            </div>
            <div class="form-group">
                <label>Spesifikasi :</label>
                <input type="text" name="spesifikasi" required value="{{ old('spesifikasi', $editKomputer->spesifikasi) }}">
            </div>
            <div class="form-group">
                <label>Harga :</label>
                <input type="text" name="harga" required value="{{ old('harga', $editKomputer->harga) }}">
            </div>
            <div class="form-group">
                <label>Stok :</label>
                <input type="text" name="stok" required value="{{ old('stok', $editKomputer->stok) }}">
            </div>
            <button type="submit">Update</button>
        </form>
        @else
        <p>Pilih data yang ingin diedit dari tabel terlebih dahulu.</p>
        @endif
    </div>

    <!-- Input -->
    <div id="input" class="section form-section">
        <h3>Input Komputer Baru</h3>
        <form method="POST" action="{{ route('komputer.store') }}">
            @csrf
            <div class="form-group">
                <label>Kode :</label>
                <input type="text" name="kode" required>
            </div>
            <div class="form-group">
                <label>Merek :</label>
                <input type="text" name="merek" required>
            </div>
            <div class="form-group">
                <label>Tipe :</label>
                <input type="text" name="tipe" required>
            </div>
            <div class="form-group">
                <label>Spesifikasi :</label>
                <input type="text" name="spesifikasi" required>
            </div>
            <div class="form-group">
                <label>Harga :</label>
                <input type="text" name="harga" required>
            </div>
            <div class="form-group">
                <label>Stok :</label>
                <input type="text" name="stok" required>
            </div>
            <button type="submit">Simpan</button>
        </form>
    </div>

    <!-- Informasi -->
    <div id="info" class="section">
        <h3>Informasi</h3>
        <p>Aplikasi ini digunakan untuk mengelola data komputer. Anda bisa melihat, menambah, dan menghapus data komputer dari sistem ini.</p>
    </div>

    @if (session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
    @endif

</body>
</html>
