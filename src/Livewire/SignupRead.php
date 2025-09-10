<?php

namespace Darvis\MantaSignup\Livewire;

use Livewire\Component;
use Darvis\MantaSignup\Models\Signup;
use Darvis\MantaSignup\Traits\SignupTrait;
use Illuminate\Http\Request;
use Manta\FluxCMS\Traits\MantaTrait;
use Livewire\Attributes\Layout;

#[Layout('manta-cms::layouts.app')]
class SignupRead extends Component
{
    use MantaTrait;
    use SignupTrait;

    public function mount(Request $request, Signup $signup)
    {
        $this->item = $signup;
        $this->itemOrg = $signup;
        $this->locale = $signup->locale;

        if ($signup) {
            $this->id = $signup->id;
        }


        $this->getLocaleInfo();
        $this->getBreadcrumb('read');

        $this->getTablist();
    }


    public function render()
    {
        return view('manta-cms::livewire.default.manta-default-read')->layoutData(['title' => $this->config['module_name']['single'] . ' bekijken']);
    }
}
