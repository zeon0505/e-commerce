<?php

namespace App\Livewire\Pages\Account;

use Livewire\Component;

class Profile extends Component
{
    public function updateProfile()
    {
        session()->flash('message', 'Profile updated successfully!');
    }

    public function render()
    {
        return view('livewire.pages.account.profile')
            ->layout('components.layouts.app');
    }
}
