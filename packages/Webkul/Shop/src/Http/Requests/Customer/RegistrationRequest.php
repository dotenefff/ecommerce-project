<?php

namespace Webkul\Shop\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;
use Webkul\Customer\Facades\Captcha;

class RegistrationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'first_name' => 'string|required',
            'last_name' => 'string|required',
            'email' => 'required_without:phone|nullable|email|unique:customers,email,NULL,id,channel_id,'.core()->getCurrentChannel()->id,
            'phone' => 'required_without:email|nullable|string|max:20|unique:customers,phone,NULL,id,channel_id,'.core()->getCurrentChannel()->id,
            'password' => 'confirmed|min:6|required',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'required|in:Other,Male,Female',
            'is_subscribed' => 'nullable|boolean',
        ];

        return Captcha::getValidations($rules);
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return Captcha::getValidationMessages();
    }
}
