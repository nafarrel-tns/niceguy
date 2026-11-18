<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SectorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        $id = $this->route('sector')?->id;
        return [
            'sector_name' => ['required', 'string', 'max:120', Rule::unique('facility_sectors', 'sector_name')->ignore($id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'total_allocated_budget' => ['required', 'numeric', 'min:0', 'max:999999999999'],
        ];
    }
}
