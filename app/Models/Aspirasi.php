<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    use HasFactory;

    protected $table = 'aspirasi';

    protected $fillable =[
        'user_id',
        'kategori_id',
        'title',
        'description',
        'status',
        'photo',
    ];

    public function kategori(){
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function responses(){
        return $this->hasMany(Responses::class, 'id_aspirasi');
    }
}
