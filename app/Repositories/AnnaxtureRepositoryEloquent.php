<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\Contracts\AnnaxtureRepository;
use App\Repositories\Entities\Annaxture;
use App\Validators\AnnaxtureValidator;

/**
 * Class AnnaxtureRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class AnnaxtureRepositoryEloquent extends BaseRepository implements AnnaxtureRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return Annaxture::class;
    }

    /**
    * Specify Validator class name
    *
    * @return mixed
    */
    public function validator()
    {

        return AnnaxtureValidator::class;
    }


    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
