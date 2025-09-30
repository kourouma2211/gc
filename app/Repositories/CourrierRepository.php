<?php

namespace App\Repositories;

use App\Models\Courrier;
use App\Repositories\BaseRepository;

/**
 * Class CourrierRepository
 * @package App\Repositories
 * @version September 27, 2025, 12:35 am UTC
*/

class CourrierRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'objet',
        'referencestring',
        'description',
        'date_reception',
        'date_envoi',
        'expediteur',
        'destinataire',
        'type_id',
        'fichier_joint',
        'sens',
        'statut',
        'utilisateur_id'
    ];

    /**
     * Return searchable fields
     *
     * @return array
     */
    public function getFieldsSearchable()
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model()
    {
        return Courrier::class;
    }
}
