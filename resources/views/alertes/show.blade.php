@extends('layouts.app')

@section('title', 'Détail de l\'alerte')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Breadcrumb -->
    <nav class="flex mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-purple-600">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                    </svg>
                    Dashboard
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <a href="{{ route('alertes.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-purple-600 md:ml-2">Alertes</a>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Détail alerte #{{ $alerte->id }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Informations principales -->
        <div class="lg:col-span-2">
            <!-- Header de l'alerte -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center">
                        <span class="text-3xl mr-3">{{ $alerte->icone_type }}</span>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">{{ $alerte->titre }}</h1>
                            <p class="text-gray-600">Alerte #{{ $alerte->id }}</p>
                        </div>
                    </div>

                    <!-- Badge de niveau d'urgence -->
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $alerte->classe_urgence }}">
                        {{ $alerte->libelle_urgence }}
                    </span>
                </div>

                <!-- Message détaillé -->
                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">📋 Message</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $alerte->message }}</p>
                </div>

                <!-- Métadonnées -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type d'alerte</label>
                        <p class="text-gray-900 capitalize">{{ str_replace('_', ' ', $alerte->type_alerte) }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $alerte->statut === 'active' ? 'bg-green-100 text-green-800' :
                               ($alerte->statut === 'traitee' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                            {{ ucfirst($alerte->statut) }}
                        </span>
                    </div>

                    @if($alerte->date_echeance)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date d'échéance</label>
                            <p class="text-gray-900">{{ $alerte->date_echeance->format('d/m/Y') }}</p>
                        </div>

                        @if($alerte->jours_restants !== null)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jours restants</label>
                                <p class="text-gray-900">
                                    @if($alerte->jours_restants >= 0)
                                        <span class="text-orange-600 font-semibold">J-{{ $alerte->jours_restants }}</span>
                                    @else
                                        <span class="text-red-600 font-semibold">Expiré depuis {{ abs($alerte->jours_restants) }} jour(s)</span>
                                    @endif
                                </p>
                            </div>
                        @endif
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Créée le</label>
                        <p class="text-gray-900">{{ $alerte->created_at->format('d/m/Y à H:i') }}</p>
                        @if($alerte->est_recente)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 mt-1">
                                Nouvelle
                            </span>
                        @endif
                    </div>

                    @if($alerte->date_traitement)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Traitée le</label>
                            <p class="text-gray-900">{{ $alerte->date_traitement->format('d/m/Y à H:i') }}</p>
                            @if($alerte->traitePar)
                                <p class="text-sm text-gray-600">Par: {{ $alerte->traitePar->name }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- Informations produit/lot -->
            @if($alerte->produit || $alerte->lot)
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">🏷️ Informations du produit</h3>

                    @php
                        $produit = $alerte->produit ?: $alerte->lot->produit;
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nom du produit</label>
                            <p class="text-gray-900 font-medium">{{ $produit->nom }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Code produit</label>
                            <p class="text-gray-900">{{ $produit->code_produit }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                            <p class="text-gray-900">{{ $produit->category->nom ?? 'Non définie' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Seuil minimum</label>
                            <p class="text-gray-900">{{ $produit->seuil_minimum }} unités</p>
                        </div>

                        @if($alerte->lot)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Numéro de lot</label>
                                <p class="text-gray-900 font-medium">{{ $alerte->lot->numero_lot }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Statut du lot</label>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $alerte->lot->statut === 'valide' ? 'bg-green-100 text-green-800' :
                                       ($alerte->lot->statut === 'quarantaine' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($alerte->lot->statut) }}
                                </span>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Quantité actuelle</label>
                                <p class="text-gray-900">{{ $alerte->lot->quantite_actuelle }} unités</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date de péremption</label>
                                <p class="text-gray-900">{{ $alerte->lot->date_peremption->format('d/m/Y') }}</p>
                                @php
                                    $joursRestants = \Carbon\Carbon::now()->diffInDays($alerte->lot->date_peremption, false);
                                @endphp
                                @if($joursRestants <= 30)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                        {{ $joursRestants <= 0 ? 'bg-red-100 text-red-800' : 'bg-orange-100 text-orange-800' }} mt-1">
                                        {{ $joursRestants <= 0 ? 'EXPIRÉ' : 'J-' . $joursRestants }}
                                    </span>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Actions rapides -->
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('produits.show', $produit) }}"
                           class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            Voir le produit
                        </a>

                        @if($alerte->lot)
                            <a href="{{ route('lots.show', $alerte->lot) }}"
                               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                Voir le lot
                            </a>

                            <a href="{{ route('mouvements.par-lot', $alerte->lot) }}"
                               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                Historique du lot
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <!-- Actions et informations secondaires -->
        <div>
            <!-- Actions -->
            @if($alerte->statut === 'active')
                <div class="bg-white rounded-lg shadow-md p-6 mb-6" x-data="alerteActions()">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">⚡ Actions</h3>

                    <div class="space-y-3">
                        <button @click="traiterAlerte({{ $alerte->id }})"
                                :disabled="loading"
                                class="w-full flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 disabled:opacity-50">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span x-text="loading ? 'Traitement...' : 'Marquer comme traitée'"></span>
                        </button>

                        <button @click="ignorerAlerte({{ $alerte->id }})"
                                :disabled="loading"
                                class="w-full flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            <span x-text="loading ? 'Traitement...' : 'Ignorer l\'alerte'"></span>
                        </button>
                    </div>

                    <!-- Note d'information -->
                    <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                        <p class="text-sm text-blue-800">
                            <strong>💡 Conseil:</strong>
                            @if($alerte->type_alerte === 'peremption')
                                Vérifiez les stocks et planifiez les ventes prioritaires pour ce lot.
                            @elseif($alerte->type_alerte === 'stock_bas')
                                Contactez le fournisseur pour réapprovisionner ce produit.
                            @elseif($alerte->type_alerte === 'produit_expire')
                                Mettez immédiatement ce lot en quarantaine et planifiez sa destruction.
                            @elseif($alerte->type_alerte === 'lot_quarantaine')
                                Vérifiez la qualité du lot et décidez de sa remise en circulation ou destruction.
                            @endif
                        </p>
                    </div>
                </div>
            @else
                <!-- Informations sur le traitement -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">✅ Alerte traitée</h3>

                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $alerte->statut === 'traitee' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $alerte->statut === 'traitee' ? 'Traitée' : 'Ignorée' }}
                            </span>
                        </div>

                        @if($alerte->date_traitement)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date de traitement</label>
                                <p class="text-gray-900">{{ $alerte->date_traitement->format('d/m/Y à H:i') }}</p>
                            </div>
                        @endif

                        @if($alerte->traitePar)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Traitée par</label>
                                <p class="text-gray-900">{{ $alerte->traitePar->name }}</p>
                            </div>
                        @endif

                        <!-- Option de réactivation pour la gérante -->
                        @if(auth()->user()->role === 'gerante')
                            <button @click="reactiverAlerte({{ $alerte->id }})"
                                    x-data="{ loading: false }"
                                    :disabled="loading"
                                    class="w-full flex items-center justify-center px-4 py-2 border border-orange-300 rounded-md shadow-sm text-sm font-medium text-orange-700 bg-orange-50 hover:bg-orange-100 disabled:opacity-50 mt-4">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                Réactiver l'alerte
                            </button>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Alertes similaires -->
            @php
                $alertesSimilaires = \App\Models\Alerte::where('id', '!=', $alerte->id)
                    ->where('type_alerte', $alerte->type_alerte)
                    ->where('statut', 'active')
                    ->when($alerte->produit_id, fn($q) => $q->where('produit_id', $alerte->produit_id))
                    ->limit(5)
                    ->get();
            @endphp

            @if($alertesSimilaires->count() > 0)
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">🔗 Alertes similaires</h3>

                    <div class="space-y-3">
                        @foreach($alertesSimilaires as $similaire)
                            <div class="p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900">{{ $similaire->icone_type }} {{ Str::limit($similaire->titre, 40) }}</p>
                                        <p class="text-xs text-gray-500 mt-1">{{ $similaire->created_at->format('d/m/Y') }}</p>
                                    </div>
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $similaire->classe_urgence }}">
                                        {{ $similaire->libelle_urgence }}
                                    </span>
                                </div>
                                <a href="{{ route('alertes.show', $similaire) }}"
                                   class="text-xs text-purple-600 hover:text-purple-800 mt-2 inline-block">
                                    Voir le détail →
                                </a>
                            </div>
                        @endforeach
                    </div>

                    <a href="{{ route('alertes.index', ['type' => $alerte->type_alerte]) }}"
                       class="block text-center text-sm text-purple-600 hover:text-purple-800 mt-4">
                        Voir toutes les alertes de ce type →
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
function alerteActions() {
    return {
        loading: false,

        async traiterAlerte(alerteId) {
            this.loading = true;
            try {
                const response = await fetch(`/alertes/${alerteId}/traiter`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    }
                });

                const data = await response.json();

                if (data.success) {
                    this.showNotification('Alerte traitée avec succès', 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    this.showNotification(data.message || 'Erreur lors du traitement', 'error');
                }
            } catch (error) {
                this.showNotification('Erreur de connexion', 'error');
            } finally {
                this.loading = false;
            }
        },

        async ignorerAlerte(alerteId) {
            this.loading = true;
            try {
                const response = await fetch(`/alertes/${alerteId}/ignorer`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    }
                });

                const data = await response.json();

                if (data.success) {
                    this.showNotification('Alerte ignorée', 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    this.showNotification(data.message || 'Erreur', 'error');
                }
            } catch (error) {
                this.showNotification('Erreur de connexion', 'error');
            } finally {
                this.loading = false;
            }
        },

        async reactiverAlerte(alerteId) {
            this.loading = true;
            try {
                const response = await fetch(`/alertes/${alerteId}/reactiver`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    }
                });

                const data = await response.json();

                if (data.success) {
                    this.showNotification('Alerte réactivée', 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    this.showNotification(data.message || 'Erreur', 'error');
                }
            } catch (error) {
                this.showNotification('Erreur de connexion', 'error');
            } finally {
                this.loading = false;
            }
        },

        showNotification(message, type = 'info') {
            const colors = {
                success: 'bg-green-500',
                error: 'bg-red-500',
                info: 'bg-blue-500'
            };

            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 ${colors[type]} text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-opacity duration-300`;
            notification.textContent = message;

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.opacity = '0';
                setTimeout(() => document.body.removeChild(notification), 300);
            }, 3000);
        }
    }
}
</script>
@endpush
@endsection
