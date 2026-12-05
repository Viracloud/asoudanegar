<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = ['name', 'company', 'email', 'phone', 'subject', 'message', 'locale'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }
}
