<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AgmaRegistration extends Model
{
    protected $fillable = [
        'registration_type',
        'classification',
        'membership_id',
        'account_number',
        'district',
        'brgy',
        'street',
        'municipality',
        'date_of_birth',
        'status',
        'valid_id_path',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'membership_id', 'membership_id');
    }

    public function attendance(): HasOne
    {
        return $this->hasOne(AgmaAttendance::class, 'agma_registration_id');
    }
}
