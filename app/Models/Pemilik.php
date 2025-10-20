<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemilik extends Model
{
    protected $table = 'pemilik';
    protected $primaryKey = 'id_pemilik';
    public $timestamps = false;

    protected $fillable = ['nama_pemilik', 'no_wa', 'alamat', 'id_user'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function pets()
    {
        return $this->hasMany(Pet::class, 'id_pemilik');
    }
}