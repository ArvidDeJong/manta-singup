<?php

namespace Darvis\MantaSignup\Livewire;

use Illuminate\Http\Request;
use Livewire\Component;
use Darvis\MantaSignup\Models\Option;
use Darvis\MantaSignup\Traits\SignupTrait;
use Manta\FluxCMS\Traits\MantaTrait;
use Livewire\Attributes\Layout;

#[Layout('manta-cms::layouts.app')]
class SignupSettings extends Component
{
    use MantaTrait;
    use SignupTrait;

    public array $settingsArr = [];
    public array $settings = [];
    public array $emailcodes = [];

    public function mount()
    {

        $this->getSettings();
        $this->getBreadcrumb('settings');

        $this->settings = $this->config['settings'];
    }

    public function render()
    {
        return view('manta-cms::livewire.default.manta-default-settings')->layoutData(['title' => $this->config['module_name']['single'] . ' instellingen']);
    }
}
