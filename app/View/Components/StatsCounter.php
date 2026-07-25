<?php

namespace App\View\Components;

use Illuminate\View\Component;

class StatsCounter extends Component
{
    public string $value;
    public string $label;
    public string $prefix;
    public string $suffix;

    public function __construct(string $value, string $label, string $prefix = '', string $suffix = '')
    {
        $this->value = $value;
        $this->label = $label;
        $this->prefix = $prefix;
        $this->suffix = $suffix;
    }

    public function render()
    {
        return view('components.stats-counter');
    }
}
