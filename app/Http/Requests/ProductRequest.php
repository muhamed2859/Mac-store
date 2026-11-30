<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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
            "name" => "required|string|min:3",
            "slug" => "required|string|min:3|unique:products,slug",
            "price" => "required|numeric|min:1",
            "sale" => "required|numeric|between:0,99",
            "count" => "required|numeric|min:1",
            "category_id" => "required|exists:categories,id",
            "img" => "required|array",
            "img.*" => "required|image",
        ];
    }


}
