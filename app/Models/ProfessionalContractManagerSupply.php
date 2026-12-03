<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalContractManagerSupply extends Model
{
    protected $table = 'b0674_supply';

    protected $fillable = ['item_name', 'pack_qty', 'lead_days', 'contact_name', 'contract_until', 'currency_code'];

    protected $casts = ['contract_until' => 'date'];
}
