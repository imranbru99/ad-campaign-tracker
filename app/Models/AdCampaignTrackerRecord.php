<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdCampaignTrackerRecord extends Model
{
    protected $table = 'b0656_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'billable', 'money_amount', 'balance_due'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'billable' => 'boolean', 'money_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
