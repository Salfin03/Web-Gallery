<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $album->NamaAlbum }} - Detail Album</title>
    <style>
        :root {
            --paper: #f7f2eb;
            --surface: #fffdf9;
            --ink: #1f1a16;
            --muted: #6b625a;
            --line: rgba(31, 26, 22, 0.12);
            --accent: #b75a32;
            --danger: #9a2f2f;
            --shadow: 0 18px 54px rgba(92, 60, 35, 0.12);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            background: linear-gradient(180deg, #f4ebe1 0%, #f8f3ec 100%);
            color: var(--ink);
        }
        .shell {
            width: min(1180px, calc(100% - 32px));
            margin: 0 auto;
            padding: 28px 0 48px;
        }
        .hero,
        .card,
        .empty,
        .flash {
            border: 1px solid var(--line);
            border-radius: 28px;
            background: var(--surface);
            box-shadow: var(--shadow);
        }
        .hero {
            padding: 28px;
            margin-bottom: 24px;
        }
        .topbar,
        .meta-row,
        .gallery {
            display: grid;
            gap: 16px;
        }
        .topbar {
            grid-template-columns: 1.4fr auto;
            align-items: start;
        }
        .meta-row {
            grid-template-columns: repeat(3, max-content);
        }
        .badge,
        .button,
        button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 999px;
            font: inherit;
            text-decoration: none;
        }
        .badge {
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.8);
        }
        .button {
            background: var(--accent);
            color: #fff;
        }
        .button-secondary {
            background: rgba(255, 255, 255, 0.8);
            color: var(--ink);
            border: 1px solid var(--line);
        }
        .button-danger {
            border: 1px solid rgba(154, 47, 47, 0.18);
            background: rgba(154, 47, 47, 0.12);
            color: var(--danger);
        }
        .button-like {
            border: 1px solid rgba(183, 90, 50, 0.18);
            background: rgba(183, 90, 50, 0.1);
            color: var(--accent);
        }
        h1 {
            margin: 0 0 10px;
            font-size: clamp(2.2rem, 6vw, 4rem);
        }
        p { color: var(--muted); }
        .gallery {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .card {
            overflow: hidden;
        }
        .card img {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            background: #eadfd2;
        }
        .card-body {
            padding: 18px;
        }
        .card h3 {
            margin: 0 0 10px;
            font-size: 1.35rem;
        }
        .flash,
        .empty {
            padding: 28px;
        }
        .empty {
            text-align: center;
        }
        .flash {
            margin-bottom: 24px;
        }
        .photo-actions,
        .comment-list {
            display: grid;
            gap: 12px;
        }
        .photo-actions {
            margin-top: 16px;
        }
        .comment-form {
            display: grid;
            gap: 10px;
            margin-top: 8px;
        }
        .comment-form textarea {
            width: 100%;
            min-height: 90px;
            padding: 12px 14px;
            border-radius: 16px;
            border: 1px solid var(--line);
            background: rgba(248, 244, 239, 0.95);
            font: inherit;
            resize: vertical;
        }
        .comment-item {
            padding: 12px 14px;
            border-radius: 18px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.72);
        }
        .comment-item strong {
            display: block;
            margin-bottom: 6px;
        }
        .comment-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 8px;
        }
        .action-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        @media (max-width: 980px) {
            .topbar,
            .gallery,
            .meta-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="shell">
        <section class="hero">
            <div class="topbar">
                <div>
                    <h1>{{ $album->NamaAlbum }}</h1>
                    <p>{{ $album->Deskripsi ?: 'Album galeri tanpa deskripsi tambahan.' }}</p>
                    <div class="meta-row">
                        <span class="badge">Pemilik: {{ $album->user?->username ?? 'tanpa user' }}</span>
                        <span class="badge">{{ $album->TanggalDibuat }}</span>
                        <span class="badge">{{ $album->foto->count() }} foto</span>
                    </div>
                </div>
                <div>
                    <a class="button-secondary button" href="{{ route('gallery.index') }}">Kembali ke dashboard</a>
                </div>
            </div>
        </section>

        @if (session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="flash">{{ $errors->first() }}</div>
        @endif

        @if ($album->foto->isEmpty())
            <div class="empty">Album ini belum memiliki foto.</div>
        @else
            <div class="gallery">
                @foreach ($album->foto as $photo)
                    <article class="card">
                        <img src="{{ route('photos.image', $photo) }}" alt="{{ $photo->JudulFoto }}">
                        <div class="card-body">
                            <span class="badge">{{ $photo->user?->username ?? 'tanpa user' }}</span>
                            <h3>{{ $photo->JudulFoto }}</h3>
                            <p>{{ $photo->DeskripsiFoto ?: 'Foto ini belum memiliki deskripsi.' }}</p>
                            <div class="meta-row">
                                <span class="badge">{{ $photo->TangggalUnggah }}</span>
                                <span class="badge">{{ $photo->like_foto_count }} like</span>
                                <span class="badge">{{ $photo->komentar_foto_count }} komentar</span>
                            </div>

                            <div class="photo-actions">
                                <div class="action-row">
                                    <form method="POST" action="{{ route('photos.likes.toggle', $photo) }}">
                                        @csrf
                                        <button class="button-like" type="submit">
                                            {{ $photo->liked_by_current_user ? 'Batal like' : 'Like foto' }}
                                        </button>
                                    </form>

                                    @if ($user->isAdmin())
                                        <form method="POST" action="{{ route('photos.destroy', $photo) }}" onsubmit="return confirm('Hapus foto ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button-danger" type="submit">Hapus foto</button>
                                        </form>
                                    @endif
                                </div>

                                <form class="comment-form" method="POST" action="{{ route('photos.comments.store', $photo) }}">
                                    @csrf
                                    <label for="isi_komentar_{{ $photo->id }}">Tulis komentar</label>
                                    <textarea id="isi_komentar_{{ $photo->id }}" name="isi_komentar" placeholder="Bagikan pendapat Anda tentang foto ini." required>{{ old('isi_komentar') }}</textarea>
                                    <button type="submit">Kirim komentar</button>
                                </form>

                                <div class="comment-list">
                                    @forelse ($photo->komentarFoto as $comment)
                                        <div class="comment-item">
                                            <div class="comment-head">
                                                <strong>{{ $comment->user?->username ?? 'tanpa user' }}</strong>
                                                @if ($user->isAdmin() || $comment->UserID === $user->id)
                                                    <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Hapus komentar ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="button-danger" type="submit">Hapus komentar</button>
                                                    </form>
                                                @endif
                                            </div>
                                            <p>{{ $comment->IsiKomentar }}</p>
                                            <span class="badge">{{ $comment->TanggalKomentar }}</span>
                                        </div>
                                    @empty
                                        <div class="comment-item">
                                            <p>Belum ada komentar untuk foto ini.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>