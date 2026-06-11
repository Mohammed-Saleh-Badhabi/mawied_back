<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Comunation extends Model
{
    use HasFactory;

    protected $table = 'comunations';


    protected $fillable = [
        'title',
        'url'

    ];

    protected function casts()
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }
}
