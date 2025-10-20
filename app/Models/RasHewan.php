<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RasHewan extends Model
{
    protected $table = 'ras_hewan';
    protected $primaryKey = 'id_ras';
    public $timestamps = false;

    protected $fillable = ['nama_ras', 'id_jenis'];

    public function jenis()
    {
        return $this->belongsTo(JenisHewan::class, 'id_jenis');
    }

    public function pets()
    {
        return $this->hasMany(Pet::class, 'id_ras');
    }
}