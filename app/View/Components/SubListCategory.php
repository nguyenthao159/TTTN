<?php

namespace App\View\Components;

use App\Models\Category;
use Illuminate\View\Component;

class SubListCategory extends Component
{
    public $categoryid;

    public function __construct($categoryid)
    {
        $this->categoryid = $categoryid;
    }

    public function render()
    {
        $category_list = Category::where([
            ['status', '=', '1'],
            ['parent_id', '=', $this->categoryid]
        ])->get();

        return view('components.sub-list-category', compact('category_list'));
    }
}
