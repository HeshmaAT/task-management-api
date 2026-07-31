<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use App\Rules\ValidPhoneNumber;
use Illuminate\Validation\Rule;
class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255',Rule::unique('users', 'email')->whereNull('deleted_at')],
            'phone' => ['required', 'string', 'max:32', new ValidPhoneNumber(), Rule::exists('users', 'phone')->where(fn ($query) => $query->whereNull('deleted_at')->where('type', 'user'))],

            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }
}
