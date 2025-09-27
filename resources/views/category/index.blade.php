<x-layout title="Home">

    <h1 class="text-xl font-bold mb-5">All Categories</h1>
    @foreach ($categories as $categorie)
        <x-card href="{{ route('category.show', $categorie->id) }}" :highlight="$categorie->status">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">{{ $categorie->name }}</h1>

                {{-- Status badge --}}
                @if ($categorie->status)
                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">Visible</span>
                @else
                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-semibold">Hidden</span>
                @endif
            </div>

        </x-card>
    @endforeach
    <div class="mt-6">
        {{ $categories->links() }}
    </div>
</x-layout>
