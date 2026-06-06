<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface BookingRepositoryInterface extends RepositoryInterface
{
    public function findByCode(string $code): ?\App\Models\Booking;

    public function getByCustomer(int $customerId, array $filters = []): \Illuminate\Contracts\Pagination\LengthAwarePaginator;

    public function getByField(int $fieldId, string $date): Collection;

    public function getTodayBookings(): Collection;

    public function generateBookingCode(): string;
}
