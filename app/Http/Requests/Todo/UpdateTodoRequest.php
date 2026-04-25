<?php

namespace App\Http\Requests\Todo;

use App\Models\Todo;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTodoRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Todo|null $todo */
        $todo = $this->route('todo');

        return $todo !== null
            && $this->user() !== null
            && $todo->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'title'        => ['sometimes', 'required', 'string', 'max:255'],
            'description'  => ['sometimes', 'nullable', 'string', 'max:5000'],
            'is_completed' => ['sometimes', 'boolean'],
        ];
    }
}
