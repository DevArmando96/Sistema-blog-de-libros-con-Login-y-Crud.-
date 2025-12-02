<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Mail\Mailables\Content;

class Post extends Model
{
    use HasFactory;

    //Nota:siempre se recominda proteger la herencia y hacerla privada 
    //columnas de la tabla post. 
    //define qué campos pueden ser asignados en masa (mass assignable). 
    //Esto se hace mediante la propiedad protegida 
    protected $fillable = ['title', 'slug', 'content', 
                            'category_id', 'description', 'posted',
                            'image'];


    //Define una relación Eloquent entre dos modelos.
  public function category(){

    return $this->belongsTo(Category::class);

    
  }
}
