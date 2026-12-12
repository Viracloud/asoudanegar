<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    public const EMAIL_ONLY_NAME = '';

    protected $fillable = ['name', 'company', 'email', 'phone', 'subject', 'message', 'locale'];

    #[Scope]
    protected function fromEmailForm(Builder $query): void
    {
        // The full contact form requires a name, while this form has always stored an empty name.
        $query->where('name', self::EMAIL_ONLY_NAME);
    }

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }
}
