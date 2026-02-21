@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50/50 py-12">
    <div class="container mx-auto px-6 max-w-2xl">
        
        <div class="mb-8">
            <a href="{{ route('admin.visites.index') }}" class="group inline-flex items-center text-sm font-bold text-slate-400 hover:text-blue-600 transition-colors">
                <i class="fas fa-chevron-left mr-2 transform group-hover:-translate-x-1 transition-transform"></i>
                Retour à la liste
            </a>
            <h2 class="text-3xl font-black text-slate-900 mt-4 italic">Modifier la <span class="text-blue-600">visite #{{ $visite->id }}</span></h2>
            <p class="text-slate-500 text-sm mt-2 font-medium">Mise à jour des informations de rendez-vous pour <span class="text-slate-800 font-bold underline">{{ $visite->bien->titre ?? 'ce bien' }}</span></p>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-8 md:p-12">
                <form action="{{ route('admin.visites.update', $visite) }}" method="POST" class="space-y-8">
                    @csrf
                    @method('PATCH')

                    <div class="relative">
                        <label class="flex items-center text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">
                            <i class="fas fa-user-tie mr-2 text-blue-500"></i> Agent responsable
                        </label>
                        <select name="agent_id" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-slate-700 font-bold focus:ring-2 focus:ring-blue-500/20 transition-all appearance-none cursor-pointer">
                            <option value="">Aucun agent (Non assigné)</option>
                            @foreach($agents as $a)
                                <option value="{{ $a->id }}" {{ $visite->agent_id === $a->id ? 'selected' : '' }}>
                                    {{ $a->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute right-5 bottom-4 pointer-events-none text-slate-400">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="relative col-span-2">
                            <label class="flex items-center text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">
                                <i class="fas fa-clock mr-2 text-blue-500"></i> Date et heure du rendez-vous
                            </label>
                            <input type="datetime-local" 
                                   name="date_visite" 
                                   value="{{ $visite->date_visite->format('Y-m-d\\TH:i') }}" 
                                   class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-slate-700 font-bold focus:ring-2 focus:ring-blue-500/20 transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="flex items-center text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">
                            <i class="fas fa-tasks mr-2 text-blue-500"></i> État de la visite
                        </label>
                        <div class="grid grid-cols-3 gap-3">
                            @foreach(['planifiée', 'effectuée', 'annulée'] as $status)
                                <label class="relative flex flex-col items-center justify-center p-4 rounded-2xl border-2 cursor-pointer transition-all hover:bg-slate-50 border-slate-50 text-slate-400">
                                    <input type="radio" name="statut" value="{{ $status }}" class="peer absolute opacity-0 w-0 h-0" {{ $visite->statut === $status ? 'checked' : '' }}>
                                    <span class="text-[10px] font-black uppercase tracking-tighter pointer-events-none peer-checked:text-blue-600">{{ $status }}</span>
                                    <span class="absolute inset-0 pointer-events-none peer-checked:border-blue-600 peer-checked:bg-blue-50/50 peer-checked:text-blue-600 rounded-2xl border-2 border-transparent transition-all"></span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="flex items-center text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">
                            <i class="fas fa-comment-alt mr-2 text-blue-500"></i> Notes & Remarques
                        </label>
                        <textarea name="remarques" 
                                  placeholder="Observations de l'agent ou du client..." 
                                  class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-slate-700 font-medium focus:ring-2 focus:ring-blue-500/20 transition-all min-h-[120px]" 
                                  rows="4">{{ $visite->remarques }}</textarea>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full bg-blue-600 text-white font-black py-5 rounded-2xl shadow-xl shadow-blue-200 hover:bg-slate-900 hover:shadow-none transition-all flex items-center justify-center gap-3">
                            <i class="fas fa-save"></i>
                            Mettre à jour le dossier
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection