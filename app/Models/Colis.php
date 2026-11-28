<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Colis extends Model
{
    use HasFactory;

    // On autorise Laravel à remplir ces champs spécifiques
    protected $fillable = [
        'numero_suivi',
        'nom_expediteur',
        'adresse_destination',
        'statut',
        'user_id',
    ];
}