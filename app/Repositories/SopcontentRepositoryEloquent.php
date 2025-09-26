<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\Contracts\sopcontentRepository;
use App\Repositories\Entities\Sopcontent;
use App\Validators\SopcontentValidator;

/**
 * Class SopcontentRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class SopcontentRepositoryEloquent extends BaseRepository implements SopcontentRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return Sopcontent::class;
    }

    /**
    * Specify Validator class name
    *
    * @return mixed
    */
    public function validator()
    {

        return SopcontentValidator::class;
    }


    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
