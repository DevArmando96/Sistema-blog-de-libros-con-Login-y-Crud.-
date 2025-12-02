<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    public $timestamps = false;

//protege la herencia con los campos de la tabla... 
    protected $fillable = ['title', 'slug'];


public function posts() {
    return $this->hasMany(Post::class);
}
}
