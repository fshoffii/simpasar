<?php

namespace Modules\AccountDeletion\Models;

use Illuminate\Database\Eloquent\Model;

class UserDeletionRequest extends Model
{
    protected $table = 'user_deletion_requests';

    protected $fillable = [
        'id_pengguna',
        'diminta_oleh',
        'alasan',
        'status',
        'disetujui_oleh',
        'disetujui_pada',
    ];

    protected function casts(): array
    {
        return [
            'disetujui_pada' => 'datetime',
        ];
    }
}
