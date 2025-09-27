@props(['highlight' => false, 'href' => '#'])
<div @class(['highlight' => $highlight, 'card'])>
    {{ $slot }}
    <div class="right-a">

        @if (Auth::user()->role == 'user')
            @if ($highlight)
                <a href="{{ $href }}" class="btn">View More</a>
            @else
                <button disabled class="btn bg-gray-400 text-white cursor-not-allowed opacity-60">View More</button>
            @endif
        @else
            <a href="{{ $href }}" class="btn">View More</a>
        @endif
    </div>
</div>
