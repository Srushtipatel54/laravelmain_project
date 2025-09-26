<?php

namespace App\Repositories\Entities;

use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;
use Zizaco\Entrust\EntrustRole;

class Role extends EntrustRole implements Transformable
{
    use TransformableTrait;

    protected $fillable = ['name','display_name','description'];

    public function permissions()
    {
        return $this->belongsToMany('App\Repositories\Entities\Permission');
    }
    public function users()
    {
        return $this->belongsToMany('App\Repositories\Entities\User');
    }

}
