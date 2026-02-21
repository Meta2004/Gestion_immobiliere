@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50/50 py-12">
    <div class="container mx-auto px-6 max-w-4xl">
        
        <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h2 class="text-4xl font-black text-slate-900 tracking-tight italic">Mon <span class="text-blue-600">Agenda</span></h2>
                <p class="text-slate-500 font-medium mt-2">Suivez vos rendez-vous et vos visites immobilières.</p>
            </div>
            <div class="inline-flex p-1 bg-white rounded-2xl shadow-sm border border-slate-100">
                <button class="px-6 py-2 bg-slate-900 text-white rounded-xl text-sm font-bold shadow-lg">Toutes</button>
                <button class="px-6 py-2 text-slate-400 text-sm font-bold hover:text-blue-600">À venir</button>
            </div>
        </div>

        <div class="space-y-6">
            @if($visites->isEmpty())
                <div class="bg-white rounded-[2.5rem] p-16 text-center border border-slate-100 shadow-sm">
                    <div class="w-20 h-20 bg-blue-50 text-blue-500 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl">
                        <i class="far fa-calendar-alt"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Aucune visite programmée</h3>
                    <p class="text-slate-500 mb-8 max-w-xs mx-auto">Parcourez nos biens et demandez une visite pour commencer votre projet.</p>
                </div>
            @else
                @foreach($visites as $v)
                    <div class="group bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-xl hover:scale-[1.01] transition-all duration-300">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                            
                            <div class="flex items-center gap-5">
                                <div class="relative h-20 w-20 flex-shrink-0">
                                    <img src="{{ asset('storage/'.$v->bien->image) }}" class="h-full w-full object-cover rounded-2xl shadow-inner" alt="">
                                    <div class="absolute -top-2 -left-2 h-6 w-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-[10px] border-2 border-white">
                                        <i class="fas fa-home"></i>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="text-xl font-black text-slate-900 group-hover:text-blue-600 transition-colors">
                                        {{ $v->bien->titre ?? 'Bien non défini' }}
                                    </h4>
                                    <div class="flex flex-wrap gap-y-2 gap-x-4 mt-2">
                                        <span class="flex items-center text-sm font-bold text-slate-400">
                                            <i class="far fa-calendar-check mr-2 text-blue-500"></i>
                                            {{ optional($v->date_visite)->format('d M Y') }}
                                        </span>
                                        <span class="flex items-center text-sm font-bold text-slate-400">
                                            <i class="far fa-clock mr-2 text-blue-500"></i>
                                            {{ optional($v->date_visite)->format('H:i') }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between md:justify-end gap-6 border-t md:border-t-0 pt-4 md:pt-0">
                                <div class="flex flex-col items-end">
                                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-300 mb-1">Statut</span>
                                    @php
                                        $colors = [
                                            'planifiée' => 'bg-blue-50 text-blue-600',
                                            'effectuée' => 'bg-emerald-50 text-emerald-600',
                                            'annulée'   => 'bg-red-50 text-red-600'
                                        ];
                                        $color = $colors[strtolower($v->statut)] ?? 'bg-slate-50 text-slate-500';
                                    @endphp
                                    <span class="px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-tighter {{ $color }}">
                                        {{ $v->statut }}
                                    </span>
                                </div>
                                
                                <a href="{{ route('client.visites.show', $v) }}" class="w-12 h-12 bg-slate-900 text-white rounded-2xl flex items-center justify-center hover:bg-blue-600 transition-all shadow-lg shadow-slate-200">
                                    <i class="fas fa-chevron-right text-sm"></i>
                                </a>
                            </div>

                        </div>
                    </div>
                @endforeach
                
                <div class="mt-10">
                    {{ $visites->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection