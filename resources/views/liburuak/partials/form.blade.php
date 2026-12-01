<div>
    <x-input-label for="izenburua" value="Izenburua" />
    <x-text-input id="izenburua" name="izenburua" type="text" class="mt-1 block w-full" :value="old('izenburua', $liburua?->izenburua)" required autofocus />
    <x-input-error class="mt-2" :messages="$errors->get('izenburua')" />
</div>

<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
    <div>
        <x-input-label for="egilea_id" value="Egilea" />
        <select id="egilea_id" name="egilea_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
            <option value="">-- Aukeratu egilea --</option>
            @foreach ($egileak as $egilea)
                <option value="{{ $egilea->id }}" @selected(old('egilea_id', $liburua?->egilea_id) == $egilea->id)>{{ $egilea->izena }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('egilea_id')" />
    </div>

    <div>
        <x-input-label for="generoa_id" value="Generoa" />
        <select id="generoa_id" name="generoa_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
            <option value="">-- Aukeratu generoa --</option>
            @foreach ($generoak as $generoa)
                <option value="{{ $generoa->id }}" @selected(old('generoa_id', $liburua?->generoa_id) == $generoa->id)>{{ $generoa->izena }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('generoa_id')" />
    </div>
</div>

<div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
    <div>
        <x-input-label for="isbn" value="ISBN" />
        <x-text-input id="isbn" name="isbn" type="text" class="mt-1 block w-full" :value="old('isbn', $liburua?->isbn)" required />
        <x-input-error class="mt-2" :messages="$errors->get('isbn')" />
    </div>

    <div>
        <x-input-label for="orrialdeak" value="Orrialdeak" />
        <x-text-input id="orrialdeak" name="orrialdeak" type="number" class="mt-1 block w-full" :value="old('orrialdeak', $liburua?->orrialdeak)" required />
        <x-input-error class="mt-2" :messages="$errors->get('orrialdeak')" />
    </div>

    <div>
        <x-input-label for="prezioa" value="Prezioa (€)" />
        <x-text-input id="prezioa" name="prezioa" type="number" step="0.01" class="mt-1 block w-full" :value="old('prezioa', $liburua?->prezioa)" required />
        <x-input-error class="mt-2" :messages="$errors->get('prezioa')" />
    </div>
</div>

<div>
    <input type="hidden" name="eskuragarri" value="0">
    <label for="eskuragarri" class="inline-flex items-center">
        <input id="eskuragarri" name="eskuragarri" type="checkbox" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked(old('eskuragarri', $liburua?->eskuragarri ?? true))>
        <span class="ms-2 text-sm text-gray-600">Eskuragarri dago</span>
    </label>
    <x-input-error class="mt-2" :messages="$errors->get('eskuragarri')" />
</div>

<div>
    <x-input-label for="azala" value="Azala (irudia, gehienez 2 MB)" />
    @if ($liburua?->azala)
        <img src="{{ Storage::url($liburua->azala) }}" alt="{{ $liburua->izenburua }}" class="mt-2 h-32 rounded object-cover">
        <p class="mt-1 text-xs text-gray-500">Irudi berri bat igotzen baduzu, oraingoa ordezkatuko da.</p>
    @endif
    <input id="azala" name="azala" type="file" accept="image/*" class="mt-1 block w-full text-sm text-gray-700">
    <x-input-error class="mt-2" :messages="$errors->get('azala')" />
</div>
