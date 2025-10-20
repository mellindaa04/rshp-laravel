<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    protected $table = 'pet';
    protected $primaryKey = 'id_pet';
    public $timestamps = false;

    protected $fillable = ['nama_pet', 'id_pemilik', 'id_ras', 'tgl_lahir'];

    public function pemilik()
    {
        return $this->belongsTo(Pemilik::class, 'id_pemilik');
    }

    public function ras()
    {
        return $this->belongsTo(RasHewan::class, 'id_ras');
    }
}