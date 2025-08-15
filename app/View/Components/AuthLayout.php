<?php

namespace App\View\Components;

use Illuminate\View\View;
use Illuminate\View\Component;

class AuthLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */
    public string $page;

    public function __construct(string $page = 'login')
    {
        $this->page = $page;
    }

    public function render(): View
    {
        return view("layouts.auth.{$this->page}");
    }
}
