<?php

namespace Darvis\MantaSignup\Livewire;

use Darvis\MantaSignup\Models\Signup;
use Darvis\MantaSignup\Traits\SignupTrait;
use Illuminate\Http\Request;
use Manta\FluxCMS\Traits\MantaTrait;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('manta-cms::layouts.app')]
class SignupUpload extends Component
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
        $this->getBreadcrumb('upload');
        $this->getTablist();
    }

    public function render()
    {
        return view('manta-signup::livewire.manta.default.manta-default-upload')->layoutData(['title' => $this->config['module_name']['single'] . ' bestanden']);
    }
}
