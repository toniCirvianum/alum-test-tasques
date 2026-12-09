    <x-app-layout>
    <div class="p-8 max-w-xl mx-auto">

        <div class="bg-white border border-gray-200 shadow-xl rounded-lg p-6">
            <h1 class="text-2xl font-bold mb-6 text-gray-800">{{ __('Create a task') }}</h1>

            @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 border border-red-300 rounded-lg" role="alert">
                <ul class="list-disc pl-6">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- FORMULARI --}}
            <form action="{{ route('tasks.store')}}" method="POST" class="space-y-4">
                @csrf

                {{-- NOM --}}
                <div>
                    <label for="name" class="block font-semibold mb-1 text-gray-700">{{ __('Task name') }}</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                {{-- DESCRIPCIÓ --}}
                <div>
                    <label for="description" class="block font-semibold mb-1 text-gray-700">{{ __('Description') }}</label>
                    <textarea name="description" id="description" rows="4"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
                </div>

                {{-- CATEGORIA --}}
                <div>
                    <label for="category_id" class="block font-semibold mb-1 text-gray-700">{{ __('Category') }}</label>
                    <select name="category_id" id="category_id"
                        class="w-full border-gray-300 rounded-lg shadow-sm">

                        <option value="">{{ __('Select a category') }}</option>
                        {{ print_r($categories)}}
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                </div>


                {{-- BOTONS --}}
                <div class="flex justify-end space-x-3">
                    <a href="#"
                        class="px-4 py-2 rounded-lg text-gray-600 hover:text-gray-800 hover:underline">
                        {{ __('Cancel') }}
                    </a>

                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow hover:shadow-lg transition">
                        {{ __('Save task') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>