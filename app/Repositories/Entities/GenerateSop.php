<?php

namespace App\Repositories\Entities;

use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * Class GenerateSop.
 *
 * @package namespace App\Repositories\Entities;
 */
class Generatesop extends Model implements Transformable
{
    use TransformableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['sop_id','content','revision_no','generated_date','applicable_date','annuxtures','training_done'];

}
