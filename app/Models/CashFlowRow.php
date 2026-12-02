<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashFlowRow extends Model
{
    protected $table = 'cash_flow_rows';

    protected $fillable = ['kind', 'label', 'amount', 'on_date', 'source'];

    protected $casts = ['amount' => 'decimal:2', 'on_date' => 'date'];
}
