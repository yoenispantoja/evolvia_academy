<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningSession extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    protected $dateFormat = 'Y-m-d H:i:s.v';

    protected $guarded = [];

    protected $casts = ['heartbeat_at' => 'immutable_datetime', 'closed_at' => 'immutable_datetime', 'last_position' => 'float'];
}
