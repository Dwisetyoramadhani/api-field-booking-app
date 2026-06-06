<?php

namespace App\Repositories\Eloquent;

use App\Models\Field;
use App\Repositories\Contracts\FieldRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class FieldRepository extends BaseRepository implements FieldRepositoryInterface
{
    public function __construct(Field $model)
    {
        parent::__construct($model);
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->query();

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (!empty($filters['grass_type'])) {
            $query->where('grass_type', $filters['grass_type']);
        }

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['search']}%")
                  ->orWhere('code', 'like', "%{$filters['search']}%");
            });
        }

        return $query->latest()->paginate($perPage);
    }

    public function findByCode(string $code): ?Field
    {
        return $this->model->where('code', $code)->first();
    }

    public function getActiveFields(): Collection
    {
        return $this->model->active()->get();
    }

    public function getAvailableFields(string $date, string $startTime, string $endTime): Collection
    {
        return $this->model->active()
            ->whereDoesntHave('bookings', function ($query) use ($date, $startTime, $endTime) {
                $query->where('booking_date', $date)
                    ->whereNotIn('status', ['cancelled'])
                    ->where(function ($q) use ($startTime, $endTime) {
                        $q->whereBetween('start_time', [$startTime, $endTime])
                          ->orWhereBetween('end_time', [$startTime, $endTime])
                          ->orWhere(function ($inner) use ($startTime, $endTime) {
                              $inner->where('start_time', '<=', $startTime)
                                    ->where('end_time', '>=', $endTime);
                          });
                    });
            })
            ->get();
    }
}
