<?php

namespace App\Repositories\Entities;

use App\Helpers\HasEncryptedAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Zizaco\Entrust\Traits\EntrustUserTrait;
class User extends Authenticatable implements Transformable
{
    use TransformableTrait, Notifiable, HasEncryptedAttributes;
    use SoftDeletes;


    protected $fillable = ['role','company_id','name','username', 'email', 'password','mobile_no', 'activated'];

    protected $hidden = [
        'remember_token',
    ];

    public function roles()
    {
        return $this->belongsToMany('App\Repositories\Entities\Role');
    }
	
	
	

//    for encrypt db column
//    protected $encrypted = ['email'];
}
