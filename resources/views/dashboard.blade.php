

@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-12">
    <div class="flex items-center mb-10">
        <img src="https://picsum.photos/50?random=logo" alt="Logo ImmoGestion" class="h-12 w-12 mr-3 rounded-full shadow">
        <h2 class="text-4xl font-bold text-primary">Tableau de bord</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
        <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-xl transition flex flex-col items-center border-t-4 border-primary">
            <span class="text-4xl text-primary mb-2"><i class="fas fa-home"></i></span>
            <div class="text-lg font-semibold">Biens</div>
            <div class="text-2xl font-bold text-primary">{{ $biens_count ?? 0 }}</div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-xl transition flex flex-col items-center border-t-4 border-accent">
            <span class="text-4xl text-accent mb-2"><i class="fas fa-exchange-alt"></i></span>
            <div class="text-lg font-semibold">Transactions</div>
            <div class="text-2xl font-bold text-accent">{{ $transactions_count ?? 0 }}</div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-xl transition flex flex-col items-center border-t-4 border-secondary">
            <span class="text-4xl text-secondary mb-2"><i class="fas fa-envelope"></i></span>
            <div class="text-lg font-semibold">Demandes</div>
            <div class="text-2xl font-bold text-secondary">{{ $demandes_count ?? 0 }}</div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-xl transition flex flex-col items-center border-t-4 border-gray-700">
            <span class="text-4xl text-gray-700 mb-2"><i class="fas fa-users"></i></span>
            <div class="text-lg font-semibold">Clients</div>
            <div class="text-2xl font-bold text-gray-700">{{ $clients_count ?? 0 }}</div>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-lg p-8">
        <h3 class="text-2xl font-bold text-primary mb-4">Bienvenue sur votre espace personnel</h3>
        <p class="text-gray-700 text-lg">Retrouvez ici toutes vos statistiques et accédez rapidement à vos fonctionnalités principales.</p>
    </div>
</div>
@endsection
