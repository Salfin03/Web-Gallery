<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Registrasi Galeri Foto</title>
	<style>
		:root {
			color-scheme: light;
			--paper: #f6f0e8;
			--surface: rgba(255, 250, 244, 0.84);
			--surface-strong: #fffdf8;
			--ink: #1e1a16;
			--muted: #6e645b;
			--accent: #c25b31;
			--accent-dark: #8b3d21;
			--line: rgba(30, 26, 22, 0.12);
			--shadow: 0 20px 60px rgba(92, 60, 35, 0.12);
		}
		* { box-sizing: border-box; }
		body {
			margin: 0;
			min-height: 100vh;
			font-family: Georgia, "Times New Roman", serif;
			background:
				radial-gradient(circle at top left, rgba(194, 91, 49, 0.22), transparent 28%),
				radial-gradient(circle at 85% 15%, rgba(47, 109, 101, 0.18), transparent 22%),
				linear-gradient(180deg, #f3eadf 0%, #f9f4ee 50%, #f4ede3 100%);
			color: var(--ink);
			display: grid;
			place-items: center;
			padding: 24px;
		}
		.card {
			width: min(560px, 100%);
			background: var(--surface);
			border: 1px solid var(--line);
			border-radius: 28px;
			padding: 32px;
			box-shadow: var(--shadow);
			backdrop-filter: blur(12px);
		}
		h1 { margin: 0 0 8px; font-size: clamp(2rem, 5vw, 2.8rem); }
		p { margin: 0 0 24px; color: var(--muted); }
		.grid { display: grid; gap: 16px; grid-template-columns: 1fr 1fr; }
		.full { grid-column: 1 / -1; }
		label { display: block; margin-bottom: 8px; font-size: 0.95rem; }
		input {
			width: 100%;
			border: 1px solid var(--line);
			border-radius: 14px;
			padding: 14px 16px;
			background: rgba(248, 244, 239, 0.95);
		}
		button {
			width: 100%;
			border: 0;
			border-radius: 999px;
			padding: 14px 18px;
			margin-top: 20px;
			background: linear-gradient(135deg, var(--accent), var(--accent-dark));
			color: #fff;
			font-weight: 700;
			cursor: pointer;
		}
		.errors, .actions { margin-top: 18px; }
		.errors {
			padding: 12px 14px;
			border-radius: 14px;
			background: rgba(194, 91, 49, 0.1);
			color: #8b3d21;
		}
		.actions a { color: var(--accent-dark); }
		@media (max-width: 640px) {
			.grid { grid-template-columns: 1fr; }
		}
	</style>
</head>
<body>
	<form class="card" method="POST" action="{{ route('register') }}">
		@csrf
		<h1>Buat akun galeri</h1>
		<p>Akun baru otomatis memiliki role user. Role admin disediakan melalui seed database.</p>

		@if ($errors->any())
			<div class="errors">{{ $errors->first() }}</div>
		@endif

		<div class="grid">
			<div>
				<label for="username">Username</label>
				<input id="username" type="text" name="username" value="{{ old('username') }}" required>
			</div>
			<div>
				<label for="email">Email</label>
				<input id="email" type="email" name="email" value="{{ old('email') }}" required>
			</div>
			<div class="full">
				<label for="nama_lengkap">Nama lengkap</label>
				<input id="nama_lengkap" type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required>
			</div>
			<div class="full">
				<label for="alamat">Alamat</label>
				<input id="alamat" type="text" name="alamat" value="{{ old('alamat') }}" required>
			</div>
			<div>
				<label for="password">Password</label>
				<input id="password" type="password" name="password" required>
			</div>
			<div>
				<label for="password_confirmation">Konfirmasi password</label>
				<input id="password_confirmation" type="password" name="password_confirmation" required>
			</div>
		</div>

		<button type="submit">Daftar</button>

		<div class="actions">
			Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a><br>
			<a href="{{ route('gallery.index') }}">Kembali ke galeri</a>
		</div>
	</form>
</body>
</html>
