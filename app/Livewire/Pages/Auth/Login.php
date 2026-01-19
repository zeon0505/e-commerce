<?php

namespace App\Livewire\Pages\Auth;

use Livewire\Component;

class Login extends Component
{
    public $email = '';
    public $password = '';
    public $remember = false;

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Add authentication logic here
        session()->flash('message', 'Login functionality coming soon!');
    }

    public function render()
    {
        // Return view WITHOUT layout - standalone page
        return view('livewire.pages.auth.login');
    }
}
