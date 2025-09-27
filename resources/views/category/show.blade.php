<x-layout title="{{ $category ? $category->name : '' }} Category">
    <div class="max-w-3xl mx-auto mt-10 bg-white rounded-lg shadow-lg p-6">
        @if ($category)
            @if ($category->status || Auth::user()->role == 'admin')

                {{-- Header --}}
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold text-gray-800">{{ $category->name }}</h1>

                    {{-- Status badge --}}
                    @if ($category->status)
                        <span
                            class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">Visible</span>
                    @else
                        <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-semibold">Hidden</span>
                    @endif
                </div>

                {{-- Description --}}
                <p class="text-gray-700 text-base mb-6">
                    {{ $category->description }}
                </p>

                {{-- Action buttons --}}
                <div class="flex gap-4">


                    {{-- Delete --}}
                    @if (Auth::user()->role == 'admin')
                        <a href="{{ route('category.edit', $category->id) }}"
                            class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg shadow hover:bg-blue-700 hover:shadow-md transition-all duration-200">
                            Edit
                        </a>
                        <form action="{{ route('category.destroy', $category->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-4 py-2 bg-red-600 text-white font-semibold rounded-lg shadow hover:bg-red-700 hover:shadow-md transition-all duration-200"
                                onclick="return confirm('Are you sure you want to delete this category?')">
                                Delete
                            </button>
                        </form>
                    @endif


                </div>
            @else
                <span>This Category is not visible</span>
            @endif
        @else
            <span>This Category is not available</span>
        @endif

    </div>

</x-layout>
