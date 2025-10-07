<?php

namespace App\SharedKernel\Repositories\Contracts;

/**
 * @method findOrFail($id)
 * @method where($key, $value = null)
 */
interface RepositoryInterface
{
    public function firstWhere(array $where, array $attributes = ['*']): mixed;
}
