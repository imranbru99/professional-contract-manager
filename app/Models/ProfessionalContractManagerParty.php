<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalContractManagerParty extends Model
{
    protected $table = 'b0674_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'location_name', 'window_end', 'condition_note'];

    protected $casts = ['window_end' => 'datetime'];
}
