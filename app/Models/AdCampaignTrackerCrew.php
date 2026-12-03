<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdCampaignTrackerCrew extends Model
{
    protected $table = 'b0656_crew';

    protected $fillable = ['role_title', 'shift_name', 'hours_week', 'active_crew', 'skill_name', 'language_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
