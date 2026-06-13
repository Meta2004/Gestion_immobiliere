@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50/50 py-16">
    <div class="container mx-auto px-6 max-w-6xl">
        <div class="bg-white rounded-[3rem] shadow-sm border border-slate-100 overflow-hidden flex flex-col lg:flex-row">
            
            <div class="lg:w-1/3 bg-slate-900 p-12 text-white flex flex-col justify-between">
                <div>
                    <h2 class="text-3xl font-black italic mb-6">Parlons de votre <span class="text-blue-500">projet</span>.</h2>
                    <p class="text-slate-400 font-medium mb-12">Nos experts sont disponibles pour vous accompagner dans votre recherche immobilière.</p>
                    
                    <div class="space-y-8">
                        <div class="flex items-center gap-6">
                            <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center text-blue-500">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <span class="font-bold">+221 77 123 45 67</span>
                        </div>
                        <div class="flex items-center gap-6">
                            <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center text-blue-500">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <span class="font-bold">contact@immogestion.sn</span>
                        </div>
                    </div>
                </div>

                <div class="mt-12">
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mb-4">Suivez-nous</p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center hover:bg-blue-600 transition"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center hover:bg-blue-600 transition"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>

            <div class="lg:w-2/3 p-12">
                <h3 class="text-2xl font-black text-slate-900 mb-8 tracking-tight">Envoyez-nous un message</h3>
                <form action="#" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-xs font-black uppercase text-slate-400 ml-1">Nom complet</label>
                        <input type="text" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-blue-500/20 font-bold" placeholder="Ex: Kane Mouhamed">
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-black uppercase text-slate-400 ml-1">Email</label>
                        <input type="email" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-blue-500/20 font-bold" placeholder="kane@mail.com">
                    </div>
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-xs font-black uppercase text-slate-400 ml-1">Votre message</label>
                        <textarea rows="5" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-blue-500/20 font-bold" placeholder="Dites-nous ce que vous recherchez..."></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <button type="submit" class="w-full py-5 bg-blue-600 text-white font-black rounded-2xl shadow-xl shadow-blue-100 hover:bg-slate-900 transition-all">
                            Envoyer le message
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection