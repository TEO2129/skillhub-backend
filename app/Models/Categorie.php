<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $table    = 'categorie';
    protected $fillable = ['nom', 'description'];
    public $timestamps  = false;
}