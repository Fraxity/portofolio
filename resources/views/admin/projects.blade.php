<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Projects</title>
    <style>
        body { background-color: #0b0f1a; color: white; font-family: sans-serif; margin: 0; padding: 0; }
        
        /* Navigasi Utama: Teks Putih Abu-abu, Hover Hijau */
        .admin-nav { background-color: #111827; border-bottom: 2px solid #22c55e; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; }
        .nav-links { display: flex; gap: 25px; }
        .nav-links a { color: #a1a1aa; font-weight: bold; text-decoration: none; font-size: 15px; }
        .nav-links a:hover { color: #22c55e; }
        .logout-btn { background: none; border: 1px solid #ef4444; color: #ef4444; padding: 5px 12px; border-radius: 4px; cursor: pointer; }
        .logout-btn:hover { background-color: #ef4444; color: white; }

        .container { padding: 40px; max-w: 1100px; margin: 0 auto; }
        h1 { color: #22c55e; margin-top: 0; }
        
        /* Form Box Tema Hijau */
        .form-box { background-color: #111827; border: 1px solid #22c55e; padding: 20px; border-radius: 6px; margin-bottom: 30px; }
        .form-title { font-weight: bold; color: #22c55e; margin-bottom: 15px; font-size: 14px; text-transform: uppercase; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-size: 14px; color: #a1a1aa; }
        .form-group input, .form-group textarea { width: 100%; padding: 8px; box-sizing: border-box; background-color: #1f2937; border: 1px solid #4b5563; color: white; border-radius: 4px; }
        .form-group textarea { height: 60px; resize: none; }
        .btn-submit { padding: 10px 20px; background-color: #22c55e; border: none; color: black; font-weight: bold; border-radius: 4px; cursor: pointer; width: 100%; }
        .btn-submit:hover { background-color: #16a34a; }

        /* Tabel Data Tema Hijau */
        table { width: 100%; border-collapse: collapse; background-color: #111827; border: 1px solid #374151; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #374151; vertical-align: middle; }
        th { background-color: #1f2937; color: #22c55e; }
        
        .table-input { width: 95%; padding: 6px; background-color: #1f2937; border: 1px solid #4b5563; color: white; border-radius: 4px; box-sizing: border-box; }
        .table-textarea { width: 95%; height: 60px; padding: 6px; background-color: #1f2937; border: 1px solid #4b5563; color: white; border-radius: 4px; resize: none; box-sizing: border-box; }

        .btn-save { background-color: #22c55e; border: none; color: black; padding: 6px 12px; font-weight: bold; border-radius: 4px; cursor: pointer; font-size: 12px; display: block; margin-bottom: 8px; width: 65px; text-align: center; }
        .btn-save:hover { background-color: #16a34a; }
        .btn-delete { color: #ef4444; text-decoration: none; font-weight: bold; font-size: 13px; display: block; padding-left: 5px; }
        .btn-delete:hover { text-decoration: underline; }

        .img-preview { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #4b5563; display: block; margin-bottom: 5px; }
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
        <h1>Kelola Data Projects</h1>

        <div class="form-box">
            <div class="form-title">Tambah Proyek Baru</div>
            <form action="/admin/projects/store" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>Judul Proyek (Title)</label>
                    <input type="text" name="title" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" required></textarea>
                </div>
                <div class="form-group">
                    <label>Upload Gambar Proyek</label>
                    <input type="file" name="image" required accept="image/*">
                </div>
                <div class="form-group">
                    <label>Link GitHub</label>
                    <input type="url" name="github_link" autocomplete="off">
                </div>
                <button type="submit" class="btn-submit">TAMBAH PROYEK</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 20%;">Judul Proyek</th>
                    <th style="width: 35%;">Deskripsi</th>
                    <th style="width: 20%;">Gambar</th>
                    <th style="width: 15%;">Link GitHub</th>
                    <th style="width: 10%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($projects as $project)
                    <tr>
                        <form action="/admin/projects/update/{{ $project->id }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <td>
                                <input type="text" name="title" value="{{ $project->title }}" class="table-input" required autocomplete="off">
                            </td>
                            <td>
                                <textarea name="description" class="table-textarea" required>{{ $project->description }}</textarea>
                            </td>
                            <td>
                                @if($project->image && file_exists(storage_path('app/public/assets/img/' . $project->image)))
                                    <img src="{{ asset('storage/assets/img/' . $project->image) }}" class="img-preview" alt="Preview">
                                @else
                                    <span style="font-size: 11px; color: #a1a1aa; display:block;">No image</span>
                                @endif
                                <input type="file" name="image" class="table-input" accept="image/*" style="font-size: 11px; padding: 2px;">
                            </td>
                            <td>
                                <input type="text" name="github_link" value="{{ $project->github_link }}" class="table-input" autocomplete="off">
                            </td>
                            <td>
                                <button type="submit" class="btn-save">Simpan</button>
                                <a href="/admin/projects/delete/{{ $project->id }}" class="btn-delete" onclick="return confirm('Hapus proyek ini?')">Hapus</a>
                            </td>
                        </form>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>
</html>