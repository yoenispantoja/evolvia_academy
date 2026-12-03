<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LearningEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['sequence' => ['required', 'integer', 'min:1'], 'position' => ['required', 'numeric', 'min:0', 'max:864000'], 'state' => ['required', 'in:playing,paused,seeking,reading,idle'], 'scroll_percent' => ['sometimes', 'numeric', 'min:0', 'max:100'], 'confirm_read' => ['sometimes', 'boolean']];
    }
}
