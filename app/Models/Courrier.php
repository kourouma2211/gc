<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Courrier extends Model
{
    use SoftDeletes;

    protected $table = 'courriers';

    protected $fillable = [
        'objet',
        'reference',
        'description',
        'date_reception',
        'date_envoi',
        'expediteur',
        'destinataire',
        'type_id',
        'fichier_joint',
        'sens',
        'statut',
        'utilisateur_id',
    ];

    protected $dates = ['deleted_at'];

    /**
     * Boot method for model
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-génération de la référence si vide
        static::creating(function ($courrier) {
            if (empty($courrier->reference)) {
                $courrier->reference = 'REF-' . strtoupper(uniqid());
            }
        });
    }

    /**
     * Relation avec TypeCourrier
     */
    public function TypeCourrier()
    {
        return $this->belongsTo(TypeCourrier::class, 'type_id');
    }

    /**
     * Relation avec User
     */
    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }

    /**
     * Accesseur : chemin complet vers le fichier joint
     */
    public function getFichierJointUrlAttribute()
    {
        return $this->fichier_joint
            ? asset('uploads/courriers/' . $this->fichier_joint)
            : null;
    }
}
