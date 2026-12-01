<?php

namespace App\Http\Requests\Unit;

use Illuminate\Foundation\Http\FormRequest;

class Update extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $unit = $this->route('unit');
        $unitId = $unit instanceof \App\Models\Unit ? $unit->id : $unit;

        return [
            'kode_unit' => 'required|string|max:50|unique:units,kode_unit,' . $unitId,
            'nama_unit' => 'required|string|max:255',
            'deskripsi_unit' => 'nullable|string',
            'status_unit' => 'required|in:aktif,non-aktif',
        ];
    }
}
