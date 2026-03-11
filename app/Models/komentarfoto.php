<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KomentarFoto extends Model
{
    protected $table = 'komentarfoto';

    public $timestamps = false;

    protected $fillable = [
        'IsiKomentar',
        'TanggalKomentar',
        'FotoID',
        'UserID'
    ];

    public function foto()
    {
        return $this->belongsTo(Foto::class, 'FotoID');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'UserID');
    }
}
