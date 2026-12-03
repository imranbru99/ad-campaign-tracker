<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdCampaignTrackerParty extends Model
{
    protected $table = 'b0656_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'due_on', 'money_amount', 'window_end'];

    protected $casts = ['due_on' => 'date', 'money_amount' => 'decimal:2', 'window_end' => 'datetime'];
}
