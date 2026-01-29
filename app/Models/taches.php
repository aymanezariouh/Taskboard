<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class taches extends Model
{
    //  taches
    protected $table='taches';
    protected $fillable = [
        'user_id','title','deadline','priority','status'
    ];  
}
