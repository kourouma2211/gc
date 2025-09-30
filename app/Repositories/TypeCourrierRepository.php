<?php

namespace App\Repositories;

use App\Models\TypeCourrier;
use App\Repositories\BaseRepository;

/**
 * Class TypeCourrierRepository
 * @package App\Repositories
 * @version September 27, 2025, 12:15 am UTC
*/

class TypeCourrierRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'libelle'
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
        return TypeCourrier::class;
    }
}
