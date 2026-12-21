<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'date', 'type', 'source', 'source_id', 'reference', 'description',
    'payment_method', 'amount', 'created_by',
])]
class FinanceEntry extends Model
{
    public const TYPE_INCOME = 'pemasukan';

    public const TYPE_EXPENSE = 'pengeluaran';

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'amount' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function typeLabel(): string
    {
        return $this->type === self::TYPE_INCOME ? 'Pemasukan' : 'Pengeluaran';
    }

    public function sourceLabel(): string
    {
        return match ($this->source) {
            'tiket' => 'Tiket kolam',
            'reservasi' => 'Reservasi homestay',
            'pengeluaran' => 'Pengeluaran operasional',
            default => ucfirst($this->source),
        };
    }

    public function paymentLabel(): string
    {
        return match ($this->payment_method) {
            'qris' => 'QRIS',
            'transfer' => 'Transfer',
            'tunai' => 'Tunai',
            default => '—',
        };
    }
}
