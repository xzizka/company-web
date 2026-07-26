<?php

namespace App\View\Components;

use Illuminate\View\Component;

class PerformanceMetrics extends Component
{
    public string $page;

    public function __construct(string $page = '')
    {
        $this->page = $page;
    }

    public function render()
    {
        return view('components.performance-metrics');
    }
}
