<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isStaff();
    }

    public function rules(): array
    {
        $fileRule = $this->isMethod('post') ? 'required' : 'nullable';

        return [
            'title' => ['required', 'string', 'min:5', 'max:200'],
            'facility_sector_id' => ['required', 'exists:facility_sectors,id'],
            'vendor_name' => ['required', 'string', 'min:2', 'max:150'],
            'amount' => ['required', 'numeric', 'min:1', 'max:999999999999'],
            'receipt' => [$fileRule, 'file', 'mimes:pdf,jpg,jpeg,png', 'mimetypes:application/pdf,image/jpeg,image/png', 'max:5120'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul', 'facility_sector_id' => 'sektor fasilitas',
            'vendor_name' => 'vendor', 'amount' => 'nominal', 'receipt' => 'dokumen pendukung',
        ];
    }
}
