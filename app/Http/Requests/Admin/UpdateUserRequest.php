<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id;

        return [
            'nama'          => 'required|string|max:50',
            'username'      => "required|string|max:50|unique:users,username,{$userId}",
            'email'         => "required|email|max:50|unique:users,email,{$userId}",
            'password'      => 'nullable|string|min:6',
            'no_hp'         => 'nullable|string|max:50',
            'alamat'        => 'nullable|string|max:50',
            'jenis_kelamin' => 'required|string|max:50',
            'id_role'       => 'required|exists:role,id',
        ];
    }
}
