<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $timestamps = false;

    protected $fillable = ['username', 'password_hash', 'nama_lengkap', 'id_role', 'created_at'];

    public function role()
    {
        return $this->belongsTo(Role::class, 'id_role');
    }

    public function pemilik()
    {
        return $this->hasOne(Pemilik::class, 'id_user');
    }
}