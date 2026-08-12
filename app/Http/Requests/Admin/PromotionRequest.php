<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PromotionRequest extends FormRequest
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
        $promotion = $this->route('promotion');

        return [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('promotions', 'code')->ignore($promotion),
            ],
            'discount_type' => ['required', Rule::in(['percent', 'fixed'])],
            'value' => [
                'required',
                'numeric',
                'min:0',
                $this->input('discount_type') === 'percent' ? 'max:100' : 'max:999999.99',
            ],
            'valid_from' => ['nullable', 'date'],
            'valid_to' => ['nullable', 'date', 'after_or_equal:valid_from'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Please enter a promo code.',
            'code.unique' => 'This promo code already exists.',
            'discount_type.required' => 'Please select a discount type.',
            'value.required' => 'Please enter a discount value.',
            'value.max' => 'A percentage discount cannot exceed 100.',
            'valid_to.after_or_equal' => 'The end date must be after or equal to the start date.',
        ];
    }
}
