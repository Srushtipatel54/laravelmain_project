<?php

namespace App\Repositories\Entities;

use Zizaco\Entrust\EntrustPermission;

class Permission extends EntrustPermission
{
    protected $fillable = ['name','display_name','description'];

    public function roles()
    {
        return $this->belongsToMany('App\Repositories\Entities\Role');
    }

}
