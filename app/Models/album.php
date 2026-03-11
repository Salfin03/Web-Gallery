<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class album extends Model
{
    use HasFactory;

    protected $table = 'album';

    public $timestamps = false;

    protected $fillable = [
        'NamaAlbum',
        'Deskripsi',
        'TanggalDibuat',
        'UserID',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'UserID');
    }

    public function foto()
    {
        return $this->hasMany(Foto::class, 'AlbumID');
    }
}
