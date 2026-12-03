<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalContractManagerDiary extends Model
{
    protected $table = 'b0674_diary';

    protected $fillable = ['owner_name', 'entry_body', 'severity', 'witness_name', 'minutes_spent', 'happened_on'];

    protected $casts = ['happened_on' => 'date'];
}
