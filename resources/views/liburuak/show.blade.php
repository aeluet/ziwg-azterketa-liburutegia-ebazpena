<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $liburua->izenburua }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col gap-6 sm:flex-row">
                <div class="shrink-0">
                    @if ($liburua->azala)
                        <img src="{{ Storage::url($liburua->azala) }}" alt="{{ $liburua->izenburua }}" class="w-48 rounded object-cover shadow">
                    @else
                        <div class="flex h-64 w-48 items-center justify-center rounded bg-gray-100 text-gray-400">Azalik ez</div>
                    @endif
                </div>

                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="font-medium text-gray-500">Egilea</dt>
                        <dd class="text-gray-900">
                            {{ $liburua->egilea?->izena ?? 'Ezezaguna' }}
                            @if ($liburua->egilea?->herrialdea)
                                <span class="text-gray-500">({{ $liburua->egilea->herrialdea }})</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Generoa</dt>
                        <dd class="text-gray-900">{{ $liburua->generoa?->izena ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">ISBN</dt>
                        <dd class="text-gray-900">{{ $liburua->isbn }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Orrialdeak</dt>
                        <dd class="text-gray-900">{{ $liburua->orrialdeak }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Prezioa</dt>
                        <dd class="text-gray-900">{{ number_format($liburua->prezioa, 2, ',', '.') }} €</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Eskuragarri</dt>
                        <dd class="text-gray-900">{{ $liburua->eskuragarri ? 'Bai' : 'Ez' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="mt-4">
                <a href="{{ route('liburuak.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Liburuen zerrendara itzuli</a>
            </div>
        </div>
    </div>
</x-app-layout>
