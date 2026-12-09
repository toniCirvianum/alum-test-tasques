    <x-app-layout>
    <div class="p-8 max-w-xl mx-auto bg-white shadow-lg border rounded-lg">
        <h1 class="text-2xl font-bold mb-6">Editar tasca</h1>

        @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 border border-red-300 rounded-lg" role="alert">
            <ul class="list-disc pl-6">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <form action="{{route('tasks.update',$task)}}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="font-semibold">Nom</label>
                <input type="text" name="name" value="{{$task->name}}"
                    class="w-full border rounded-lg shadow-sm">
            </div>

            <div>
                <label class="font-semibold">Descripció</label>
                <textarea name="description" rows="4"
                    class="w-full border rounded-lg shadow-sm">{{ $task->descrioption }}</textarea>
            </div>

            <div>
                <label for="category_id" class="font-semibold">Categoria</label>
                <select id="category_id" name="category_id" class="w-full border rounded-lg shadow-sm">
                    <option value="{{$task->category->id}}">{{ $task->category->name}}</option>
                    @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($task->category_id == $category->id)>
                        {{ $category-> name }}
                    </option>
                    @endforeach
                </select>
            </div>


            <div class="flex justify-end space-x-3">
                <a href="#" class="text-gray-600 hover:underline">Cancel·lar</a>

                <button type="submit"
                    class="bg-yellow-500 hover:bg-yellow-600 text-black font-semibold py-2 px-4 rounded-lg shadow">
                    Actualitzar
                </button>
            </div>
        </form>
    </div>

    </x-app-layout>