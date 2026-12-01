<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacilityReportPhoto extends BaseModel
{
    protected $table = 'facility_report_photos';
    const UPDATED_AT = null;

    public function report(): BelongsTo
    {
        return $this->belongsTo(FacilityReport::class, 'id_laporan_fasilitas');
    }
}
