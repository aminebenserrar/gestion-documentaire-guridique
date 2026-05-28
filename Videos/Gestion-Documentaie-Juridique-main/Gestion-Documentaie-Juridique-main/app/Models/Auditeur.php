<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Auditeur extends Model
{
    protected $table = 'auditeurs';

    protected $primaryKey = 'utilisateur_id';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['utilisateur_id'];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateur_id');
    }
}
