<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    //Autorise l'assignation de masse pour les champs spécifiés
    protected $fillable = [
        'wallet_id',
        'type',
        'amount',
        'post_balance',
        'description',
        'reference',
    ];
}
