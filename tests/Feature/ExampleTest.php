<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Foto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_guest_can_see_album_list_on_dashboard(): void
    {
        $owner = User::factory()->create([
            'role' => 'pengguna',
        ]);

        Album::create([
            'NamaAlbum' => 'Album Publik',
            'Deskripsi' => 'Album yang bisa dilihat tamu dari dashboard.',
            'TanggalDibuat' => now()->toDateString(),
            'UserID' => $owner->id,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Album Publik');
        $response->assertSee('Login');
    }

    public function test_guest_must_login_to_see_album_detail(): void
    {
        $owner = User::factory()->create([
            'role' => 'pengguna',
        ]);

        $album = Album::create([
            'NamaAlbum' => 'Album Terkunci',
            'Deskripsi' => 'Perlu login untuk buka isi album.',
            'TanggalDibuat' => now()->toDateString(),
            'UserID' => $owner->id,
        ]);

        $response = $this->get(route('albums.show', $album));

        $response->assertRedirect(route('login'));
    }

    public function test_user_can_upload_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'role' => 'pengguna',
        ]);

        $response = $this->actingAs($user)->post(route('photos.store'), [
            'judul_foto' => 'Senja di pantai',
            'foto' => UploadedFile::fake()->create('senja.jpg', 120, 'image/jpeg'),
        ]);

        $response->assertRedirect(route('gallery.index'));
        $this->assertDatabaseHas('foto', [
            'JudulFoto' => 'Senja di pantai',
            'UserID' => $user->id,
        ]);
    }

    public function test_admin_can_delete_photo(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $owner = User::factory()->create([
            'role' => 'pengguna',
        ]);

        $album = Album::create([
            'NamaAlbum' => 'Album Pemilik',
            'Deskripsi' => 'Album untuk test',
            'TanggalDibuat' => now()->toDateString(),
            'UserID' => $owner->id,
        ]);

        Storage::disk('public')->put('gallery/test-delete.jpg', 'fake-image');

        $photo = Foto::create([
            'FotoID' => 'photo-test-admin-delete',
            'JudulFoto' => 'Foto yang akan dihapus',
            'TangggalUnggah' => now()->toDateString(),
            'LokasiFile' => 'gallery/test-delete.jpg',
            'UserID' => $owner->id,
            'AlbumID' => $album->id,
        ]);

        $response = $this->actingAs($admin)->delete(route('photos.destroy', $photo));

        $response->assertRedirect(route('gallery.index'));
        $this->assertDatabaseMissing('foto', [
            'id' => $photo->id,
        ]);
    }

    public function test_non_admin_cannot_delete_photo(): void
    {
        $user = User::factory()->create([
            'role' => 'pengguna',
        ]);

        $owner = User::factory()->create([
            'role' => 'pengguna',
        ]);

        $album = Album::create([
            'NamaAlbum' => 'Album User',
            'Deskripsi' => 'Album untuk test',
            'TanggalDibuat' => now()->toDateString(),
            'UserID' => $owner->id,
        ]);

        $photo = Foto::create([
            'FotoID' => 'photo-test-user-delete',
            'JudulFoto' => 'Foto aman',
            'TangggalUnggah' => now()->toDateString(),
            'LokasiFile' => 'gallery/test-user-delete.jpg',
            'UserID' => $owner->id,
            'AlbumID' => $album->id,
        ]);

        $response = $this->actingAs($user)->delete(route('photos.destroy', $photo));

        $response->assertForbidden();
        $this->assertDatabaseHas('foto', [
            'id' => $photo->id,
        ]);
    }
}
