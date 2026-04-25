<?php

namespace App\Services;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TodoService
{
    public function paginateForUser(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return $user->todos()
            ->latest()
            ->paginate($perPage);
    }

    /**
     * @param  array{title: string, description?: ?string, is_completed?: bool}  $data
     */
    public function createForUser(User $user, array $data): Todo
    {
        $data['completed_at'] = ($data['is_completed'] ?? false) ? now() : null;

        return $user->todos()->create($data);
    }

    /**
     * @param  array{title?: string, description?: ?string, is_completed?: bool}  $data
     */
    public function update(Todo $todo, array $data): Todo
    {
        if (array_key_exists('is_completed', $data)) {
            $data['completed_at'] = $data['is_completed'] ? now() : null;
        }

        $todo->update($data);

        return $todo->refresh();
    }

    public function delete(Todo $todo): void
    {
        $todo->delete();
    }
}
