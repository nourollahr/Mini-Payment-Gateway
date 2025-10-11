<?php

namespace App\SharedKernel\Repositories;

use App\SharedKernel\Repositories\Contracts\RepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Eloquent\BaseRepository as L5BaseRepository;

abstract class BaseRepository extends L5BaseRepository implements RepositoryInterface
{
    public function table(): string
    {
        return $this->getModel()->getTable();
    }

    public function firstWhere(array $where, array $attributes = ['*']): ?Model
    {
        return $this->model->where($where)->first($attributes);
    }

    public function updateWhere(array $where, array $data): int
    {
        return $this->model->where($where)->update($data);
    }
}
