<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;

class UserRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'is_active' => ['boolean'],
            'password' => [$user ? 'nullable' : 'required', 'string', 'confirmed', Password::defaults()],
        ];
    }

    /** @return array<int, callable> */
    public function after(): array
    {
        return [function (Validator $validator) {
            $user = $this->route('user');

            if (! $user) {
                return;
            }

            $losesAccess = $this->input('role') !== User::ROLE_ADMIN || ! $this->boolean('is_active');

            if ($losesAccess && $user->is($this->user())) {
                $validator->errors()->add('role', 'You cannot remove your own admin access. Ask another admin.');
            } elseif ($losesAccess && $user->isLastActiveAdmin()) {
                $validator->errors()->add('role', 'This is the only active admin. Make someone else an admin first.');
            }
        }];
    }
}
