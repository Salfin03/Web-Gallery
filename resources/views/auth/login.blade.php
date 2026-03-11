<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login Galeri Foto</title>
	<style>
		:root {
			color-scheme: light;
			--bg: #f4efe6;
			--panel: rgba(255, 251, 245, 0.9);
			--ink: #221d18;
			--muted: #6a5f56;
			--accent: #b85c38;
			--accent-dark: #8f4324;
			--line: rgba(34, 29, 24, 0.14);
		}
		* { box-sizing: border-box; }
		body {
			margin: 0;
			min-height: 100vh;
			font-family: Georgia, "Times New Roman", serif;
			background:
				radial-gradient(circle at top left, rgba(184, 92, 56, 0.22), transparent 30%),
				radial-gradient(circle at bottom right, rgba(96, 142, 123, 0.24), transparent 28%),
				var(--bg);
			color: var(--ink);
			display: grid;
			place-items: center;
			padding: 24px;
		}
		.card {
			width: min(460px, 100%);
			background: var(--panel);
			border: 1px solid var(--line);
			border-radius: 24px;
			padding: 32px;
			box-shadow: 0 24px 60px rgba(67, 46, 30, 0.12);
			backdrop-filter: blur(10px);
		}
		h1 { margin: 0 0 8px; font-size: clamp(2rem, 5vw, 2.8rem); }
		p { margin: 0 0 24px; color: var(--muted); }
		label { display: block; margin-bottom: 8px; font-size: 0.95rem; }
		input {
			width: 100%;
			border: 1px solid var(--line);
			border-radius: 14px;
			padding: 14px 16px;
			margin-bottom: 16px;
			background: rgba(255, 255, 255, 0.72);
		}
		button {
			width: 100%;
			border: 0;
			border-radius: 999px;
			padding: 14px 18px;
			background: linear-gradient(135deg, var(--accent), var(--accent-dark));
			color: #fff;
			font-weight: 700;
			cursor: pointer;
		}
		.actions, .errors { margin-top: 18px; }
		.actions a { color: var(--accent-dark); }
		.errors {
			padding: 12px 14px;
			border-radius: 14px;
			background: rgba(184, 92, 56, 0.1);
			color: #7d2f18;
		}
	</style>
</head>
<body>
	<form class="card" method="POST" action="{{ route('login') }}">
		@csrf
		<h1>Masuk ke galeri</h1>
		<p>Login sebagai user atau admin untuk mengelola foto.</p>

		@if ($errors->any())
			<div class="errors">{{ $errors->first() }}</div>
		@endif

		<label for="email">Email</label>
		<input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

		<label for="password">Password</label>
		<input id="password" type="password" name="password" required>

		<button type="submit">Login</button>

		<div class="actions">
			Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a><br>
			<a href="{{ route('gallery.index') }}">Kembali ke galeri</a>
		</div>
	</form>
</body>
</html>
