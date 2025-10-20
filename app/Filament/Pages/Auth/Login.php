<?php

namespace App\Filament\Pages\Auth;

class Login extends \Filament\Auth\Pages\Login
{
    public function mount(): void
    {
        parent::mount();

        if (app()->environment(['local'])) {

            $this->form->fill([
                'email' => 'admin@gmail.com',
                'password' => '12345678',
                'remember' => true,
            ]);
        }
    }
}
