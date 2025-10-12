<?php

namespace App\SharedKernel\Repositories\Contracts;

use Illuminate\Database\Eloquent\Model;

/**
 * @method lockForUpdate()
 * @method findOrFail($id)
 * @method where($key, $value = null)
 */
interface RepositoryInterface
{
    public function firstWhere(array $where, array $attributes = ['*']): ?Model;

    public function updateWhere(array $where, array $data): int;
}
