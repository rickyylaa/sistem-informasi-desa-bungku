<?php

namespace App\View\Components;

use Illuminate\View\View;
use Illuminate\View\Component;

class UtamaLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('layouts.utama.app');
    }
}
