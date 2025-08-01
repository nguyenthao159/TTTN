<section class="py-8">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-pink-700">TIN TỨC MỚI NHẤT</h1>
    </div>
    <div class="container mx-auto grid grid-cols-1 md:grid-cols-3 gap-4 px-4">
        @foreach ($posts as $post)
        <a href="{{ route('frontend.post.detail', ['slug' => $post->slug]) }}"
            class="bg-white shadow-md rounded-xl overflow-hidden transition-transform duration-300 hover:scale-105">
            <div class="h-49 overflow-hidden">
                <img src="{{ asset('images/post/' . $post->thumbnail) }}"
                    alt="{{ $post->name }}"
                    class="w-full h-full object-cover">
            </div>
            <div class="p-4">
                <h3 class="text-lg font-bold mb-2 truncate">{{ $post->title }}</h3>
                <p class="text-gray-700 text-sm line-clamp-3">{{ $post->content }}</p>
            </div>
        </a>
        @endforeach
    </div>
</section>
