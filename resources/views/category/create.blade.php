<x-layout title="Create Category">
    <div class="max-w-3xl mx-auto mt-5 bg-white rounded-lg shadow-lg p-6">
        <form action="{{ route('category.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label for="name" class="block mb-2 text-sm font-medium text-gray-700">
                    Category Name:
                </label>
                <input type="text" id="name" name="name"
                    class="bg-gray-50 border border-gray-300 text-gray-700 text-sm rounded-lg 
                           focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 outline-0"
                    required />
            </div>

            <div class="mb-5">
                <label for="description" class="block mb-2 text-sm font-medium text-gray-700">
                    Description:
                </label>
                <textarea id="description" name="description" rows="4"
                    class="block p-2.5 w-full text-sm text-gray-700 bg-gray-50 rounded-lg border 
                           border-gray-300 focus:ring-blue-500 focus:border-blue-500 outline-0"
                    required></textarea>
            </div>

            <div class="mb-5">
                <span class="block mb-2 text-sm font-medium text-gray-700">Visibility:</span>
                <div class="flex items-center mb-2">
                    <input id="visibility-option-1" type="radio" name="status" value="1" checked
                        class="w-4 h-4 border-gray-300 focus:ring-2 focus:ring-blue-300">
                    <label for="visibility-option-1" class="ml-2 text-sm font-medium text-gray-700">
                        Visible
                    </label>
                </div>

                <div class="flex items-center">
                    <input id="visibility-option-2" type="radio" name="status" value="0"
                        class="w-4 h-4 border-gray-300 focus:ring-2 focus:ring-blue-300">
                    <label for="visibility-option-2" class="ml-2 text-sm font-medium text-gray-700">
                        Hidden
                    </label>
                </div>
            </div>

            <button type="submit"
                class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none 
                       focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 
                       text-center transition-all">
                Create
            </button>
        </form>

    </div>

</x-layout>
