<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalContractManagerCrew extends Model
{
    protected $table = 'b0674_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'phone_no', 'active_crew', 'emergency_name', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
