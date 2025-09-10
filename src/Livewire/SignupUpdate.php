<?php

namespace Darvis\MantaSignup\Livewire;

use Flux\Flux;
use Livewire\Component;
use Darvis\MantaSignup\Models\Signup;
use Darvis\MantaSignup\Traits\SignupTrait;
use Illuminate\Http\Request;
use Manta\FluxCMS\Traits\MantaTrait;
use Livewire\Attributes\Layout;

#[Layout('manta-cms::layouts.app')]
class SignupUpdate extends Component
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

        $this->fill(
            $signup->only(

                // Signup information
                'company',
                'chamber_of_commerce_number',
                'tax_number',
                'contact_person',
                'job_title',
                'title',
                'sex',
                'firstname',
                'lastname',
                'name',
                'email',
                'phone',

                // Address information
                'address',
                'address_nr',
                'zipcode',
                'city',
                'country',
                'birthdate',

                // Communication preferences
                'newsletters',
                'subject',
                'comment',
                'internal_signup',
                'ip',
                'comment_client',
                'comment_internal',
                'option_1',
                'option_2',
                'option_3',
                'option_4',
                'option_5',
                'option_6',
                'option_7',
                'option_8',
            ),
        );
        $this->getLocaleInfo();
        $this->getBreadcrumb('update');
        $this->getTablist();
    }

    public function render()
    {
        return view('manta-cms::livewire.default.manta-default-update')->layoutData(['title' => $this->config['module_name']['single'] . ' aanpassen']);
    }


    public function save()
    {
        $this->validate();

        $row = $this->only(

            // Signup information
            'company',
            'chamber_of_commerce_number',
            'tax_number',
            'contact_person',
            'job_title',
            'title',
            'sex',
            'firstname',
            'lastname',
            'name',
            'email',
            'phone',

            // Address information
            'address',
            'address_nr',
            'zipcode',
            'city',
            'country',
            'birthdate',

            // Communication preferences
            'newsletters',
            'subject',
            'comment',
            'internal_signup',
            'ip',
            'comment_client',
            'comment_internal',
            'option_1',
            'option_2',
            'option_3',
            'option_4',
            'option_5',
            'option_6',
            'option_7',
            'option_8',
        );
        $row['updated_by'] = auth('staff')->user()->name;
        Signup::where('id', $this->id)->update($row);

        // return redirect()->to(route($this->route_name . '.list'));
        Flux::toast('Opgeslagen', duration: 1000, variant: 'success');
    }
}
