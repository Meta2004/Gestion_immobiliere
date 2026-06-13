@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50/50 py-12">
    <div class="container mx-auto px-6 max-w-5xl">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-12 gap-6">
            <div>
                <h2 class="text-4xl font-black text-slate-900 tracking-tight italic">Mes <span class="text-blue-600">Acquisitions</span></h2>
                <p class="text-slate-500 font-medium mt-2">Historique de vos investissements et propriétés.</p>
            </div>
            
            @if(!$transactions->isEmpty())
            <div class="flex gap-4">
                <div class="bg-white p-4 rounded-3xl shadow-sm border border-slate-100 flex items-center gap-4">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-xl">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black uppercase text-slate-400 leading-none">Investi total</p>
                        <p class="text-lg font-black text-slate-900">{{ number_format($transactions->sum('montant'), 0, ',', ' ') }} <span class="text-xs">FCFA</span></p>
                    </div>
                </div>
            </div>
            @endif
        </div>

        @if($transactions->isEmpty())
            <div class="bg-white rounded-[3rem] p-20 text-center shadow-sm border border-slate-100">
                <div class="w-24 h-24 bg-slate-50 text-slate-200 rounded-full flex items-center justify-center mx-auto mb-6 text-4xl">
                    <i class="fas fa-key"></i>
                </div>
                <h3 class="text-2xl font-black text-slate-900 mb-2">Aucune acquisition</h3>
                <p class="text-slate-500 max-w-sm mx-auto mb-8 font-medium">Vos futurs biens immobiliers apparaîtront ici une fois la transaction finalisée.</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-6">
                @foreach($transactions as $transaction)
                    <div class="group bg-white rounded-[2.5rem] p-2 border border-slate-100 shadow-sm hover:shadow-xl hover:scale-[1.01] transition-all duration-500">
                        <div class="flex flex-col lg:flex-row lg:items-center gap-6 p-4">
                            
                            <div class="relative w-full lg:w-48 h-32 flex-shrink-0 overflow-hidden rounded-[1.5rem]">
                                <img src="{{ $transaction->bien && $transaction->bien->image ? asset('storage/'.$transaction->bien->image) : 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=300' }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent"></div>
                                <span class="absolute bottom-3 left-3 px-3 py-1 bg-white/20 backdrop-blur-md text-white text-[10px] font-black uppercase rounded-lg border border-white/30">
                                    {{ $transaction->type }}
                                </span>
                            </div>

                            <div class="flex-grow">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <h3 class="text-xl font-black text-slate-900 group-hover:text-blue-600 transition-colors">
                                            {{ $transaction->bien->titre ?? 'Bien archivé' }}
                                        </h3>
                                        <p class="text-sm text-slate-400 font-medium flex items-center mt-1">
                                            <i class="fas fa-map-marker-alt text-blue-500 mr-2"></i>
                                            {{ $transaction->bien->localisation ?? 'Localisation inconnue' }}
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-[10px] font-black uppercase text-slate-300">Date d'achat</p>
                                        <p class="text-sm font-bold text-slate-700">{{ $transaction->date_transaction->format('d M Y') }}</p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between mt-6">
                                    <div class="flex items-baseline gap-2">
                                        <span class="text-2xl font-black text-slate-900">{{ number_format($transaction->montant, 0, ',', ' ') }}</span>
                                        <span class="text-blue-600 font-bold text-xs uppercase italic">FCFA</span>
                                    </div>

                                    <div class="flex gap-2">
                                        @if($transaction->bien)
                                            <a href="{{ route('biens.show', $transaction->bien) }}" class="flex items-center justify-center w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('transactions.facture', $transaction) }}" target="_blank" class="flex items-center justify-center w-12 h-12 rounded-2xl bg-slate-50 text-slate-400 hover:bg-slate-900 hover:text-white transition-all shadow-sm" title="Télécharger / Imprimer la facture">
                                            <i class="fas fa-file-invoice"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection