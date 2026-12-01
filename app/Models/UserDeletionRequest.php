<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserDeletionRequest extends BaseModel
{
    protected $table = 'user_deletion_requests';

    protected function casts(): array
    {
        return ['diputuskan_pada' => 'datetime'];
    }

    public function target(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diminta_oleh');
    }

    public function decider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diputuskan_oleh');
    }
}
