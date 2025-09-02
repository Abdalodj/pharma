<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-8">

                    <!-- Section des Alertes -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Alerte de Stock Faible -->
                        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded-lg shadow">
                            <h4 class="font-bold text-lg mb-2">Alerte de Stock Faible</h4>
                            @if($produitsEnAlerteDeStock->isNotEmpty())
                                <ul class="list-disc pl-5 space-y-1 text-sm">
                                    @foreach($produitsEnAlerteDeStock as $produit)
                                        <li>
                                            <a href="{{ route('produits.show', $produit) }}" class="hover:underline font-semibold">{{ $produit->nom }}</a>:
                                            <span class="font-bold">{{ $produit->stock_actuel ?? 'N/A' }}</span> restant(s) (seuil: {{ $produit->seuil_minimum }}).
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-sm text-gray-600">Aucun produit en alerte de stock.</p>
                            @endif
                        </div>

                        <!-- Alerte de Péremption -->
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow">
                            <h4 class="font-bold text-lg mb-2">Alerte de Péremption Proche</h4>
                            @if($lotsEnAlerteDePeremption->isNotEmpty())
                                <ul class="list-disc pl-5 space-y-1 text-sm">
                                    @foreach($lotsEnAlerteDePeremption as $lot)
                                        <li>
                                            Lot <a href="{{ route('lots.show', $lot) }}" class="hover:underline font-semibold">#{{ $lot->numero_lot }}</a> ({{ $lot->produit->nom }}) expire le
                                            <span class="font-bold">{{ \Carbon\Carbon::parse($lot->date_peremption)->format('d/m/Y') }}</span>.
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-sm text-gray-600">Aucun lot n'approche de sa date d'expiration.</p>
                            @endif
                        </div>
                    </div>

                    <!-- Section des Statistiques -->
                    <div>
                        <h3 class="text-lg font-semibold border-b pb-2 mb-4">Statistiques Générales</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach($stats as $key => $value)
                                <div class="bg-white p-4 rounded-lg shadow text-center">
                                    @if($key === 'valeur_stock')
                                        <p class="text-2xl font-bold">{{ number_format($value, 0, ',', ' ') }} <span class="text-lg">FCFA</span></p>
                                    @else
                                        <p class="text-2xl font-bold">{{ $value }}</p>
                                    @endif
                                    <p class="text-gray-500 capitalize">{{ str_replace('_', ' ', $key) }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Section Activité Récente -->
                <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-semibold border-b pb-2 mb-4">Activité Récente</h3>
                        <div class="space-y-4">
                            @forelse($mouvementsDuJour as $mouvement)
                                <div class="flex items-center justify-between p-3 rounded-lg {{ $mouvement->type_mouvement === 'entree' ? 'bg-green-50' : 'bg-blue-50' }}">
                                    <div class="flex items-center space-x-3">
                                        <span class="p-2 rounded-full {{ $mouvement->type_mouvement === 'entree' ? 'bg-green-200 text-green-800' : 'bg-blue-200 text-blue-800' }}">
                                            @if($mouvement->type_mouvement === 'entree')
                                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                                            @else
                                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" /></svg>
                                            @endif
                                        </span>
                                        <div>
                                            <p class="font-semibold text-sm">{{ $mouvement->produit->nom ?? 'Produit inconnu' }}</p>
                                            <p class="text-xs text-gray-500">
                                                <span class="font-bold">{{ $mouvement->quantite }}</span> unités -
                                                {{ ucfirst($mouvement->type_mouvement) }} par {{ $mouvement->user->name ?? 'Utilisateur inconnu' }}
                                            </p>
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-500">{{ $mouvement->created_at->diffForHumans() }}</span>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">Aucune activité enregistrée aujourd'hui.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
