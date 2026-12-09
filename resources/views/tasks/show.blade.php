   <x-app-layout>
   <div class="mx-auto max-w-xl space-y-6 rounded-lg border bg-white p-8 shadow-lg">
        <h1 class="text-2xl font-bold text-gray-900">Nom de la categoria</h1>

        <dl class="grid gap-4 text-gray-700 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <dt class="font-semibold text-gray-900">{{ __('Description') }}</dt>
                <dd class="mt-1 whitespace-pre-wrap break-words">Descripcio de la categoria</dd>
            </div>
            <div>
                <dt class="font-semibold text-gray-900">{{ __('Category') }}</dt>
                <dd class="mt-1">Categoria</dd>
            </div>
            <div>
                <dt class="font-semibold text-gray-900">Responsable</dt>
                <dd class="mt-1">Resposable nom</dd>
            </div>

        </dl>

        <a href="{{route('tasks.index')}}"
            class="inline-block rounded-lg bg-gray-500 px-4 py-2 text-white shadow hover:bg-gray-600">
            Tornar
        </a>
    </div>

    </x-app-layout>