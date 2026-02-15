<?php

namespace App\View\Components\Sidebar;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class KitchenSidebar extends Component
{
    public $currentRoute;

    public function __construct()
    {
        $this->currentRoute = request()->route()->getName();
    }

    public function render(): View|Closure|string
    {
        return view('components.sidebar.kitchen-sidebar');
    }

    public function isActive($route)
    {
        if (is_array($route)) {
            foreach ($route as $r) {
                if (str_starts_with($this->currentRoute, $r)) {
                    return true;
                }
            }
            return false;
        }
        return str_starts_with($this->currentRoute, $route);
    }
}
