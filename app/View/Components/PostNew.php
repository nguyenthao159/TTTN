<?php

namespace App\View\Components;

use App\Models\Post;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PostNew extends Component
{
    /**
     * Create a new component instance.
     */
    public $latestPosts;
    public function __construct()
    {
        $this->latestPosts = Post::where('status', 1)
        ->orderBy('created_at', 'DESC')
        ->take(3)
        ->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.post-new',['posts' => $this->latestPosts]);
    }
}
