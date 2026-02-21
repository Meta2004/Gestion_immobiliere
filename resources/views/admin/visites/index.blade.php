@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50/50 py-12">
    <div class="container mx-auto px-6">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-black text-slate-900 italic">Gestion des <span class="text-blue-600">visites</span></h2>
                <p class="text-slate-500 font-medium text-sm">Suivi et planification des rendez-vous clients.</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="bg-white px-4 py-2 rounded-2xl shadow-sm border border-slate-100 text-center">
                    <p class="text-[10px] uppercase font-bold text-slate-400 leading-none">Total</p>
                    <p class="text-xl font-black text-blue-600">{{ $visites->total() }}</p>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 flex items-center p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-r-2xl shadow-sm">
                <i class="fas fa-check-circle mr-3"></i>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-r-2xl shadow-sm">
                <div class="flex items-center mb-1 font-bold">
                    <i class="fas fa-exclamation-triangle mr-3"></i> Attention
                </div>
                <ul class="text-sm ml-8 list-disc">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            @if($visites->isEmpty())
                <div class="py-20 text-center">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300">
                        <i class="fas fa-calendar-times text-3xl"></i>
                    </div>
                    <p class="text-slate-400 font-bold">Aucune visite planifiée pour le moment.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/50">
                                <th class="px-6 py-5 text-xs font-black uppercase tracking-widest text-slate-400">Bien immobilier</th>
                                <th class="px-6 py-5 text-xs font-black uppercase tracking-widest text-slate-400">Intervenants</th>
                                <th class="px-6 py-5 text-xs font-black uppercase tracking-widest text-slate-400">Date & Heure</th>
                                <th class="px-6 py-5 text-xs font-black uppercase tracking-widest text-slate-400 text-center">Statut</th>
                                <th class="px-6 py-5 text-xs font-black uppercase tracking-widest text-slate-400 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($visites as $v)
                                <tr class="hover:bg-blue-50/30 transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs uppercase">
                                                {{ substr($v->bien->titre ?? 'B', 0, 2) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-900 leading-none">{{ $v->bien->titre ?? 'Bien supprimé' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="space-y-1 text-sm">
                                            <div class="flex items-center text-slate-700">
                                                <i class="far fa-user w-4 text-blue-400 text-xs"></i>
                                                <span class="font-semibold">{{ $v->client->name ?? '-' }}</span>
                                                <span class="ml-1 text-[10px] bg-slate-100 px-1 rounded text-slate-400 uppercase">Client</span>
                                            </div>
                                            <div class="flex items-center text-slate-500">
                                                <i class="far fa-id-badge w-4 text-slate-300 text-xs"></i>
                                                <span class="text-xs">{{ $v->agent->name ?? '-' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-slate-900 font-bold text-sm">
                                            <i class="far fa-calendar-alt text-blue-500 mr-2"></i>
                                            {{ optional($v->date_visite)->format('d M Y') }}
                                        </div>
                                        <div class="text-slate-400 text-xs ml-6">
                                            {{ optional($v->date_visite)->format('H:i') }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @php
                                            $statusClasses = [
                                                'effectuée' => 'bg-emerald-100 text-emerald-700',
                                                'annulée' => 'bg-red-100 text-red-700',
                                                'en attente' => 'bg-amber-100 text-amber-700',
                                            ];
                                            $class = $statusClasses[strtolower($v->statut)] ?? 'bg-slate-100 text-slate-700';
                                        @endphp
                                        <span class="px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wider {{ $class }}">
                                            {{ $v->statut }}
                                        </span>
                                    </td>
                                    
                                    <td class="px-8 py-5 text-right whitespace-nowrap">
                                        <div class="flex justify-end items-center gap-3">
                                            @if($v->statut !== 'effectuée')
                                                <a href="{{ route('admin.visites.edit', $v) }}" 
                                                class="inline-flex items-center gap-2 px-4 py-2 bg-amber-50 text-amber-600 rounded-xl font-bold text-xs uppercase tracking-wider hover:bg-amber-600 hover:text-white transition-all duration-200 border border-amber-100 shadow-sm">
                                                    <i class="fas fa-edit text-sm"></i>
                                                    <span class="hidden lg:inline">Modifier</span>
                                                </a>
                                            @endif
                                            
                                            <!-- Suppression désactivée pour l'admin -->
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="px-6 py-6 border-t border-slate-50 bg-slate-50/30">
                    {{ $visites->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection