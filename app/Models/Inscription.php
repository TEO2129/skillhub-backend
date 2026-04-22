<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    protected $table    = 'inscription';
    public $timestamps  = false;

    protected $fillable = [
        'id_utilisateur',
        'id_formation',
        'statut',
        'datetime',
    ];

    public function formation()
    {
        return $this->belongsTo(Formation::class, 'id_formation');
    }

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur');
    }
}