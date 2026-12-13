<?php
namespace App\Models;

use App\Core\Model;

class Testimonial extends Model
{
    protected static string $table = 'testimonials';
    protected static array $fillable = ['name', 'vehicle', 'message', 'rating', 'active'];
    protected static string $orderBy = 'id DESC';
}
