@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-12">
    <h2 class="text-3xl font-bold text-primary mb-6">Créer une visite</h2>

    <div class="bg-white rounded-2xl shadow-lg p-6">
        <form action="{{ route('admin.visites.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Demande acceptée</label>
                <select name="demande_id" class="w-full mt-1 rounded-lg border-gray-200">
                    <option value="">-- Choisir --</option>
                    @foreach($demandes as $d)
                        <option value="{{ $d->id }}">#{{ $d->id }} - {{ $d->bien->titre ?? 'Bien' }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Agent (optionnel)</label>
                <select name="agent_id" class="w-full mt-1 rounded-lg border-gray-200">
                    <option value="">Aucun</option>
                    @foreach($agents as $a)
                        <option value="{{ $a->id }}">{{ $a->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Date et heure</label>
                <input type="datetime-local" name="date_visite" class="w-full mt-1 rounded-lg border-gray-200">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Remarques</label>
                <textarea name="remarques" class="w-full mt-1 rounded-lg border-gray-200" rows="4"></textarea>
            </div>

            <button class="bg-primary text-white px-4 py-2 rounded-lg">Créer</button>
        </form>
    </div>
</div>
@endsection
