<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modèle Formation.
 * Table : formation
 */
class Formation extends Model
{
    // Pointe vers la table existante
    protected $table = 'formation';

    // Pas de timestamps automatiques (date_maj géré manuellement)
    public $timestamps = false;

    protected $fillable = [
        'nom',
        'description',
        'prix',
        'duree',
        'niveau',
        'date_debut',
        'est_archive',
        'id_categorie',
        'id_formateur',
        'date_maj',
        'nombre_de_vues',
    ];

    // ─── Relations ────────────────────────────────────────────────────────────

    /**
     * Formateur qui a créé cette formation.
     */
    public function formateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_formateur');
    }

    /**
     * Catégorie de la formation.
     */
    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'id_categorie');
    }

    /**
     * Inscriptions à cette formation.
     */
    public function inscriptions()
    {
        return $this->hasMany(Inscription::class, 'id_formation');
    }
}