<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdCampaignTrackerDiary extends Model
{
    protected $table = 'b0656_diary';

    protected $fillable = ['owner_name', 'location_name', 'closed_flag', 'witness_name', 'next_step', 'happened_on'];

    protected $casts = ['closed_flag' => 'boolean', 'happened_on' => 'date'];
}
