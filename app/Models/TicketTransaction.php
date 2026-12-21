<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'code', 'cashier_id', 'ticket_type_id', 'buyer_name', 'quantity',
    'unit_price', 'total_price', 'visit_date', 'payment_method',
])]
class TicketTransaction extends Model
{
    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'quantity' => 'integer',
            'unit_price' => 'integer',
            'total_price' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (TicketTransaction $transaction) {
            if (blank($transaction->code)) {
                do {
                    $transaction->code = 'TKT'.now()->format('ymd').strtoupper(Str::random(5));
                } while (static::where('code', $transaction->code)->exists());
            }
        });
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function ticketType(): BelongsTo
    {
        return $this->belongsTo(TicketType::class);
    }

    public function paymentLabel(): string
    {
        return $this->payment_method === 'qris' ? 'QRIS' : 'Tunai';
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }
}
