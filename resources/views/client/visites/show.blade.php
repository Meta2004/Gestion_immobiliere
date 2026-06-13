@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50/50 py-12">
    <div class="container mx-auto px-6 max-w-3xl">
        
        <div class="mb-8 flex items-center justify-between">
            <a href="{{ route('client.visites.index') }}" class="group text-sm font-bold text-slate-400 hover:text-blue-600 transition-all">
                <i class="fas fa-arrow-left mr-2 transform group-hover:-translate-x-1 transition-transform"></i> Retour à mes visites
            </a>
            <span class="text-xs font-black uppercase tracking-widest text-slate-300">Dossier #{{ $visite->id }}</span>
        </div>

        <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100 mb-8">
            <div class="relative flex justify-between items-center max-w-md mx-auto">
                <div class="absolute inset-0 top-1/2 -translate-y-1/2 h-1 bg-slate-100 w-full rounded-full"></div>
                <div class="absolute inset-0 top-1/2 -translate-y-1/2 h-1 bg-blue-600 rounded-full transition-all duration-1000" 
                     style="width: {{ $visite->statut === 'planifiée' ? '50%' : ($visite->statut === 'effectuée' ? '100%' : '0%') }}"></div>
                
                @foreach(['Demande', 'Planifiée', 'Effectuée'] as $step)
                    <div class="relative z-10 flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full border-4 border-white shadow-md flex items-center justify-center text-[10px] 
                            {{ strtolower($visite->statut) === strtolower($step) || ($loop->first && $visite->statut !== 'annulée') ? 'bg-blue-600 text-white' : 'bg-slate-200 text-slate-400' }}">
                            @if(strtolower($visite->statut) === strtolower($step) || ($loop->first && $visite->statut !== 'annulée'))
                                <i class="fas fa-check"></i>
                            @else
                                {{ $loop->iteration }}
                            @endif
                        </div>
                        <span class="absolute -bottom-8 text-[10px] font-black uppercase tracking-tighter {{ strtolower($visite->statut) === strtolower($step) ? 'text-blue-600' : 'text-slate-400' }}">
                            {{ $step }}
                        </span>
                    </div>
                @endforeach
            </div>
            <div class="mt-16 text-center">
                <h2 class="text-2xl font-black text-slate-900 tracking-tight">
                    Votre visite est <span class="text-blue-600 uppercase">{{ $visite->statut }}</span>
                </h2>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100 space-y-6">
                <div>
                    <p class="text-[10px] font-black uppercase text-slate-400 mb-2">Bien immobilier</p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shadow-inner">
                            <i class="fas fa-home"></i>
                        </div>
                        <span class="font-bold text-slate-900 text-lg leading-tight">{{ $visite->bien->titre ?? 'Non spécifié' }}</span>
                    </div>
                </div>
                <div class="pt-6 border-t border-slate-50">
                    <p class="text-[10px] font-black uppercase text-slate-400 mb-2">Agent assigné</p>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 font-bold text-xs uppercase">
                            {{ substr($visite->agent->name ?? 'A', 0, 1) }}
                        </div>
                        <span class="font-bold text-slate-700">{{ $visite->agent->name ?? 'En attente d\'assignation' }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100 flex flex-col justify-between">
                <div>
                    <p class="text-[10px] font-black uppercase text-slate-400 mb-2">Date du rendez-vous</p>
                    <div class="text-3xl font-black text-slate-900 leading-none">
                        {{ optional($visite->date_visite)->format('d M') }}
                        <span class="text-blue-600 text-lg block mt-1">{{ optional($visite->date_visite)->format('H:i') }}</span>
                    </div>
                </div>

                @if($visite->remarques)
                <div class="mt-6 pt-6 border-t border-slate-50 italic text-slate-500 text-sm">
                    <i class="fas fa-quote-left text-blue-200 mr-2 text-xs"></i>
                    {{ $visite->remarques }}
                </div>
                @endif
            </div>
        </div>

        <div class="mt-8">
            <button class="w-full py-5 bg-slate-900 text-white rounded-[2rem] font-black hover:bg-blue-600 transition-all shadow-xl shadow-slate-200 flex items-center justify-center gap-3">
                <i class="fas fa-calendar-check"></i>
                Ajouter à mon agenda
            </button>
        </div>
    </div>
</div>
@endsection