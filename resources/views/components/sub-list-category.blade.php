@if ($category_list != null)
    @foreach ($category_list as $item)
        <li>
            <a href="{{ route('frontend.product.category', ['slug' => $item->slug]) }}" class="hover:text-blue-500">
                {{ $item->name }}
            </a>
        </li>
    @endforeach
@endif