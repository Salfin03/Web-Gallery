<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LikeFoto extends Model
{
    protected $table = 'likefoto';

    public $timestamps = false;

    protected $fillable = [
        'FotoID',
        'UserID',
        'TanggalLike'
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
