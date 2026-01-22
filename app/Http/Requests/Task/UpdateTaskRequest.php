<?php

namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'title'       => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'status'      => 'sometimes|required|boolean',
            'task_status' => 'sometimes|required|in:pending,in_progress,done',
        ];

        // Solo validar user_assigned si es admin
        if ($this->user()->role === 'admin') {
            $rules['user_assigned'] = 'sometimes|required|integer|exists:users,id';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'title.required'         => 'Si envías el título, no puede estar vacío.',
            'description.required'   => 'Si envías la descripción, no puede estar vacía.',
            'status.boolean'         => 'El campo status debe ser verdadero o falso.',
            'task_status.in'         => 'El estado debe ser pending, in_progress o done.',
            'user_assigned.exists'   => 'El usuario asignado no existe.',
            'user_assigned.required' => 'Debe especificar el usuario asignado.',
        ];
    }
}
