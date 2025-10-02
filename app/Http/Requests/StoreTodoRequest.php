<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTodoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // boleh dipakai semua user
    }

    public function rules(): array
    {
        return [
            'title'       => 'required|string|max:255',
            'assignee'    => 'nullable|string|max:255',
            'due_date'    => 'required|date|after_or_equal:today',
            'time_tracked'=> 'nullable|numeric|min:0',
            'status'      => 'nullable|in:pending,open,in_progress,completed',
            'priority'    => 'required|in:low,medium,high',
        ];
    }
}
