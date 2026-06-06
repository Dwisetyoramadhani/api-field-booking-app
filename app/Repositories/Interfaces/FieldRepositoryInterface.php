<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface FieldRepositoryInterface extends RepositoryInterface
{
    public function findByCode(string $code): ?\App\Models\Field;

    public function getActiveFields(): Collection;

    public function getAvailableFields(string $date, string $startTime, string $endTime): Collection;
}
