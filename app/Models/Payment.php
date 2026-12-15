<?php

namespace App\Models;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use App\Enums\PaymentMethod;

class Payment extends Model
{
    protected $fillable = ['enrollment_id', 'amount', 'payment_date', 'payment_method', 'reference', 'kkiapay_transaction_id', 'status', 'created_by'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_date' => 'date',
            'payment_method' => PaymentMethod::class,
            'status' => PaymentStatus::class,
        ];
    }

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
