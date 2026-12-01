<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Liburuak
            </h2>

            @if (auth()->user()->role === \App\Enums\Role::Admin)
                <a href="{{ route('liburuak.create') }}">
                    <x-primary-button type="button">Liburu berria</x-primary-button>
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-flash />

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-6 py-3">#</th>
                            <th class="px-6 py-3">Azala</th>
                            <th class="px-6 py-3">Izenburua</th>
                            <th class="px-6 py-3">Egilea</th>
                            <th class="px-6 py-3">Generoa</th>
                            <th class="px-6 py-3">Prezioa</th>
                            <th class="px-6 py-3">Ekintzak</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($liburuak as $liburua)
                            <tr>
                                <td class="px-6 py-4 text-gray-500">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4">
                                    @if ($liburua->azala)
                                        <img src="{{ Storage::url($liburua->azala) }}" alt="{{ $liburua->izenburua }}" class="h-16 w-12 rounded object-cover">
                                    @else
                                        <div class="flex h-16 w-12 items-center justify-center rounded bg-gray-100 text-xs text-gray-400">—</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    <a href="{{ route('liburuak.show', $liburua) }}" class="hover:underline">{{ $liburua->izenburua }}</a>
                                    @unless ($liburua->eskuragarri)
                                        <span class="ms-2 rounded bg-yellow-100 px-2 py-0.5 text-xs text-yellow-800">Ez dago eskuragarri</span>
                                    @endunless
                                </td>
                                <td class="px-6 py-4 text-gray-700">{{ $liburua->egilea?->izena ?? 'Ezezaguna' }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ $liburua->generoa?->izena }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ number_format($liburua->prezioa, 2, ',', '.') }} €</td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap items-center gap-2">
                                        @if (auth()->user()->role === \App\Enums\Role::Admin)
                                            <a href="{{ route('liburuak.edit', $liburua) }}">
                                                <x-secondary-button>Editatu</x-secondary-button>
                                            </a>
                                            <form method="POST" action="{{ route('liburuak.destroy', $liburua) }}" onsubmit="return confirm('Ziur liburua ezabatu nahi duzula?')">
                                                @csrf
                                                @method('DELETE')
                                                <x-danger-button>Ezabatu</x-danger-button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">Ez dago libururik.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
