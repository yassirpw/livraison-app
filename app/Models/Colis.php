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
   // Dans app/Models/Colis.php
protected $table = 'livraisons';

// Tu peux définir des alias pour que ton code existant fonctionne :
public function getNumeroSuiviAttribute() { return $this->tracking_number; }
public function getAdresseDestinationAttribute() { return $this->delivery_address; }
public function getStatutAttribute() { return $this->status; }
}