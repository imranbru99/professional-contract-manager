<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalContractManagerCash extends Model
{
    protected $table = 'b0674_cash';

    protected $fillable = ['payer_name', 'issued_on', 'reference_code', 'receipt_sent', 'currency_code', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'receipt_sent' => 'boolean'];
}
