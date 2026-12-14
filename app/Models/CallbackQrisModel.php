<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CallbackQrisModel extends Model
{
    protected $table = 'callback_qris';

    protected $fillable = [
        'reference_no',
        'partner_reference_no',
        'transaction_status',
        'amount',
        'currency',
        'channel',
        'contract_id',
        'brand_name',
        'rrn',
        'buyer_ref',
        'terminal_id',
        'raw_payload',
    ];

    protected function casts(): array
    {
        return [
            'amount'      => 'decimal:2',
            'raw_payload' => 'array',
        ];
    }
}