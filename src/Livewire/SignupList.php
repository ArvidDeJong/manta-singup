<?php

namespace Darvis\MantaSignup\Livewire;

use Livewire\Component;
use Darvis\MantaSignup\Models\Signup;
use Livewire\WithPagination;
use Manta\FluxCMS\Traits\MantaTrait;
use Manta\FluxCMS\Traits\SortableTrait;
use Manta\FluxCMS\Traits\WithSortingTrait;
use Darvis\MantaSignup\Traits\SignupTrait;
use Livewire\Attributes\Layout;

#[Layout('manta-cms::layouts.app')]
class SignupList extends Component
{
    use SignupTrait;
    use WithPagination;
    use SortableTrait;
    use MantaTrait;
    use WithSortingTrait;

    public function mount()
    {
        $this->sortBy = 'created_at';
        $this->sortDirection = 'DESC';


        $this->getBreadcrumb();
    }

    public function render()
    {
        $this->trashed = count(Signup::whereNull('pid')->onlyTrashed()->get());

        $obj = Signup::whereNull('pid');
        if ($this->tablistShow == 'trashed') {
            $obj->onlyTrashed();
        }
        $obj = $this->applySorting($obj);
        $obj = $this->applySearch($obj);
        $items = $obj->paginate(50);
        return view('manta-signup::livewire.signup-list', ['items' => $items])->layoutData(['title' => $this->config['module_name']['multiple']]);
    }
}
