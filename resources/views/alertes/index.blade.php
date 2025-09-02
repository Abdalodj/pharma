@extends('layouts.app')

@section('title', 'Dashboard des Alertes')

@section('content')
<div class="container mx-auto px-4 py-6" x-data="alerteDashboard()">
    <!-- Header avec actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">🚨 Dashboard des Alertes</h1>
            <p class="text-gray-600">Surveillance et gestion des alertes en temps réel</p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 mt-4 sm:mt-0">
            <!-- Bouton génération manuelle -->
            <button @click="genererAlertes()"
                    :disabled="loading"
                    class="flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 disabled:opacity-50">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                <span x-text="loading ? 'Génération...' : 'Régénérer'"></span>
            </button>

            <!-- Bouton export -->
            <a href="{{ route('alertes.export') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}"
               class="flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Export CSV
            </a>
        </div>
    </div>

    <!-- Cards de statistiques -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total alertes actives -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-600 text-sm font-medium">Total Alertes</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $statistiques['total_actives'] }}</p>
                </div>
                <div class="text-blue-500">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Alertes critiques -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-600 text-sm font-medium">Critiques</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $statistiques['par_urgence']['critical'] ?? 0 }}</p>
                </div>
                <div class="text-red-500">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Péremptions proches -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-600 text-sm font-medium">Péremptions</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $statistiques['par_type']['peremption'] ?? 0 }}</p>
                </div>
                <div class="text-orange-500">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Stock bas -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-600 text-sm font-medium">Stock Bas</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $statistiques['par_type']['stock_bas'] ?? 0 }}</p>
                </div>
                <div class="text-yellow-500">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 7h-3V6a4 4 0 0 0-8 0v1H5a1 1 0 0 0-1 1v11a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V8a1 1 0 0 0-1-1zM10 6a2 2 0 0 1 4 0v1h-4V6zm8 15a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V9h2v1a1 1 0 0 0 2 0V9h4v1a1 1 0 0 0 2 0V9h2v12z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">🔍 Filtres</h3>

        <form method="GET" action="{{ route('alertes.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Recherche -->
            <div class="md:col-span-2">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Recherche</label>
                <input type="text"
                       name="search"
                       id="search"
                       value="{{ $filtres['search'] }}"
                       placeholder="Rechercher dans les alertes..."
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500">
            </div>

            <!-- Filtre par type -->
            <div>
                <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Type d'alerte</label>
                <select name="type" id="type" class="w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                    <option value="">Tous les types</option>
                    <option value="peremption" {{ $filtres['type'] === 'peremption' ? 'selected' : '' }}>📅 Péremption</option>
                    <option value="stock_bas" {{ $filtres['type'] === 'stock_bas' ? 'selected' : '' }}>📦 Stock bas</option>
                    <option value="produit_expire" {{ $filtres['type'] === 'produit_expire' ? 'selected' : '' }}>💀 Produit expiré</option>
                    <option value="lot_quarantaine" {{ $filtres['type'] === 'lot_quarantaine' ? 'selected' : '' }}>🚫 Quarantaine</option>
                </select>
            </div>

            <!-- Filtre par urgence -->
            <div>
                <label for="urgence" class="block text-sm font-medium text-gray-700 mb-1">Niveau d'urgence</label>
                <select name="urgence" id="urgence" class="w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                    <option value="">Tous les niveaux</option>
                    <option value="critical" {{ $filtres['urgence'] === 'critical' ? 'selected' : '' }}>🔴 Critique</option>
                    <option value="danger" {{ $filtres['urgence'] === 'danger' ? 'selected' : '' }}>🟠 Urgent</option>
                    <option value="warning" {{ $filtres['urgence'] === 'warning' ? 'selected' : '' }}>🟡 Attention</option>
                    <option value="info" {{ $filtres['urgence'] === 'info' ? 'selected' : '' }}>🔵 Information</option>
                </select>
            </div>

            <!-- Boutons d'action -->
            <div class="md:col-span-4 flex gap-3">
                <button type="submit" class="flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    Filtrer
                </button>

                <a href="{{ route('alertes.index') }}" class="flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <!-- Actions en lot -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6" x-show="selectedAlertes.length > 0" x-transition>
        <div class="flex items-center justify-between">
            <span class="text-sm text-gray-600">
                <span x-text="selectedAlertes.length"></span> alerte(s) sélectionnée(s)
            </span>
            <div class="flex gap-2">
                <button @click="actionBatch('traiter')"
                        class="px-3 py-1 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                    Traiter
                </button>
                <button @click="actionBatch('ignorer')"
                        class="px-3 py-1 bg-gray-600 text-white text-sm rounded hover:bg-gray-700">
                    Ignorer
                </button>
                <button @click="selectedAlertes = []"
                        class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700">
                    Annuler
                </button>
            </div>
        </div>
    </div>

    <!-- Liste des alertes -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">📋 Alertes Actives ({{ $alertes->total() }})</h3>
        </div>

        @if($alertes->count() > 0)
            <!-- Table des alertes -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left">
                                <input type="checkbox" @change="toggleAll($event.target.checked)" class="rounded border-gray-300">
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urgence</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alerte</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit/Lot</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Échéance</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Créée</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($alertes as $alerte)
                            <tr class="hover:bg-gray-50 {{ $alerte->niveau_urgence === 'critical' ? 'bg-red-50' : '' }}"
                                x-data="{ alerte: {{ $alerte->toJson() }} }">
                                <td class="px-6 py-4">
                                    <input type="checkbox"
                                           :value="alerte.id"
                                           @change="toggleAlerte(alerte.id, $event.target.checked)"
                                           class="rounded border-gray-300">
                                </td>

                                <!-- Type -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-lg">{{ $alerte->icone_type }}</span>
                                    <span class="ml-2 text-sm text-gray-900 capitalize">
                                        {{ str_replace('_', ' ', $alerte->type_alerte) }}
                                    </span>
                                </td>

                                <!-- Urgence -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $alerte->classe_urgence }}">
                                        {{ $alerte->libelle_urgence }}
                                    </span>
                                </td>

                                <!-- Message -->
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $alerte->titre }}</div>
                                    <div class="text-sm text-gray-500 truncate max-w-md">{{ Str::limit($alerte->message, 100) }}</div>
                                </td>

                                <!-- Produit/Lot -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    @if($alerte->produit)
                                        <div class="font-medium text-gray-900">{{ $alerte->produit->nom }}</div>
                                    @elseif($alerte->lot)
                                        <div class="font-medium text-gray-900">{{ $alerte->lot->produit->nom }}</div>
                                    @endif

                                    @if($alerte->lot)
                                        <div class="text-gray-500">Lot: {{ $alerte->lot->numero_lot }}</div>
                                    @endif
                                </td>

                                <!-- Échéance -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    @if($alerte->date_echeance)
                                        <div class="text-gray-900">{{ $alerte->date_echeance->format('d/m/Y') }}</div>
                                        @if($alerte->jours_restants !== null)
                                            <div class="text-gray-500">
                                                {{ $alerte->jours_restants >= 0 ? 'J-' . $alerte->jours_restants : 'Expiré depuis ' . abs($alerte->jours_restants) . 'j' }}
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                <!-- Date création -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div>{{ $alerte->created_at->format('d/m/Y') }}</div>
                                    <div>{{ $alerte->created_at->format('H:i') }}</div>
                                    @if($alerte->est_recente)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                            Nouveau
                                        </span>
                                    @endif
                                </td>

                                <!-- Actions -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('alertes.show', $alerte) }}"
                                           class="text-purple-600 hover:text-purple-900" title="Voir détails">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </a>

                                        <button @click="traiterAlerte(alerte.id, $event.target)"
                                                class="text-green-600 hover:text-green-900" title="Marquer comme traitée">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </button>

                                        <button @click="ignorerAlerte(alerte.id, $event.target)"
                                                class="text-gray-600 hover:text-gray-900" title="Ignorer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $alertes->links() }}
            </div>
        @else
            <!-- État vide -->
            <div class="p-12 text-center">
                <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">Aucune alerte active</h3>
                <p class="mt-2 text-gray-500">
                    @if(array_filter($filtres))
                        Aucune alerte ne correspond aux filtres sélectionnés.
                    @else
                        Félicitations ! Aucune alerte n'a été détectée.
                    @endif
                </p>
                @if(array_filter($filtres))
                    <a href="{{ route('alertes.index') }}"
                       class="mt-4 inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700">
                        Voir toutes les alertes
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function alerteDashboard() {
    return {
        loading: false,
        selectedAlertes: [],

        toggleAll(checked) {
            const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
            this.selectedAlertes = checked ? Array.from(checkboxes).map(cb => parseInt(cb.value)) : [];
            checkboxes.forEach(cb => cb.checked = checked);
        },

        toggleAlerte(alerteId, checked) {
            if (checked) {
                this.selectedAlertes.push(alerteId);
            } else {
                this.selectedAlertes = this.selectedAlertes.filter(id => id !== alerteId);
            }
        },

        async genererAlertes() {
            this.loading = true;
            try {
                const response = await fetch('{{ route("alertes.generer") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    }
                });

                const data = await response.json();

                if (data.success) {
                    this.showNotification('Alertes générées avec succès', 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    this.showNotification(data.message || 'Erreur lors de la génération', 'error');
                }
            } catch (error) {
                this.showNotification('Erreur de connexion', 'error');
            } finally {
                this.loading = false;
            }
        },

        async traiterAlerte(alerteId, button) {
            button.disabled = true;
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
                    this.showNotification('Alerte traitée', 'success');
                    button.closest('tr').style.opacity = '0.5';
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    this.showNotification(data.message || 'Erreur', 'error');
                }
            } catch (error) {
                this.showNotification('Erreur de connexion', 'error');
            } finally {
                button.disabled = false;
            }
        },

        async ignorerAlerte(alerteId, button) {
            button.disabled = true;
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
                    button.closest('tr').style.opacity = '0.5';
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    this.showNotification(data.message || 'Erreur', 'error');
                }
            } catch (error) {
                this.showNotification('Erreur de connexion', 'error');
            } finally {
                button.disabled = false;
            }
        },

        async actionBatch(action) {
            if (this.selectedAlertes.length === 0) return;

            this.loading = true;
            try {
                const response = await fetch('{{ route("alertes.batch") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        alertes: this.selectedAlertes,
                        action: action
                    })
                });

                const data = await response.json();

                if (data.success) {
                    this.showNotification(data.message, 'success');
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
            // Simple notification - could be enhanced with a proper notification system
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
