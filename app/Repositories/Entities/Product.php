<?php

namespace App\Repositories\Entities;

// use App\Helpers\HasEncryptedAttributes;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
// use Illuminate\Notifications\Notifiable;
// use Laravel\Passport\HasApiTokens;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;
use Illuminate\Foundation\Auth\Product as Authenticatable;
// use Zizaco\Entrust\Traits\EntrustUserTrait;
class Product extends Model implements Transformable

{
    use TransformableTrait;
    // use SoftDeletes;


    protected $fillable = ['productname','description'];

    

    // public function roles()
    // {
    //     return $this->belongsToMany('App\Repositories\Entities\Role');
    // }
	
	
	

//    for encrypt db column
//    protected $encrypted = ['email'];
}
