<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        // Lấy tất cả menu có trạng thái hoạt động, sắp xếp theo thứ tự
        $menus = Menu::where('status', 1)
            ->orderBy('position', 'asc')
            ->get();

        return view('components.menu-footer', compact('menus'));
    }
}
