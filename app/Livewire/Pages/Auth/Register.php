<?php

namespace App\Livewire\Pages\Auth;

use Livewire\Component;

class Register extends Component
{
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $terms = false;

    public function register()
    {
        $this->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
            'terms' => 'accepted',
        ]);

        // Add registration logic here
        session()->flash('message', 'Registration functionality coming soon!');
    }

    public function render()
    {
        // Return view WITHOUT layout - standalone page
        return view('livewire.pages.auth.register');
    }
}
