<?php

namespace App\Repositories\Eloquent;

use App\Models\Payment;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class PaymentRepository extends BaseRepository implements PaymentRepositoryInterface
{
    public function __construct(Payment $model)
    {
        parent::__construct($model);
    }

    public function findByCode(string $code): ?Payment
    {
        return $this->model->with(['booking', 'processedBy'])->where('payment_code', $code)->first();
    }

    public function getByBooking(int $bookingId): Collection
    {
        return $this->model->with('processedBy')
            ->where('booking_id', $bookingId)
            ->latest()
            ->get();
    }

    public function generatePaymentCode(): string
    {
        $prefix = 'PAY' . date('Ymd');
        $last = $this->model->where('payment_code', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('payment_code');

        $sequence = $last ? (int) substr($last, -4) + 1 : 1;

        return $prefix . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    public function getTotalRevenue(string $startDate, string $endDate): float
    {
        return (float) $this->model
            ->where('status', 'success')
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->sum('amount');
    }
}
