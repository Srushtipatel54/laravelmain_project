<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\Contracts\HolidaysRepository;
use App\Repositories\Entities\Holidays;
use App\Validators\HolidaysValidator;

/**
 * Class HolidaysRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class HolidaysRepositoryEloquent extends BaseRepository implements HolidaysRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return Holidays::class;
    }

    /**
    * Specify Validator class name
    *
    * @return mixed
    */
    public function validator()
    {

        return HolidaysValidator::class;
    }


    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
