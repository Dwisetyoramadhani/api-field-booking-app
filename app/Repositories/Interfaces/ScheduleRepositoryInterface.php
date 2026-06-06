<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface ScheduleRepositoryInterface extends RepositoryInterface
{
    public function getByFieldAndDate(int $fieldId, string $date): Collection;

    public function getAvailableSlots(int $fieldId, string $date): Collection;

    public function isSlotAvailable(int $fieldId, string $date, string $startTime, string $endTime): bool;

    public function generateSchedules(int $fieldId, string $date): Collection;
}
