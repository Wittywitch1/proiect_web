<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/*
 * Admin model for the "admins" table (old: the admins table queried by login_admin.php / register_admin.php).
 * It extends Authenticatable (like User) instead of Model, so Laravel can log admins in through the
 * separate "admin" guard defined in config/auth.php: Auth::guard('admin')->attempt(...) / ->user().
 * - $fillable: the columns Admin::create() is allowed to fill from the register form.
 * - $hidden: the password hash is never included when the model is turned into an array/JSON.
 * - 'password' => 'hashed': the password is hashed automatically on save (old: password_hash()),
 *   and Auth::attempt() checks it with the same algorithm (old: password_verify()).
 * - $timestamps = false: the admins table has no created_at / updated_at columns.
 */
class Admin extends Authenticatable
{
    protected $table = 'admins';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
