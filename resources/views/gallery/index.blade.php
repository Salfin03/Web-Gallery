<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Album Galeri</title>
    <style>
        :root {
            color-scheme: light;
            --paper: #f6f0e8;
            --surface: rgba(255, 250, 244, 0.84);
            --surface-strong: #fffdf8;
            --ink: #1e1a16;
            --muted: #6e645b;
            --line: rgba(30, 26, 22, 0.12);
            --accent: #c25b31;
            --accent-deep: #8b3d21;
            --danger: #9a2f2f;
            --shadow: 0 20px 60px rgba(92, 60, 35, 0.12);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            color: var(--ink);
            background:
                radial-gradient(circle at top left, rgba(194, 91, 49, 0.22), transparent 28%),
                radial-gradient(circle at 85% 15%, rgba(47, 109, 101, 0.18), transparent 22%),
                linear-gradient(180deg, #f3eadf 0%, #f9f4ee 50%, #f4ede3 100%);
            min-height: 100vh;
        }
        .shell {
            width: min(1180px, calc(100% - 32px));
            margin: 0 auto;
            padding: 24px 0 48px;
        }
        .hero,
        .upload,
        .card,
        .flash,
        .empty {
            border: 1px solid var(--line);
            border-radius: 28px;
            background: var(--surface-strong);
            box-shadow: var(--shadow);
        }
        .hero {
            padding: 28px;
            background: var(--surface);
            backdrop-filter: blur(12px);
        }
        .topbar,
        .section-head,
        .album-footer,
        .nav-links,
        .meta-row,
        .inline-actions {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
            justify-content: space-between;
        }
        .kicker,
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.76);
            font-size: 0.9rem;
        }
        h1 {
            margin: 16px 0 10px;
            font-size: clamp(2.6rem, 7vw, 5rem);
            line-height: 0.95;
            max-width: 11ch;
        }
        .lead,
        .muted,
        .card-copy,
        .section-head p {
            color: var(--muted);
        }
        .lead {
            max-width: 58ch;
            font-size: 1.05rem;
        }
        .hero-grid,
        .stats,
        .albums,
        .gallery,
        .upload-grid {
            display: grid;
            gap: 16px;
        }
        .hero-grid {
            grid-template-columns: 1.3fr 0.9fr;
            margin-top: 24px;
        }
        .stats,
        .albums,
        .gallery {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .stat {
            padding: 18px;
            border: 1px solid var(--line);
            border-radius: 24px;
            background: var(--surface-strong);
        }
        .stat strong {
            display: block;
            margin-top: 8px;
            font-size: 1.8rem;
        }
        .button,
        button {
            border: 0;
            border-radius: 999px;
            padding: 12px 18px;
            cursor: pointer;
            font: inherit;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .button-primary,
        .upload button {
            color: #fff;
            background: linear-gradient(135deg, var(--accent), var(--accent-deep));
        }
        .button-secondary {
            color: var(--ink);
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid var(--line);
        }
        .button-danger {
            color: var(--danger);
            background: rgba(154, 47, 47, 0.12);
            border: 1px solid rgba(154, 47, 47, 0.18);
        }
        .section {
            margin-top: 28px;
        }
        .upload,
        .flash,
        .empty,
        .card-body {
            padding: 20px;
        }
        .upload-grid {
            grid-template-columns: 1fr 1fr;
            align-items: end;
        }
        .upload-actions {
            grid-column: 1 / -1;
            display: flex;
            justify-content: flex-end;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }
        input[type="text"],
        select,
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 13px 14px;
            border-radius: 14px;
            border: 1px solid var(--line);
            background: rgba(248, 244, 239, 0.95);
            font: inherit;
        }
        textarea {
            min-height: 120px;
            resize: vertical;
        }
        .card {
            overflow: hidden;
        }
        .cover {
            position: relative;
        }
        .cover::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 0%, rgba(30, 26, 22, 0.08) 100%);
        }
        .card img {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            background: #eadfd2;
        }
        .card h3 {
            margin: 0 0 10px;
            font-size: 1.4rem;
        }
        .card-copy {
            margin: 0 0 14px;
        }
        .flash {
            margin-top: 18px;
            background: rgba(47, 109, 101, 0.08);
        }
        .empty {
            text-align: center;
        }
        .locked-note {
            padding: 18px;
            border-radius: 20px;
            border: 1px dashed rgba(30, 26, 22, 0.18);
            background: rgba(255, 255, 255, 0.52);
            color: var(--muted);
        }
        @media (max-width: 980px) {
            .hero-grid,
            .stats,
            .albums,
            .gallery,
            .upload-grid {
                grid-template-columns: 1fr;
            }
            .topbar,
            .section-head {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="shell">
        <section class="hero">
            <div class="topbar">
                <div>
                    <span class="kicker">Dashboard Web Galeri Foto</span>
                    <h1>Lihat daftar album dulu, buka isi lengkapnya setelah login.</h1>
                    <p class="lead">
                        Pengunjung yang belum login atau register tetap bisa melihat album yang tersedia. Untuk melihat isi album lebih jauh, masuk dulu sebagai user atau admin.
                    </p>
                </div>
                <div>
                    @if ($user)
                        <div class="badge">Login sebagai {{ $user->username }} • {{ $user->isAdmin() ? 'admin' : 'user' }}</div>
                        <div class="nav-links" style="margin-top: 12px;">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="button-secondary" type="submit">Logout</button>
                            </form>
                        </div>
                    @else
                        <div class="nav-links">
                            <a class="button button-secondary" href="{{ route('login') }}">Login</a>
                            <a class="button button-primary" href="{{ route('register') }}">Register</a>
                        </div>
                    @endif
                </div>
            </div>

            @if (session('status'))
                <div class="flash">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="flash" style="background: rgba(154, 47, 47, 0.08); color: var(--danger);">
                    {{ $errors->first() }}
                </div>
            @endif
        </section>

        @auth
            <section class="section">
                <div class="section-head">
                    <div>
                        <h2>Upload foto</h2>
                        <p>Pilih album yang sudah ada atau isi album baru untuk menentukan tujuan upload foto.</p>
                    </div>
                </div>
                <form class="upload" method="POST" action="{{ route('photos.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="upload-grid">
                        <div>
                            <label for="album_id">Pilih album</label>
                            <select id="album_id" name="album_id">
                                <option value="">Buat album baru</option>
                                @foreach ($userAlbums as $userAlbum)
                                    <option value="{{ $userAlbum->id }}" @selected(old('album_id') == $userAlbum->id)>
                                        {{ $userAlbum->NamaAlbum }} ({{ $userAlbum->foto_count }} foto)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="nama_album">Nama album baru</label>
                            <input id="nama_album" type="text" name="nama_album" value="{{ old('nama_album') }}" placeholder="Isi jika ingin membuat album baru">
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <label for="deskripsi_album">Deskripsi album baru</label>
                            <textarea id="deskripsi_album" name="deskripsi_album" placeholder="Deskripsi album ini akan dipakai jika Anda membuat album baru.">{{ old('deskripsi_album') }}</textarea>
                        </div>
                        <div>
                            <label for="judul_foto">Judul foto</label>
                            <input id="judul_foto" type="text" name="judul_foto" value="{{ old('judul_foto') }}" required>
                        </div>
                        <div>
                            <label for="foto">File gambar</label>
                            <input id="foto" type="file" name="foto" accept="image/*" required>
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <label for="deskripsi_foto">Deskripsi foto</label>
                            <textarea id="deskripsi_foto" name="deskripsi_foto" placeholder="Tambahkan cerita singkat, lokasi, atau konteks foto ini.">{{ old('deskripsi_foto') }}</textarea>
                        </div>
                        <div class="upload-actions">
                            <button type="submit">Upload foto</button>
                        </div>
                    </div>
                </form>
            </section>
        @endauth

        <section class="section">
            <div class="section-head">
                <div>
                    <h2>Daftar album</h2>
                    <p>Tamu bisa melihat album yang ada. Tombol detail akan meminta login bila belum punya akses.</p>
                </div>
            </div>

            @if ($albums->isEmpty())
                <div class="empty">Belum ada album yang tersedia.</div>
            @else
                <div class="albums">
                    @foreach ($albums as $album)
                        @php($cover = $album->foto->first())
                        <article class="card">
                            <div class="cover">
                                @if ($cover)
                                    <img src="{{ route('photos.image', $cover) }}" alt="{{ $album->NamaAlbum }}">
                                @else
                                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 800 600'%3E%3Crect width='800' height='600' fill='%23eadfd2'/%3E%3Ccircle cx='190' cy='180' r='68' fill='%23d8b593'/%3E%3Cpath d='M80 470l150-180 90 100 95-70 170 150H80z' fill='%23c7983a'/%3E%3C/svg%3E" alt="Album tanpa cover">
                                @endif
                            </div>
                            <div class="card-body">
                                <div class="meta-row">
                                    <span class="badge">{{ $album->user?->username ?? 'tanpa user' }}</span>
                                    <span class="badge">{{ $album->foto_count }} foto</span>
                                </div>
                                <h3>{{ $album->NamaAlbum }}</h3>
                                <p class="card-copy">{{ $album->Deskripsi ?: 'Album galeri yang tersedia untuk dijelajahi.' }}</p>
                                <div class="album-footer">
                                    <span class="badge">{{ $album->TanggalDibuat }}</span>
                                    @auth
                                        <a class="button button-primary" href="{{ route('albums.show', $album) }}">Lihat lebih jauh</a>
                                    @else
                                        <a class="button button-secondary" href="{{ route('login') }}">Login</a>
                                    @endauth
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        @auth
            <section class="section">
                <div class="section-head">
                    <div>
                        <h2>Foto terbaru</h2>
                        <p>Preview cepat untuk pengguna yang sudah login sebelum masuk ke album tertentu.</p>
                    </div>
                </div>

                @if ($photos->isEmpty())
                    <div class="locked-note">Belum ada foto terbaru yang bisa ditampilkan.</div>
                @else
                    <div class="gallery">
                        @foreach ($photos as $photo)
                            <article class="card">
                                <img src="{{ route('photos.image', $photo) }}" alt="{{ $photo->JudulFoto }}">
                                <div class="card-body">
                                    <div class="meta-row">
                                        <span class="badge">{{ $photo->album?->NamaAlbum ?? 'Tanpa album' }}</span>
                                        <span class="badge">{{ $photo->user?->username ?? 'tanpa user' }}</span>
                                    </div>
                                    <h3>{{ $photo->JudulFoto }}</h3>
                                    <p class="card-copy">{{ $photo->DeskripsiFoto ?: 'Foto ini belum memiliki deskripsi.' }}</p>
                                    @if ($user->isAdmin())
                                        <form method="POST" action="{{ route('photos.destroy', $photo) }}" onsubmit="return confirm('Hapus foto ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button-danger" type="submit">Hapus foto</button>
                                        </form>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        @else
            <section class="section">
                <div class="locked-note">
                    Untuk melihat isi album lebih jauh, foto-foto lengkap, dan fitur upload, silakan login atau register terlebih dahulu.
                </div>
            </section>
        @endauth
    </div>
</body>
</html>