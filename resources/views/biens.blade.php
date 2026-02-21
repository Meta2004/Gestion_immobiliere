@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-white py-12">
    <div class="container mx-auto px-6">
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-12 h-[500px]">
            <div class="md:col-span-2 h-full overflow-hidden rounded-[2.5rem]">
                <img src="{{ asset('storage/'.$bien->image) }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700" alt="Principal">
            </div>
            <div class="hidden md:grid md:col-span-2 grid-cols-2 gap-4">
                <div class="overflow-hidden rounded-[2rem] bg-slate-100">
                    <img src="https://images.unsplash.com/photo-1600566753190-17f0bb2a6c3e?auto=format&fit=crop&w=400" class="w-full h-full object-cover opacity-80 hover:opacity-100 transition">
                </div>
                <div class="overflow-hidden rounded-[2rem] bg-slate-100">
                    <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=400" class="w-full h-full object-cover opacity-80 hover:opacity-100 transition">
                </div>
                <div class="col-span-2 overflow-hidden rounded-[2rem] bg-slate-100 relative">
                    <img src="https://images.unsplash.com/photo-1600585154526-990dbee439bb?auto=format&fit=crop&w=800" class="w-full h-full object-cover opacity-80 hover:opacity-100 transition">
                    <div class="absolute inset-0 flex items-center justify-center bg-black/20 text-white font-black cursor-pointer">+ 12 Photos</div>
                </div>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-12">
            <div class="lg:w-2/3">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <span class="px-4 py-1.5 bg-blue-50 text-blue-600 rounded-full text-xs font-black uppercase tracking-tighter">Disponible</span>
                        <h2 class="text-4xl font-black text-slate-900 mt-4 tracking-tight">{{ $bien->titre }}</h2>
                        <p class="text-slate-400 font-medium flex items-center mt-2">
                            <i class="fas fa-map-marker-alt text-blue-500 mr-2"></i> {{ $bien->localisation }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-3xl font-black text-slate-900">{{ number_format($bien->prix, 0, ',', ' ') }} <span class="text-sm text-blue-600">FCFA</span></p>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-6 py-8 border-y border-slate-100 mb-8">
                    <div class="text-center">
                        <i class="fas fa-expand-arrows-alt text-blue-500 mb-2"></i>
                        <p class="text-xs font-bold text-slate-400 uppercase">Surface</p>
                        <p class="font-black text-slate-800">120 m²</p>
                    </div>
                    <div class="text-center">
                        <i class="fas fa-bed text-blue-500 mb-2"></i>
                        <p class="text-xs font-bold text-slate-400 uppercase">Chambres</p>
                        <p class="font-black text-slate-800">04</p>
                    </div>
                    <div class="text-center">
                        <i class="fas fa-bath text-blue-500 mb-2"></i>
                        <p class="text-xs font-bold text-slate-400 uppercase">Salles de bain</p>
                        <p class="font-black text-slate-800">02</p>
                    </div>
                </div>

                <h4 class="text-xl font-black text-slate-900 mb-4 tracking-tight">Description</h4>
                <p class="text-slate-600 leading-relaxed text-lg mb-8 italic">"{{ $bien->description }}"</p>
            </div>

            <div class="lg:w-1/3">
                <div class="sticky top-32 bg-slate-900 rounded-[2.5rem] p-8 text-white shadow-2xl shadow-blue-200">
                    <h5 class="text-xl font-black mb-6">Intéressé par ce bien ?</h5>
                    <form action="{{ route('client.demande.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="bien_id" value="{{ $bien->id }}">
                        <button type="submit" class="w-full py-5 bg-blue-600 hover:bg-white hover:text-blue-600 text-white rounded-2xl font-black transition-all shadow-lg">
                            Demander une visite
                        </button>
                    </form>
                    <p class="text-center text-slate-400 text-xs mt-6">Aucun frais d'agence avant la signature.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection