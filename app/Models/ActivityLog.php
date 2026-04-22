<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model as MongoModel;

/**
 * Modèle ActivityLog.
 * Enregistre les événements importants dans MongoDB.
 * Collection : activity_logs
 */
class ActivityLog extends MongoModel
{
    // Connexion MongoDB (définie dans config/database.php)
    protected $connection = 'mongodb';

    // Collection MongoDB
    protected $collection = 'activity_logs';

    protected $fillable = [
        'event',
        'user_id',
        'formation_id',
        'old_values',
        'new_values',
        'ip',
        'timestamp',
    ];
}