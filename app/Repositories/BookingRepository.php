<?php

namespace App\Repositories\Eloquent;

use App\Models\Booking;
use App\Repositories\Contracts\BookingRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class BookingRepository extends BaseRepository implements BookingRepositoryInterface
{
    public function __construct(Booking $model)
    {
        parent::__construct($model);
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->with(['customer.user', 'field', 'payments']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['payment_status'])) {
            $query->where('payment_status', $filters['payment_status']);
        }

        if (!empty($filters['field_id'])) {
            $query->where('field_id', $filters['field_id']);
        }

        if (!empty($filters['date'])) {
            $query->where('booking_date', $filters['date']);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('booking_code', 'like', "%{$filters['search']}%")
                  ->orWhereHas('customer.user', function ($cu) use ($filters) {
                      $cu->where('name', 'like', "%{$filters['search']}%");
                  });
            });
        }

        return $query->latest()->paginate($perPage);
    }

    public function findByCode(string $code): ?Booking
    {
        return $this->model->with(['customer.user', 'field', 'payments'])->where('booking_code', $code)->first();
    }

    public function getByCustomer(int $customerId, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->with(['field', 'payments'])
            ->where('customer_id', $customerId);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->latest()->paginate(10);
    }

    public function getByField(int $fieldId, string $date): Collection
    {
        return $this->model->with(['customer.user'])
            ->where('field_id', $fieldId)
            ->where('booking_date', $date)
            ->whereNotIn('status', ['cancelled'])
            ->orderBy('start_time')
            ->get();
    }

    public function getTodayBookings(): Collection
    {
        return $this->model->with(['customer.user', 'field'])
            ->where('booking_date', today()->toDateString())
            ->whereNotIn('status', ['cancelled'])
            ->orderBy('start_time')
            ->get();
    }

    public function generateBookingCode(): string
    {
        $prefix = 'BK' . date('Ymd');
        $last = $this->model->where('booking_code', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('booking_code');

        $sequence = $last ? (int) substr($last, -4) + 1 : 1;

        return $prefix . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }
}
