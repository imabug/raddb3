<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[Table('testdate_user', key: 'id', incrementing: true)]
class TestDateUser extends Pivot
{
    /**
     * Relationships
     */
    public function testDate(): BelongsTo
    {
        return $this->belongsTo(TestDate::class, ownerKey: 'testdate_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
