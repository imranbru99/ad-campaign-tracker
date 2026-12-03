<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdCampaignTrackerCash extends Model
{
    protected $table = 'b0656_cash';

    protected $fillable = ['payer_name', 'issued_on', 'tax_amount', 'paid_amount', 'method_name', 'reference_code'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
