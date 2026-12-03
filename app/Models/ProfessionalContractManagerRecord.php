<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalContractManagerRecord extends Model
{
    protected $table = 'b0674_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'reference_code', 'window_start', 'window_end'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'window_start' => 'datetime', 'window_end' => 'datetime'];
}
