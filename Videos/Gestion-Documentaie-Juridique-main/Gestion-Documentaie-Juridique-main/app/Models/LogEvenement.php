<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogEvenement extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'action',
        'dateHeure',
        'details',
        'adresseIP',
        'utilisateur_id',
        'document_id',
    ];

    protected function casts(): array
    {
        return [
            'dateHeure' => 'datetime',
        ];
    }

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateur_id');
    }

    public function document()
    {
        return $this->belongsTo(Document::class, 'document_id');
    }
}
