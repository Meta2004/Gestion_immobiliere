<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-12">
        <div class="max-w-4xl mx-auto px-6">
            
            <div class="flex items-center justify-between mb-8">
                <a href="{{ route('admin.transactions.index') }}" class="flex items-center gap-2 text-sm font-black text-slate-400 hover:text-blue-600 transition-all uppercase tracking-widest">
                    <i class="fas fa-chevron-left"></i>
                    Retour au registre
                </a>
                
                <a href="{{ route('transactions.facture', $transaction) }}" target="_blank" class="flex items-center gap-2 px-5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-black uppercase tracking-widest text-slate-600 hover:bg-slate-50 transition-all shadow-sm">
                    <i class="fas fa-file-invoice"></i> Voir / Imprimer la Facture
                </a>
            </div>

            <div class="bg-white rounded-[3rem] shadow-xl shadow-slate-200/50 overflow-hidden border border-slate-100">
                
                <div class="bg-slate-900 p-10 text-white relative overflow-hidden">
                    <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                        <div>
                            <div class="flex items-center gap-3 mb-2">
                                <span class="px-3 py-1 bg-emerald-500 rounded-lg text-[10px] font-black uppercase tracking-[0.2em]">Transaction Confirmée</span>
                                <span class="text-slate-400 text-xs font-bold">#TX-{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <h2 class="text-3xl font-black tracking-tight">Détails du <span class="text-blue-400 text-italic">Paiement</span></h2>
                        </div>
                        <div class="text-left md:text-right">
                            <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Montant Total</p>
                            <p class="text-4xl font-black text-white italic">
                                {{ number_format($transaction->montant, 0, ',', ' ') }} <span class="text-lg text-blue-400">FCFA</span>
                            </p>
                        </div>
                    </div>
                    <div class="absolute -right-10 -bottom-10 opacity-10">
                        <i class="fas fa-file-invoice-dollar text-[150px]"></i>
                    </div>
                </div>

                <div class="p-10">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                        
                        <div class="space-y-6">
                            <h3 class="text-xs font-black uppercase text-blue-600 tracking-[0.2em] flex items-center gap-2">
                                <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                                Objet de la transaction
                            </h3>
                            <div class="bg-slate-50 rounded-[2rem] p-6 border border-slate-100">
                                <p class="text-[10px] font-black uppercase text-slate-400 mb-1 italic">Désignation du bien</p>
                                <p class="text-xl font-black text-slate-800 leading-tight mb-4">{{ optional($transaction->bien)->titre }}</p>
                                
                                <div class="flex items-center gap-4">
                                    <div class="px-4 py-2 bg-white rounded-xl border border-slate-200">
                                        <p class="text-[9px] font-black text-slate-400 uppercase">Type</p>
                                        <p class="text-sm font-black text-blue-600 capitalize">{{ $transaction->type }}</p>
                                    </div>
                                    <div class="px-4 py-2 bg-white rounded-xl border border-slate-200">
                                        <p class="text-[9px] font-black text-slate-400 uppercase">Date</p>
                                        <p class="text-sm font-black text-slate-700">{{ $transaction->date_transaction->format('d/m/Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <h3 class="text-xs font-black uppercase text-blue-600 tracking-[0.2em] flex items-center gap-2">
                                <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                                Parties Prenantes
                            </h3>
                            <div class="space-y-4">
                                <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-2xl border border-slate-100">
                                    <div class="h-10 w-10 bg-white rounded-xl flex items-center justify-center shadow-sm">
                                        <i class="fas fa-user text-slate-400"></i>
                                    </div>
                                    <div>
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-tighter italic">Acheteur / Locataire</p>
                                        <p class="text-sm font-black text-slate-800">{{ optional($transaction->client)->name }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-2xl border border-slate-100">
                                    <div class="h-10 w-10 bg-white rounded-xl flex items-center justify-center shadow-sm">
                                        <i class="fas fa-user-tie text-blue-500"></i>
                                    </div>
                                    <div>
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-tighter italic">Agent Responsable</p>
                                        <p class="text-sm font-black text-slate-800">{{ optional($transaction->agent)->name }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-12 pt-8 border-t border-slate-100 flex flex-col md:flex-row justify-between items-center gap-4">
                        <div class="flex items-center gap-2 text-slate-400">
                            <i class="fas fa-shield-alt text-emerald-500"></i>
                            <span class="text-[10px] font-bold uppercase tracking-widest">Enregistrement certifié par le système</span>
                        </div>
                        <p class="text-[10px] font-medium text-slate-400 italic">
                            Saisie le {{ $transaction->date_transaction->format('d M Y à H:i') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Suppression de la possibilité d'annuler/supprimer la transaction -->
        </div>
    </div>
</x-app-layout>