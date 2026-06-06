<?php

namespace App\Repositories\Eloquent;

use App\Models\Field;
use App\Models\Schedule;
use App\Repositories\Contracts\ScheduleRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class ScheduleRepository extends BaseRepository implements ScheduleRepositoryInterface
{
    public function __construct(Schedule $model)
    {
        parent::__construct($model);
    }

    public function getByFieldAndDate(int $fieldId, string $date): Collection
    {
        return $this->model
            ->byField($fieldId)
            ->byDate($date)
            ->orderBy('start_time')
            ->get();
    }

    public function getAvailableSlots(int $fieldId, string $date): Collection
    {
        return $this->model
            ->byField($fieldId)
            ->byDate($date)
            ->available()
            ->orderBy('start_time')
            ->get();
    }

    public function isSlotAvailable(int $fieldId, string $date, string $startTime, string $endTime): bool
    {
        // Check for overlapping bookings
        $hasConflict = $this->model
            ->where('field_id', $fieldId)
            ->where('date', $date)
            ->where('status', 'booked')
            ->where(function ($query) use ($startTime, $endTime) {
                $query->whereBetween('start_time', [$startTime, $endTime])
                      ->orWhereBetween('end_time', [$startTime, $endTime])
                      ->orWhere(function ($q) use ($startTime, $endTime) {
                          $q->where('start_time', '<=', $startTime)
                            ->where('end_time', '>=', $endTime);
                      });
            })
            ->exists();

        return !$hasConflict;
    }

    /**
     * Auto-generate hourly schedules for a field on a given date
     */
    public function generateSchedules(int $fieldId, string $date): Collection
    {
        $field = Field::findOrFail($fieldId);
        $carbon = Carbon::parse($date);

        $openTime  = Carbon::parse($field->open_time);
        $closeTime = Carbon::parse($field->close_time);
        $price     = $field->getPriceForDate($carbon);

        $schedules = [];
        $current   = $openTime->copy();

        while ($current->copy()->addHour()->lte($closeTime)) {
            $startTime = $current->format('H:i:s');
            $endTime   = $current->copy()->addHour()->format('H:i:s');

            $schedule = $this->model->firstOrCreate(
                [
                    'field_id'   => $fieldId,
                    'date'       => $date,
                    'start_time' => $startTime,
                ],
                [
                    'end_time' => $endTime,
                    'price'    => $price,
                    'status'   => 'available',
                ]
            );

            $schedules[] = $schedule;
            $current->addHour();
        }

        return new Collection($schedules);
    }
}
