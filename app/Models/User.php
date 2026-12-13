<?php
namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected static string $table = 'users';
    protected static array $fillable = ['name', 'email', 'password_hash', 'role', 'active', 'photo_path'];
    protected static array $searchable = ['name', 'email'];

    public static function findByEmail(string $email): ?array
    {
        return \App\Core\Database::first('SELECT * FROM users WHERE email = ?', [strtolower(trim($email))]);
    }
}
