<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Gestion des Lots
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('receptions.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Nouvelle Réception
                </a>
                <a href="{{ route('lots.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Nouveau Lot
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Messages de session -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Statistiques rapides -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                    <span class="text-green-600 font-bold text-sm">✓</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-500">Lots valides</div>
                                <div class="text-2xl font-bold text-gray-900">{{ \App\Models\Lot::where('statut', 'valide')->count() }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                                    <span class="text-yellow-600 font-bold text-sm">⚠</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-500">Expiration proche</div>
                                <div class="text-2xl font-bold text-gray-900">{{ \App\Models\Lot::expirationProche(30)->count() }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                                    <span class="text-red-600 font-bold text-sm">✗</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-500">Lots expirés</div>
                                <div class="text-2xl font-bold text-gray-900">{{ \App\Models\Lot::expire()->count() }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <span class="text-blue-600 font-bold text-sm">📦</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-500">Total lots</div>
                                <div class="text-2xl font-bold text-gray-900">{{ \App\Models\Lot::count() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtres -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('lots.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <!-- Filtre par statut -->
                        <div>
                            <label for="statut" class="block text-sm font-medium text-gray-700">Statut</label>
                            <select name="statut" id="statut" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="">Tous les statuts</option>
                                <option value="valide" {{ request('statut') == 'valide' ? 'selected' : '' }}>Valide</option>
                                <option value="quarantaine" {{ request('statut') == 'quarantaine' ? 'selected' : '' }}>Quarantaine</option>
                                <option value="retourne" {{ request('statut') == 'retourne' ? 'selected' : '' }}>Retourné</option>
                                <option value="detruit" {{ request('statut') == 'detruit' ? 'selected' : '' }}>Détruit</option>
                            </select>
                        </div>

                        <!-- Filtre par expiration -->
                        <div>
                            <label for="expiration" class="block text-sm font-medium text-gray-700">Expiration</label>
                            <select name="expiration" id="expiration" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="">Toutes les dates</option>
                                <option value="expire" {{ request('expiration') == 'expire' ? 'selected' : '' }}>Expirés</option>
                                <option value="proche" {{ request('expiration') == 'proche' ? 'selected' : '' }}>Expiration proche (30j)</option>
                            </select>
                        </div>

                        <!-- Filtre par produit -->
                        <div>
                            <label for="produit" class="block text-sm font-medium text-gray-700">Produit</label>
                            <select name="produit" id="produit" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="">Tous les produits</option>
                                @foreach(\App\Models\Produit::orderBy('nom')->get() as $produit)
                                    <option value="{{ $produit->id }}" {{ request('produit') == $produit->id ? 'selected' : '' }}>
                                        {{ $produit->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Recherche par numéro de lot -->
                        <div>
                            <label for="search" class="block text-sm font-medium text-gray-700">Recherche</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}"
                                   placeholder="N° lot, fournisseur..."
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>

                        <!-- Boutons -->
                        <div class="flex items-end space-x-2">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                                Filtrer
                            </button>
                            <a href="{{ route('lots.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Reset
                            </a>
                        </div>
                    </form>

                    <!-- Indicateur de filtres actifs -->
                    @if(request()->hasAny(['statut', 'expiration', 'produit', 'search']))
                        <div class="mt-4 flex items-center text-sm text-gray-600">
                            <span class="mr-2">Filtres actifs:</span>
                            @if(request('statut'))
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs mr-2">
                                    Statut: {{ ucfirst(request('statut')) }}
                                </span>
                            @endif
                            @if(request('expiration'))
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs mr-2">
                                    Expiration: {{ request('expiration') == 'expire' ? 'Expirés' : 'Proche' }}
                                </span>
                            @endif
                            @if(request('produit'))
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs mr-2">
                                    Produit: {{ \App\Models\Produit::find(request('produit'))->nom ?? 'N/A' }}
                                </span>
                            @endif
                            @if(request('search'))
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs mr-2">
                                    Recherche: "{{ request('search') }}"
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tableau des lots -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- En-tête du tableau avec informations -->
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center space-x-4">
                            <h3 class="text-lg font-semibold">Liste des lots</h3>
                            <span class="text-sm text-gray-500">
                                {{ $lots->total() }} lot(s) trouvé(s)
                                @if($lots->hasPages())
                                    (Page {{ $lots->currentPage() }} sur {{ $lots->lastPage() }})
                                @endif
                            </span>
                        </div>

                        @if(Auth::user()->isGerante())
                            <div class="flex space-x-2">
                                <button type="button" onclick="exportLots()" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">
                                    📊 Exporter
                                </button>
                                <button type="button" onclick="toggleBulkActions()" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm">
                                    ✅ Actions groupées
                                </button>
                            </div>
                        @endif
                    </div>

                    <!-- Actions groupées (cachées par défaut) -->
                    @if(Auth::user()->isGerante())
                        <div id="bulk-actions" class="hidden mb-4 p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <label class="flex items-center">
                                        <input type="checkbox" id="select-all" class="rounded border-gray-300">
                                        <span class="ml-2 text-sm text-gray-700">Tout sélectionner</span>
                                    </label>
                                    <span id="selected-count" class="text-sm text-gray-500">0 sélectionné(s)</span>
                                </div>
                                <div class="flex space-x-2">
                                    <button type="button" onclick="bulkQuarantine()" class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1 rounded text-sm">
                                        Quarantaine groupée
                                    </button>
                                    <button type="button" onclick="bulkDelete()" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                                        Supprimer sélection
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-50">
                                <tr>
                                    @if(Auth::user()->isGerante())
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            <input type="checkbox" id="select-all-header" class="rounded border-gray-300">
                                        </th>
                                    @endif
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100"
                                        onclick="sortTable('numero_lot')">
                                        N° Lot
                                        @if(request('sort') == 'numero_lot')
                                            <span class="ml-1">{{ request('direction') == 'asc' ? '↑' : '↓' }}</span>
                                        @endif
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Produit
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Fournisseur
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100"
                                        onclick="sortTable('date_peremption')">
                                        Expiration
                                        @if(request('sort') == 'date_peremption')
                                            <span class="ml-1">{{ request('direction') == 'asc' ? '↑' : '↓' }}</span>
                                        @endif
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Stock
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100"
                                        onclick="sortTable('valeur_totale')">
                                        Valeur
                                        @if(request('sort') == 'valeur_totale')
                                            <span class="ml-1">{{ request('direction') == 'asc' ? '↑' : '↓' }}</span>
                                        @endif
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Statut
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($lots as $lot)
                                    <tr class="hover:bg-gray-50
                                        @if($lot->est_expire) bg-red-50 @elseif($lot->jours_restants <= 30) bg-yellow-50 @endif">
                                        @if(Auth::user()->isGerante())
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <input type="checkbox" class="lot-checkbox rounded border-gray-300" value="{{ $lot->id }}">
                                            </td>
                                        @endif
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <a href="{{ route('lots.show', $lot) }}" class="text-blue-600 hover:text-blue-900 hover:underline">
                                                {{ $lot->numero_lot }}
                                            </a>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $lot->produit->nom ?? 'N/A' }}</div>
                                            <div class="text-sm text-gray-500">{{ $lot->produit->code_produit ?? '' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $lot->fournisseur->nom ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <div class="@if($lot->est_expire) text-red-600 font-bold @elseif($lot->jours_restants <= 30) text-yellow-600 font-semibold @else text-gray-900 @endif">
                                                {{ $lot->date_peremption->format('d/m/Y') }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                @if($lot->est_expire)
                                                    Expiré
                                                @else
                                                    {{ $lot->jours_restants }} jours
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <div class="text-gray-900">{{ $lot->quantite_actuelle }} / {{ $lot->quantite_initiale }}</div>
                                            <div class="text-xs text-gray-500">{{ $lot->produit->unite_mesure ?? '' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ number_format($lot->valeur_totale, 2) }} €
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @switch($lot->statut)
                                                @case('valide')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                        Valide
                                                    </span>
                                                    @break
                                                @case('quarantaine')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                        Quarantaine
                                                    </span>
                                                    @break
                                                @case('retourne')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                        Retourné
                                                    </span>
                                                    @break
                                                @case('detruit')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                        Détruit
                                                    </span>
                                                    @break
                                            @endswitch
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('lots.show', $lot) }}" class="text-blue-600 hover:text-blue-900">
                                                    Voir
                                                </a>
                                                @if($lot->statut === 'valide')
                                                    <a href="{{ route('lots.edit', $lot) }}" class="text-indigo-600 hover:text-indigo-900">
                                                        Éditer
                                                    </a>
                                                    @if(Auth::user()->isGerante())
                                                        <form action="{{ route('lots.quarantaine', $lot) }}" method="POST" class="inline">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="text-yellow-600 hover:text-yellow-900"
                                                                    onclick="return confirm('Mettre ce lot en quarantaine ?')">
                                                                Quarantaine
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endif
                                                @if(Auth::user()->isGerante() && in_array($lot->statut, ['quarantaine', 'retourne']))
                                                    <form action="{{ route('lots.destroy', $lot) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900"
                                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce lot ?')">
                                                            Supprimer
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ Auth::user()->isGerante() ? '9' : '8' }}" class="px-6 py-4 text-center text-gray-500">
                                            <div class="py-8">
                                                <div class="text-gray-400 text-4xl mb-4">📦</div>
                                                <p class="text-lg text-gray-500 mb-2">Aucun lot trouvé</p>
                                                <p class="text-sm text-gray-400">
                                                    @if(request()->hasAny(['statut', 'expiration', 'produit', 'search']))
                                                        Essayez de modifier vos critères de recherche
                                                    @else
                                                        Commencez par créer votre premier lot
                                                    @endif
                                                </p>
                                                @if(!request()->hasAny(['statut', 'expiration', 'produit', 'search']))
                                                    <a href="{{ route('lots.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                                        Créer un lot
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $lots->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts JavaScript pour les fonctionnalités avancées -->
    <script>
        // Gestion des actions groupées
        function toggleBulkActions() {
            const bulkActions = document.getElementById('bulk-actions');
            bulkActions.classList.toggle('hidden');
        }

        // Sélection multiple
        document.addEventListener('DOMContentLoaded', function() {
            const selectAll = document.getElementById('select-all');
            const selectAllHeader = document.getElementById('select-all-header');
            const checkboxes = document.querySelectorAll('.lot-checkbox');
            const selectedCount = document.getElementById('selected-count');

            function updateSelectedCount() {
                const checked = document.querySelectorAll('.lot-checkbox:checked').length;
                if (selectedCount) {
                    selectedCount.textContent = checked + ' sélectionné(s)';
                }
            }

            if (selectAll) {
                selectAll.addEventListener('change', function() {
                    checkboxes.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                    if (selectAllHeader) selectAllHeader.checked = this.checked;
                    updateSelectedCount();
                });
            }

            if (selectAllHeader) {
                selectAllHeader.addEventListener('change', function() {
                    checkboxes.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                    if (selectAll) selectAll.checked = this.checked;
                    updateSelectedCount();
                });
            }

            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateSelectedCount);
            });
        });

        // Tri des colonnes
        function sortTable(column) {
            const url = new URL(window.location);
            const currentSort = url.searchParams.get('sort');
            const currentDirection = url.searchParams.get('direction');

            if (currentSort === column && currentDirection === 'asc') {
                url.searchParams.set('direction', 'desc');
            } else {
                url.searchParams.set('direction', 'asc');
            }

            url.searchParams.set('sort', column);
            window.location.href = url.toString();
        }

        // Export des données
        function exportLots() {
            const url = new URL('{{ route("lots.index") }}');
            url.searchParams.set('export', 'excel');

            // Conserver les filtres actuels
            const currentUrl = new URL(window.location);
            ['statut', 'expiration', 'produit', 'search'].forEach(param => {
                if (currentUrl.searchParams.get(param)) {
                    url.searchParams.set(param, currentUrl.searchParams.get(param));
                }
            });

            window.location.href = url.toString();
        }

        // Actions groupées
        function bulkQuarantine() {
            const selected = getSelectedLots();
            if (selected.length === 0) {
                alert('Veuillez sélectionner au moins un lot');
                return;
            }

            if (confirm(`Mettre ${selected.length} lot(s) en quarantaine ?`)) {
                // Implémentation à faire côté serveur
                console.log('Quarantaine groupée:', selected);
            }
        }

        function bulkDelete() {
            const selected = getSelectedLots();
            if (selected.length === 0) {
                alert('Veuillez sélectionner au moins un lot');
                return;
            }

            if (confirm(`Supprimer ${selected.length} lot(s) sélectionné(s) ? Cette action est irréversible.`)) {
                // Implémentation à faire côté serveur
                console.log('Suppression groupée:', selected);
            }
        }

        function getSelectedLots() {
            return Array.from(document.querySelectorAll('.lot-checkbox:checked')).map(cb => cb.value);
        }

        // Recherche en temps réel (optionnel)
        let searchTimeout;
        const searchInput = document.getElementById('search');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    // Auto-submit après 500ms de pause
                    if (this.value.length >= 3 || this.value.length === 0) {
                        this.form.submit();
                    }
                }, 500);
            });
        }

        // Tooltips pour les statuts
        document.addEventListener('DOMContentLoaded', function() {
            const statusElements = document.querySelectorAll('[data-tooltip]');
            statusElements.forEach(element => {
                element.addEventListener('mouseenter', showTooltip);
                element.addEventListener('mouseleave', hideTooltip);
            });
        });

        function showTooltip(e) {
            // Implémentation simple de tooltip
            const tooltip = document.createElement('div');
            tooltip.className = 'absolute bg-black text-white p-2 rounded text-sm z-50';
            tooltip.textContent = e.target.getAttribute('data-tooltip');
            document.body.appendChild(tooltip);

            const rect = e.target.getBoundingClientRect();
            tooltip.style.left = rect.left + 'px';
            tooltip.style.top = (rect.top - tooltip.offsetHeight - 5) + 'px';

            e.target._tooltip = tooltip;
        }

        function hideTooltip(e) {
            if (e.target._tooltip) {
                document.body.removeChild(e.target._tooltip);
                delete e.target._tooltip;
            }
        }
    </script>
</x-app-layout>
