<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable
{
    use HasRoles;

    protected $guard_name = 'admin'; // Wajib supaya Spatie tahu guard yang dipakai

    protected $guard = 'admin';
    protected $fillable = ['username', 'password'];
    protected $hidden = ['password'];

    /**
     * Helper method — tetap ada untuk kompatibilitas view blade.
     * Menggunakan Spatie hasRole() di baliknya.
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isKepsek(): bool
    {
        return $this->hasRole('kepsek');
    }
}
