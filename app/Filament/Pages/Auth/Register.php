<?php

namespace App\Filament\Pages\Auth;

use App\Models\Angkatan;
use App\Models\Kelas;
use App\Models\User;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Auth\Register as RegisterPage;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Model;

class Register extends RegisterPage
{
    protected function handleRegistration(array $data): Model
    {
        $user = $this->getUserModel()::create($data);
        $user->assignRole('mahasiswa');

        return $user;
    }

    protected function getForms(): array
    {
        return [
            'form' => $this->form(
                $this->makeForm()->schema([
                    $this->getNameFormComponent()->label('Nama Lengkap'),
                    $this->getEmailFormComponent()->label('Email Student'),
                    $this->getNimFormComponent()->label('NIM'),
                    $this->getKelasFormComponent()->label('Kelas'),
                    $this->getAngkatan()->label('Tahun Angkatan'),
                    $this->getPasswordFormComponent()->label('Kata Sandi'),
                    $this->getPasswordConfirmationFormComponent()->label('Konfirmasi Kata Sandi'),
                ])->statePath('data')
            ),
        ];
    }

    public function getKelasFormComponent(): Component
    {
        return Select::make('id_kelas')
            ->label('Kelas')
            ->options(Kelas::all()->pluck('nama_kelas', 'id'))
            ->required();
    }

    public function getNimFormComponent(): Component
    {
        return TextInput::make('nim')
            ->label('NIM')
            ->placeholder('Masukkan NIM')
            ->required()
            ->unique($this->getUserModel());
    }



    public function getAngkatan(): Component
    {
        return Select::make('id_angkatan')
            ->label('Tahun Angkatan')
            ->options(Angkatan::all()->pluck('tahun_angkatan', 'id'))
            ->required();
    }

    public function handleRecordCreation(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'role' => 'mahasiswa',
            'kelas_id' =>  $data['id_kelas'],
        ]);
    }
}
