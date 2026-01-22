<?php

namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;

class SaveTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        if ($this->user_assigned === '') {
            $this->merge(['user_assigned' => null]);
        }
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'task_status' => 'nullable|in:pending,in_progress,done',
            'user_assigned' => 'nullable|exists:users,id',
        ];
    }
}
