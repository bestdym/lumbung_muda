<?php

namespace App\Http\Requests;

use App\Enums\Peran;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class DaftarRequest extends FormRequest
{
    public function peran(): Peran
    {
        return Peran::from($this->route('peran'));
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('no_hp'))) {
            $this->merge(['no_hp' => User::rapikanNoHp($this->input('no_hp'))]);
        }
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'regex:/^628\d{7,11}$/', 'unique:users,no_hp'],
            'password' => ['required', 'string', 'confirmed', 'max:72', Password::min(8)],
            ...AturanProfil::untuk($this->peran()),
        ];
    }
}
