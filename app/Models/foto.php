<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    use HasFactory;

    protected $table = 'foto';

    public $timestamps = false;

    protected $fillable = [
        'FotoID',
        'JudulFoto',
        'DeskripsiFoto',
        'TangggalUnggah',
        'LokasiFile',
        'UserID',
        'AlbumID',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'UserID');
    }

    public function album()
    {
        return $this->belongsTo(Album::class, 'AlbumID');
    }

    public function komentarFoto()
    {
        return $this->hasMany(KomentarFoto::class, 'FotoID')->latest('id');
    }

    public function likeFoto()
    {
        return $this->hasMany(LikeFoto::class, 'FotoID');
    }
}
