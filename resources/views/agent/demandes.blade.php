@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 py-10">
    <div class="container mx-auto px-4 md:px-6">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
            <div>
                <h2 class="text-3xl font-black text-slate-800 tracking-tight italic">
                    Gestion des <span class="text-primary">Demandes</span>
                </h2>
                <p class="text-slate-500 font-medium">Validez ou refusez les propositions de vos clients.</p>
            </div>
            <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-2xl shadow-sm border border-slate-100">
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-blue-500"></span>
                </span>
                <span class="text-sm font-bold text-slate-600">{{ $demandes->count() }} en attente</span>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 flex items-center p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 rounded-r-xl shadow-sm animate-fade-in-down">
                <i class="fas fa-check-circle mr-3"></i>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 flex items-center p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-xl shadow-sm">
                <i class="fas fa-exclamation-circle mr-3"></i>
                <span class="font-bold">{{ session('error') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-separate border-spacing-0">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-6 py-5 text-xs font-black uppercase text-slate-400 tracking-widest">Client</th>
                            <th class="px-6 py-5 text-xs font-black uppercase text-slate-400 tracking-widest">Bien Immobilier</th>
                            <th class="px-6 py-5 text-xs font-black uppercase text-slate-400 tracking-widest">Message</th>
                            <th class="px-6 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-center">Statut</th>
                            <th class="px-6 py-5 text-xs font-black uppercase text-slate-400 tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($demandes as $demande)
                        <tr class="group hover:bg-slate-50/80 transition-all">
                            <td class="px-6 py-5">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 font-bold border border-slate-200">
                                        {{ substr($demande->client->name, 0, 1) }}
                                    </div>
                                    <div class="ml-3">
                                        <p class="font-bold text-slate-700">{{ $demande->client->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $demande->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-5">
                                <div class="flex flex-col">
                                    <span class="font-bold text-slate-700 truncate max-w-[200px]">{{ $demande->bien->titre }}</span>
                                    <span class="text-xs font-medium text-blue-500 bg-blue-50 px-2 py-0.5 rounded w-max mt-1">
                                        {{ strtoupper($demande->bien->type) }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-5">
                                <div class="text-sm text-slate-600 italic bg-slate-50 p-3 rounded-xl border border-dashed border-slate-200">
                                    "{{ Str::limit($demande->message, 50) }}"
                                </div>
                            </td>

                            <td class="px-6 py-5 text-center">
                                @php
                                    $statusStyle = match($demande->statut) {
                                        'en_attente' => 'bg-amber-100 text-amber-700 border-amber-200',
                                        'acceptee' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                        'refusee' => 'bg-red-100 text-red-700 border-red-200',
                                        default => 'bg-slate-100 text-slate-600',
                                    };
                                @endphp
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase border {{ $statusStyle }}">
                                    {{ str_replace('_', ' ', $demande->statut) }}
                                </span>
                            </td>

                            <td class="px-6 py-5 text-right">
                                <div class="flex justify-end gap-2">
                                    @if($demande->statut === 'en_attente' && $demande->bien->statut === 'disponible')
                                        <form action="{{ route('agent.demandes.update', $demande->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="statut" value="acceptee">
                                            <input type="hidden" name="type" value="vente">
                                            <button type="submit" class="p-2 bg-emerald-500 text-white rounded-xl shadow-lg shadow-emerald-100 hover:bg-emerald-600 hover:-translate-y-0.5 transition-all" title="Accepter">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('agent.demandes.update', $demande->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="statut" value="refusee">
                                            <button type="submit" class="p-2 bg-white text-red-500 border border-red-100 rounded-xl shadow-sm hover:bg-red-50 transition-all" title="Refuser">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs font-bold text-slate-300 italic">Traitée</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-20 text-center">
                                <div class="opacity-20 mb-4">
                                    <i class="fas fa-inbox text-6xl"></i>
                                </div>
                                <p class="text-slate-400 font-bold">Aucune demande en attente pour le moment.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<style>
    @keyframes fade-in-down {
        0% { opacity: 0; transform: translateY(-10px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-down { animation: fade-in-down 0.5s ease-out; }
</style>
@endsection