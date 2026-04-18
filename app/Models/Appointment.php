<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'name',
        'email',
        'subject',
        'phone',
        'date',
        'time',
        'message',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }
}
