<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    //Autorise l'assignation de masse pour les champs spécifiés
    protected $fillable = [
        'user_id',
        'balance',
        'escrow_balance',
    ];
}
