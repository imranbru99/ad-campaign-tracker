<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdCampaignTrackerSupply extends Model
{
    protected $table = 'b0656_supply';

    protected $fillable = ['item_name', 'sku_code', 'contact_name', 'min_order', 'contract_until', 'tax_number'];

    protected $casts = ['contract_until' => 'date'];
}
