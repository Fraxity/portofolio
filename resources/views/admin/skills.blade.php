<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Skills</title>
    <style>
        body { background-color: #0b0f1a; color: white; font-family: sans-serif; margin: 0; padding: 0; }
        
        /* Navigasi Utama: Teks Putih Abu-abu, Hover Hijau */
        .admin-nav { background-color: #111827; border-bottom: 2px solid #22c55e; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; }
        .nav-links { display: flex; gap: 25px; }
        .nav-links a { color: #a1a1aa; font-weight: bold; text-decoration: none; font-size: 15px; }
        .nav-links a:hover { color: #22c55e; }
        .logout-btn { background: none; border: 1px solid #ef4444; color: #ef4444; padding: 5px 12px; border-radius: 4px; cursor: pointer; }
        .logout-btn:hover { background-color: #ef4444; color: white; }

        .container { padding: 40px; max-w: 1000px; margin: 0 auto; }
        h1 { color: #22c55e; margin-top: 0; }
        
        /* Form Box Tema Hijau */
        .form-box { background-color: #111827; border: 1px solid #22c55e; padding: 20px; border-radius: 6px; margin-bottom: 30px; }
        .form-title { font-weight: bold; color: #22c55e; margin-bottom: 15px; font-size: 14px; text-transform: uppercase; }
        .form-group { margin-bottom: 15px; display: inline-block; margin-right: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-size: 14px; color: #a1a1aa; }
        .form-group input, .form-group select { padding: 8px; background-color: #1f2937; border: 1px solid #4b5563; color: white; border-radius: 4px; width: 200px; }
        .btn-submit { padding: 9px 20px; background-color: #22c55e; border: none; color: black; font-weight: bold; border-radius: 4px; cursor: pointer; }
        .btn-submit:hover { background-color: #16a34a; }

        /* Tabel Data Tema Hijau */
        table { width: 100%; border-collapse: collapse; background-color: #111827; border: 1px solid #374151; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #374151; vertical-align: middle; }
        th { background-color: #1f2937; color: #22c55e; }
        
        .table-input { padding: 6px; background-color: #1f2937; border: 1px solid #4b5563; color: white; border-radius: 4px; width: 90%; }
        .table-select { padding: 6px; background-color: #1f2937; border: 1px solid #4b5563; color: white; border-radius: 4px; width: 95%; }
        
        .btn-save { background-color: #22c55e; border: none; color: black; padding: 5px 10px; font-weight: bold; border-radius: 4px; cursor: pointer; font-size: 12px; }
        .btn-save:hover { background-color: #16a34a; }
        .btn-delete { color: #ef4444; text-decoration: none; font-weight: bold; font-size: 13px; margin-left: 10px; }
        .btn-delete:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <nav class="admin-nav">
        <div class="nav-links">
            <a href="/">Home (Web)</a>
            <a href="/admin/skills">Crud Skill</a>
            <a href="/admin/projects">Crud Project</a>
        </div>
        <form action="/logout" method="POST">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </nav>

    <div class="container">
        <h1>Kelola Data Skills</h1>

        <div class="form-box">
            <div class="form-title">Tambah Skill Baru</div>
            <form action="/admin/skills/store" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nama Skill</label>
                    <input type="text" name="name" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category" required>
                        <option value="Language">Language</option>
                        <option value="Framework">Framework</option>
                        <option value="Tools/Software">Tools/Software</option>
                    </select>
                </div>
                <button type="submit" class="btn-submit">TAMBAH</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nama Skill</th>
                    <th>Kategori</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($skills as $skill)
                    <tr>
                        <form action="/admin/skills/update/{{ $skill->id }}" method="POST">
                            @csrf
                            <td>
                                <input type="text" name="name" value="{{ $skill->name }}" class="table-input" required autocomplete="off">
                            </td>
                            <td>
                                <select name="category" class="table-select" required>
                                    <option value="Language" {{ $skill->category == 'Language' ? 'selected' : '' }}>Language</option>
                                    <option value="Framework" {{ $skill->category == 'Framework' ? 'selected' : '' }}>Framework</option>
                                    <option value="Tools/Software" {{ $skill->category == 'Tools/Software' ? 'selected' : '' }}>Tools/Software</option>
                                </select>
                            </td>
                            <td>
                                <button type="submit" class="btn-save">Simpan</button>
                                <a href="/admin/skills/delete/{{ $skill->id }}" class="btn-delete" onclick="return confirm('Hapus skill ini?')">Hapus</a>
                            </td>
                        </form>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>
</html>