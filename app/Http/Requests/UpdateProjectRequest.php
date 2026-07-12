<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;


class UpdateProjectRequest extends FormRequest
{


    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {


        return [

            'name' => 'sometimes|string|max:255',

            'description' => 'nullable|string',

            'status' => 'nullable|in:planning,active,completed,cancelled',

            'priority' => 'nullable|in:low,medium,high,urgent',

            'start_date' => 'nullable|date',

            'end_date' => 'nullable|date|after_or_equal:start_date',

        ];


    }


}