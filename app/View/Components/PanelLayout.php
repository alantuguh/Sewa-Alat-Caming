<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class PanelLayout extends Component
{
    public function __construct(public ?string $title = null, public ?string $heading = null) {}

    public function render(): View
    {
        return view('layouts.panel');
    }
}
