<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Foto;
use App\Models\KomentarFoto;
use App\Models\LikeFoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HomeController extends Controller
{
	public function index(): View
	{
		$user = Auth::user();
		$userAlbums = collect();

		$albums = Album::with(['user', 'foto' => function ($query) {
			$query->latest('id');
		}])
			->withCount('foto')
			->latest('id')
			->get();

		$photos = collect();

		if ($user) {
			$photos = Foto::with(['user', 'album'])->latest('id')->take(6)->get();
			$userAlbums = Album::where('UserID', $user->id)
				->withCount('foto')
				->latest('id')
				->get();
		}

		return view('gallery.index', [
			'albums' => $albums,
			'photos' => $photos,
			'user' => $user,
			'userAlbums' => $userAlbums,
		]);
	}

	public function show(Album $album): View
	{
		$user = Auth::user();

		$album->load([
			'user',
			'foto' => function ($query) {
				$query->with(['user', 'komentarFoto.user'])
					->withCount(['likeFoto', 'komentarFoto'])
					->latest('id');
			},
		]);

		$likedPhotoIds = LikeFoto::where('UserID', $user->id)
			->whereIn('FotoID', $album->foto->pluck('id'))
			->pluck('FotoID');

		$album->foto->each(function (Foto $photo) use ($likedPhotoIds) {
			$photo->setAttribute('liked_by_current_user', $likedPhotoIds->contains($photo->id));
		});

		return view('gallery.show', [
			'album' => $album,
			'user' => $user,
		]);
	}

	public function store(Request $request): RedirectResponse
	{
		$validated = $request->validate([
			'judul_foto' => ['required', 'string', 'max:255'],
			'deskripsi_foto' => ['nullable', 'string', 'max:2000'],
			'album_id' => ['nullable', 'integer'],
			'nama_album' => ['nullable', 'string', 'max:255'],
			'deskripsi_album' => ['nullable', 'string', 'max:2000'],
			'foto' => ['required', 'image', 'max:5120'],
		]);

		$user = $request->user();

		if (! empty($validated['album_id'])) {
			$album = Album::where('id', $validated['album_id'])
				->where('UserID', $user->id)
				->first();

			if (! $album) {
				throw ValidationException::withMessages([
					'album_id' => 'Album yang dipilih tidak valid.',
				]);
			}
		} else {
			$request->validate([
				'nama_album' => ['required', 'string', 'max:255'],
			]);

			$album = Album::firstOrCreate(
				[
					'UserID' => $user->id,
					'NamaAlbum' => $validated['nama_album'],
				],
				[
					'Deskripsi' => $validated['deskripsi_album'] ?: 'Album dibuat saat upload foto.',
					'TanggalDibuat' => now()->toDateString(),
				]
			);
		}

		$path = $request->file('foto')->store('gallery', 'public');

		Foto::create([
			'FotoID' => (string) Str::uuid(),
			'JudulFoto' => $validated['judul_foto'],
			'DeskripsiFoto' => $validated['deskripsi_foto'] ?? null,
			'TangggalUnggah' => now()->toDateString(),
			'LokasiFile' => $path,
			'UserID' => $user->id,
			'AlbumID' => $album->id,
		]);

		return redirect()
			->route('gallery.index')
			->with('status', 'Foto berhasil diunggah ke album '.$album->NamaAlbum.'.');
	}

	public function destroy(Request $request, Foto $foto): RedirectResponse
	{
		abort_unless($request->user()->isAdmin(), 403);

		if ($foto->LokasiFile) {
			Storage::disk('public')->delete($foto->LokasiFile);
		}

		$foto->delete();

		return redirect()
			->route('gallery.index')
			->with('status', 'Foto berhasil dihapus oleh admin.');
	}

	public function image(Foto $foto): StreamedResponse
	{
		abort_unless($foto->LokasiFile && Storage::disk('public')->exists($foto->LokasiFile), 404);

		return Storage::disk('public')->response($foto->LokasiFile, $foto->JudulFoto);
	}

	public function storeComment(Request $request, Foto $foto): RedirectResponse
	{
		$validated = $request->validate([
			'isi_komentar' => ['required', 'string', 'max:255'],
		]);

		KomentarFoto::create([
			'IsiKomentar' => $validated['isi_komentar'],
			'TanggalKomentar' => now()->toDateString(),
			'FotoID' => $foto->id,
			'UserID' => $request->user()->id,
		]);

		return redirect()
			->route('albums.show', $foto->AlbumID)
			->with('status', 'Komentar berhasil ditambahkan.');
	}

	public function destroyComment(Request $request, KomentarFoto $komentarFoto): RedirectResponse
	{
		$user = $request->user();
		abort_unless($user->isAdmin() || $komentarFoto->UserID === $user->id, 403);

		$albumId = Foto::where('id', $komentarFoto->FotoID)->value('AlbumID');
		$komentarFoto->delete();

		return redirect()
			->route('albums.show', $albumId)
			->with('status', 'Komentar berhasil dihapus.');
	}

	public function toggleLike(Request $request, Foto $foto): RedirectResponse
	{
		$existingLike = LikeFoto::where('FotoID', $foto->id)
			->where('UserID', $request->user()->id)
			->first();

		if ($existingLike) {
			$existingLike->delete();
			$message = 'Like pada foto dibatalkan.';
		} else {
			LikeFoto::create([
				'FotoID' => $foto->id,
				'UserID' => $request->user()->id,
				'TanggalLike' => now()->toDateString(),
			]);

			$message = 'Foto berhasil disukai.';
		}

		return redirect()
			->route('albums.show', $foto->AlbumID)
			->with('status', $message);
	}
}
