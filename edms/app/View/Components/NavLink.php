<?php

namespace App\View\Components;

use Illuminate\View\Component;

class NavLink extends Component
{
    public $href;
    public $active;

    public function __construct($href, $active = null)
    {
        $this->href = $href;

        // If no explicit active check, use current route matching
        $this->active = $active ?? request()->url() === $href;
    }

    public function render()
    {
        return view('components.nav-link');
    }
}
