<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UnitLoaderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'id_exc' => 'required|unique:unit_loaders',
            'brand' => 'required',
            'model' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute wajib diisi !',
            'unique' => ':attribute sudah digunakan !',
        ];
    }
}
