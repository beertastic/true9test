<?php

namespace App\Http\Requests;

use App\Exceptions\PayrollException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;

class PayrollDateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // TODO: Add auth, but for true9 test, no auth required
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'year' => 'required|numeric|between:2020,2030',
            'month' => 'required|numeric|between:1,12',
//            'user_id' => 'sometimes|numeric', // removed for now, but if there's time, implement
        ];
    }

}
