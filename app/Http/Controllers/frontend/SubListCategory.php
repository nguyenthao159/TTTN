<?php
namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Category;

class SubListCategory extends Component
{
    public $categoryId;
    public $categoryList;

    public function __construct($categoryId)
    {
        $this->categoryId = $categoryId;
        $this->categoryList = Category::where('parent_id', $categoryId)->get();
    }

    public function render()
    {
        return view('components.sub-list-category');
    }
}
