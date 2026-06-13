@props([
    'action' => null,
    'resetUrl' => null,
    'layout' => 'grid',
])

@php
    $types = ['appartement', 'maison', 'villa', 'terrain', 'bureau', 'commerce'];
    $hasFilters = request()->hasAny(['type', 'transaction_type', 'quartier', 'price_min', 'price_max', 'surface_min', 'surface_max']);
    $formAction = $action ?? url()->current();
    $resetLink = $resetUrl ?? url()->current();

    $layouts = [
        'grid' => 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 xl:grid-cols-8 gap-4 items-end',
        'inline' => 'flex flex-wrap items-center gap-4',
    ];
    $formClass = $layouts[$layout] ?? $layouts['grid'];

    $inputClass = $layout === 'inline'
        ? 'bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-600 focus:ring-2 focus:ring-blue-500 py-2 px-3'
        : 'w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none';

    $selectClass = $layout === 'inline'
        ? 'bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-600 focus:ring-2 focus:ring-blue-500 py-2 pr-10'
        : $inputClass;

    $labelClass = $layout === 'inline'
        ? 'text-xs font-black uppercase text-slate-400 tracking-widest'
        : 'text-xs font-black uppercase text-slate-400 tracking-widest ml-1';
@endphp

<form method="GET" action="{{ $formAction }}" {{ $attributes->merge(['class' => $formClass]) }}>
    <div class="{{ $layout === 'inline' ? 'flex items-center gap-2' : 'flex flex-col gap-2' }}">
        @if($layout === 'inline')
            <i class="fas fa-filter text-slate-300 ml-2"></i>
        @endif
        <label class="{{ $labelClass }}">Type</label>
        <select name="type" class="{{ $selectClass }}">
            <option value="">Tous</option>
            @foreach($types as $type)
                <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
            @endforeach
        </select>
    </div>

    <div class="{{ $layout === 'inline' ? 'flex items-center gap-2' : 'flex flex-col gap-2' }}">
        <label class="{{ $labelClass }}">Transaction</label>
        <select name="transaction_type" class="{{ $selectClass }}">
            <option value="">Tous</option>
            <option value="vente" {{ request('transaction_type') === 'vente' ? 'selected' : '' }}>Vente</option>
            <option value="location" {{ request('transaction_type') === 'location' ? 'selected' : '' }}>Location</option>
        </select>
    </div>

    <div class="{{ $layout === 'inline' ? 'flex items-center gap-2' : 'flex flex-col gap-2' }}">
        <label class="{{ $labelClass }}">Quartier</label>
        <input type="text" name="quartier" value="{{ request('quartier') }}" placeholder="Ex: Almadies..." class="{{ $inputClass }}">
    </div>

    <div class="{{ $layout === 'inline' ? 'flex items-center gap-2' : 'flex flex-col gap-2' }}">
        <label class="{{ $labelClass }}">Prix min</label>
        <input type="number" name="price_min" value="{{ request('price_min') }}" placeholder="0" min="0" class="{{ $inputClass }} {{ $layout === 'inline' ? 'w-28' : '' }}">
    </div>

    <div class="{{ $layout === 'inline' ? 'flex items-center gap-2' : 'flex flex-col gap-2' }}">
        <label class="{{ $labelClass }}">Prix max</label>
        <input type="number" name="price_max" value="{{ request('price_max') }}" placeholder="∞" min="0" class="{{ $inputClass }} {{ $layout === 'inline' ? 'w-28' : '' }}">
    </div>

    <div class="{{ $layout === 'inline' ? 'flex items-center gap-2' : 'flex flex-col gap-2' }}">
        <label class="{{ $labelClass }}">Surface min (m²)</label>
        <input type="number" name="surface_min" value="{{ request('surface_min') }}" placeholder="0" min="0" class="{{ $inputClass }} {{ $layout === 'inline' ? 'w-28' : '' }}">
    </div>

    <div class="{{ $layout === 'inline' ? 'flex items-center gap-2' : 'flex flex-col gap-2' }}">
        <label class="{{ $labelClass }}">Surface max (m²)</label>
        <input type="number" name="surface_max" value="{{ request('surface_max') }}" placeholder="∞" min="0" class="{{ $inputClass }} {{ $layout === 'inline' ? 'w-28' : '' }}">
    </div>

    <button type="submit" class="{{ $layout === 'inline' ? 'bg-slate-100 text-slate-600 px-6 py-2 rounded-xl font-black text-xs uppercase tracking-widest hover:bg-slate-200 transition-all' : 'bg-slate-800 text-white rounded-xl py-3 font-bold hover:bg-slate-900 transition-all flex items-center justify-center gap-2' }}">
        @if($layout !== 'inline')
            <i class="fas fa-filter text-sm"></i>
        @endif
        Filtrer
    </button>

    @if($hasFilters)
        <a href="{{ $resetLink }}" class="{{ $layout === 'inline' ? 'text-slate-400 hover:text-red-500 transition-colors text-sm font-bold' : 'text-center text-sm font-bold text-slate-400 hover:text-red-500 transition-colors py-3' }}">
            Réinitialiser
        </a>
    @endif
</form>
