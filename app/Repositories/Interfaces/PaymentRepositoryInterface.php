<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface PaymentRepositoryInterface extends RepositoryInterface
{
    public function findByCode(string $code): ?\App\Models\Payment;

    public function getByBooking(int $bookingId): Collection;

    public function generatePaymentCode(): string;

    public function getTotalRevenue(string $startDate, string $endDate): float;
}
