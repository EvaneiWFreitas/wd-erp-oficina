<?php
namespace App\Models;

use App\Core\Model;

class Gallery extends Model
{
    protected static string $table = 'gallery';
    protected static array $fillable = ['title', 'file_path', 'active'];
    protected static string $orderBy = 'id DESC';
}
