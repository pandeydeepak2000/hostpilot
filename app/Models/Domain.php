<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Domain extends Model
{
    protected $fillable = [
        'user_id',
        'domain_name',
        'registrar',
        'status',
        'expires_at',
        'auto_renew',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'date',
            'auto_renew' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
