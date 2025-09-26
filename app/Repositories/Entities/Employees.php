<?php

namespace App\Repositories\Entities;

use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class Employees.
 *
 * @package namespace App\Repositories\Entities;
 */
class Employees extends Model implements Transformable
{
    use TransformableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['company_id','role_id','department_id','e_id','role','name','icon_image','email','basic_salary','joining_date','position','releving_date','releving_reason','activated','present_type','causal_leave','leave_panulty','shift_id'];


}
