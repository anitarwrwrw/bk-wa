<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Models\StudentMaster;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Illuminate\Validation\Rule;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    public function create(array $input)
    {
        Validator::make($input, [
            'name' => ['required','string','max:255'],
            'nis' => [
                'required',
                'string',
                'max:255',
                'exists:student_master,nis', // <--- pastikan NIS valid
                Rule::unique('users','nis'),
            ],
            'password' => $this->passwordRules(),
            'student_class' => ['nullable','string','max:50'],
        ], [
            'nis.exists' => 'NIS tidak ditemukan di data sekolah. Hubungi admin.',
            'nis.unique' => 'NIS ini sudah terdaftar.',
        ])->validate();

        // ambil nama / kelas dari master jika kosong
        $master = StudentMaster::where('nis', $input['nis'])->first();

        return User::create([
            'name' => $input['name'] ?? ($master->name ?? 'Siswa'),
            'email' => $input['email'] ?? null,
            'nis' => $input['nis'],
            'student_class' => $input['student_class'] ?? ($master->student_class ?? null),
            'role' => 'student',
            'password' => Hash::make($input['password']),
        ]);
    }
}
