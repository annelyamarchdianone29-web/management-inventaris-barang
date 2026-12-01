<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAssetTypeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type_code' => ['required', 'unique:m_asset_types'],
            'name' => ['required'],
            'brand' => ['required'],
            'quantity' => ['required'],
            'price' => ['required'],
            'transaction_date' => ['required'],
        ];
    }
}
