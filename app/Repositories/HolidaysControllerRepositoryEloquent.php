<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\Contracts\HolidaysControllerRepository;
use App\Repositories\Entities\HolidaysController;
use App\Validators\HolidaysControllerValidator;

/**
 * Class HolidaysControllerRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class HolidaysControllerRepositoryEloquent extends BaseRepository implements HolidaysControllerRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return HolidaysController::class;
    }

    /**
    * Specify Validator class name
    *
    * @return mixed
    */
    public function validator()
    {

        return HolidaysControllerValidator::class;
    }


    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
