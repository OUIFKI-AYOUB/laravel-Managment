<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Profile extends Model
{
      /* protected $fillable = [
        'bio',
        'user_id',
        'name',
        'phone',
        'address',
        'Date_of_birth'];*/
 // guarded 3aks fillable ila khalitiha khawya aya haga fjdwal ymkan lik t3amarha //fi 7alat drti chi column farray  ghtwali mamno3a 
         protected $guarded = ['id'];

           public function user(){
            return $this->belongsTo(User::class);
        }

        

}
