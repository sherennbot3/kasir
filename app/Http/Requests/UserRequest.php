<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dijaga middleware role di route
    }

    public function rules(): array
    {
        $user = $this->route('user');

        $email = Rule::unique('users', 'email');
        if ($user) {
            $email->ignore($user);
        }

        return [
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', $email],
            'role'     => ['required', Rule::in(['admin', 'kasir'])],
            // Wajib saat membuat akun; saat mengubah, kosong berarti password tidak diganti
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }
}
