<?php

namespace App\Http\Requests\Api\Auth;

use App\Traits\RequestFailedValidationJsonResponse;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * A class defines the user registration request validation
 */
class RegisterRequest extends FormRequest
{
    use RequestFailedValidationJsonResponse;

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
     * @return array
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email:rfc,dns', 'unique:users,email'],
            'name' => ['required', 'min:3'],
            'password' => ['required', 'confirmed'],
            'password_confirmation' => ['required'],
            'country_id' => ['required', 'exists:countries,id'],
            'role' => [
                'required',
                'string',
                Rule::in($this->getAllowedRoles()),
            ],
            'mobile' => ['required', 'string', 'digits_between:8,14', 'unique:users,mobile'],
        ];
    }

    /**
     * Fetch allowed roles dynamically from the roles table.
     *
     * @return array
     */
    private function getAllowedRoles(): array
    {
        $data = DB::table('roles')
            ->where('allowed_user', true)
            ->pluck('name')
            ->toArray();

        return $data;
    }
}
