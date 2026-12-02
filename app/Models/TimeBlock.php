<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeBlock extends Model
{
    protected $table = 'time_blocks';

    protected $fillable = ['for_date', 'start_hm', 'end_hm', 'job'];

    protected $casts = ['for_date' => 'date'];
}
