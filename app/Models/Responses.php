<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Responses extends Model
{
    protected $table = 'responses';

    protected $fillable =[
        'id_aspirasi',
        'user_id',
        'message',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function aspirasi(){
        return $this->belongsTo(aspurasi::class);
    }
}

