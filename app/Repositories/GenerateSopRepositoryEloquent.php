<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\Contracts\GenerateSopRepository;
use App\Repositories\Entities\GenerateSop;
use App\Validators\GenerateSopValidator;

/**
 * Class GenerateSopRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class GenerateSopRepositoryEloquent extends BaseRepository implements GenerateSopRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return GenerateSop::class;
    }

    /**
    * Specify Validator class name
    *
    * @return mixed
    */
    public function validator()
    {

        return GenerateSopValidator::class;
    }


    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
