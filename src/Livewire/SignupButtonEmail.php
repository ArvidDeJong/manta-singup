<?php

namespace Darvis\MantaSignup\Livewire;

use Darvis\MantaSignup\Models\Signup;
use Livewire\Component;

class SignupButtonEmail extends Component
{
    public ?Signup $signup = null;

    public bool $send = false;

    public function render()
    {
        return view('manta-signup::livewire.manta.signup.signup-button-email');
    }

    public function save()
    {
        $this->send = false;

        $this->signup->sendmail();
    }
}
