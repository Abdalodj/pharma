@extends('layouts.app')

@section('title', 'Bordereaux')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- En-tête -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    📋 Bordereaux de Destruction/Retour
                </h1>
                <p class="text-gray-600">
                    Gestion des bordereaux de destruction et retour de produits périmés
                </p>
            </div>

            <div class="flex gap-3 mt-4 lg:mt-0">
                <a href="{{ route('bordereaux.create') }}?type=destruction"
                   class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center gap-2">
                    💀 Nouvelle Destruction
                </a>
                <a href="{{ route('bordereaux.create') }}?type=retour_fournisseur"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center gap-2">
                    ↩️ Nouveau Retour
                </a>
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-gray-100 text-gray-600 mr-4">📋</div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Total</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['total'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">📝</div>
                <div>
                    <p class="text-sm font-medium text-gray-600">En Préparation</p>
                    <p class="text-2xl font-semibold text-yellow-600">{{ $stats['en_preparation'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">✅</div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Validés</p>
                    <p class="text-2xl font-semibold text-green-600">{{ $stats['valides'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">✍️</div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Signés</p>
                    <p class="text-2xl font-semibold text-blue-600">{{ $stats['signes'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">🏁</div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Exécutés</p>
                    <p class="text-2xl font-semibold text-purple-600">{{ $stats['executes'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">💰</div>
                <div>
                    <p class="text-sm font-medium text-gray-600">Valeur Totale</p>
                    <p class="text-lg font-semibold text-red-600">{{ number_format($stats['valeur_totale'], 2, ',', ' ') }} €</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <form method="GET" action="{{ route('bordereaux.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                <select name="type" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Tous les types</option>
                    <option value="destruction" {{ request('type') === 'destruction' ? 'selected' : '' }}>Destruction</option>
                    <option value="retour_fournisseur" {{ request('type') === 'retour_fournisseur' ? 'selected' : '' }}>Retour fournisseur</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                <select name="statut" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Tous les statuts</option>
                    <option value="en_preparation" {{ request('statut') === 'en_preparation' ? 'selected' : '' }}>En préparation</option>
                    <option value="valide" {{ request('statut') === 'valide' ? 'selected' : '' }}>Validé</option>
                    <option value="signe" {{ request('statut') === 'signe' ? 'selected' : '' }}>Signé</option>
                    <option value="execute" {{ request('statut') === 'execute' ? 'selected' : '' }}>Exécuté</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date début</label>
                <input type="date" name="date_debut" value="{{ request('date_debut') }}"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date fin</label>
                <input type="date" name="date_fin" value="{{ request('date_fin') }}"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Numéro, motif, fournisseur..."
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                    🔍 Filtrer
                </button>
                <a href="{{ route('bordereaux.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                    🔄 Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Liste des bordereaux -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Numéro</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Responsable</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fournisseur</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produits</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Valeur</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($bordereaux as $bordereau)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">
                                {{ $bordereau->numero_bordereau }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm">{{ $bordereau->type_avec_icone }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $bordereau->date_bordereau->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $bordereau->classe_statut }}">
                                {{ $bordereau->statut_avec_icone }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $bordereau->responsable->name ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $bordereau->fournisseur->nom ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $bordereau->nombre_produits }} produits
                            <div class="text-xs text-gray-500">
                                {{ $bordereau->quantite_totale }} unités
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ number_format($bordereau->valeur_totale, 2, ',', ' ') }} €
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route('bordereaux.show', $bordereau) }}"
                                   class="text-blue-600 hover:text-blue-900">
                                    👁️ Voir
                                </a>

                                @if($bordereau->modifiable)
                                <a href="{{ route('bordereaux.edit', $bordereau) }}"
                                   class="text-green-600 hover:text-green-900">
                                    ✏️ Modifier
                                </a>
                                @endif

                                @if($bordereau->statut === 'valide')
                                <button onclick="signerBordereau({{ $bordereau->id }})"
                                        class="text-purple-600 hover:text-purple-900">
                                    ✍️ Signer
                                </button>
                                @endif

                                @if($bordereau->executable)
                                <button onclick="executerBordereau({{ $bordereau->id }})"
                                        class="text-orange-600 hover:text-orange-900">
                                    🏁 Exécuter
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun bordereau trouvé</h3>
                                <p class="text-gray-500">Créez votre premier bordereau de destruction ou retour.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($bordereaux->hasPages())
        <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
            {{ $bordereaux->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

<script>
function signerBordereau(bordereauId) {
    const signataire = prompt('Nom du signataire:');
    if (!signataire) return;

    const observations = prompt('Observations (optionnel):');

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/bordereaux/${bordereauId}/signer`;

    form.innerHTML = `
        @csrf
        @method('PUT')
        <input type="hidden" name="signataire" value="${signataire}">
        <input type="hidden" name="observations" value="${observations || ''}">
    `;

    document.body.appendChild(form);
    form.submit();
}

function executerBordereau(bordereauId) {
    if (!confirm('Êtes-vous sûr de vouloir exécuter ce bordereau? Cette action est irréversible.')) {
        return;
    }

    const observations = prompt('Observations (optionnel):');

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/bordereaux/${bordereauId}/executer`;

    form.innerHTML = `
        @csrf
        @method('PUT')
        <input type="hidden" name="observations" value="${observations || ''}">
    `;

    document.body.appendChild(form);
    form.submit();
}
</script>
@endsection
