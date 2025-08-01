<?php

namespace App\View\Components;

use App\Models\Menu;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SubMainMenu extends Component
{

    public $menuitem;

    public function __construct($menuitem)
    {
        $this->menuitem = $menuitem;
    }

    public function render()
    {
        $menu = $this->menuitem;
        $args = [
            ['status', '=', 1],
            ['position', '=', 'mainmenu'],
            ['parent_id', '=', $menu->id],
        ];

        $menus = Menu::where($args)
            ->orderBy('sort_order', 'DESC')
            ->get();

        return view('components.sub-main-menu', compact('menus', 'menu'));
    }
}
