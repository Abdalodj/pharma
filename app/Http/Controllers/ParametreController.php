<?php

namespace App\Http\Controllers;

use App\Models\Parametre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ParametreController extends Controller
{
    /**
     * Affiche la page de configuration par catégories
     */
    public function index()
    {
        // Récupérer tous les paramètres groupés par catégorie
        $parametres = Parametre::visibles()
            ->modifiables()
            ->ordonnes()
            ->get()
            ->groupBy('categorie');

        $categories = [
            'general' => [
                'nom' => 'Paramètres Généraux',
                'icone' => 'fas fa-cog',
                'couleur' => 'primary',
                'description' => 'Configuration de base de la pharmacie'
            ],
            'alertes' => [
                'nom' => 'Configuration des Alertes',
                'icone' => 'fas fa-bell',
                'couleur' => 'warning',
                'description' => 'Seuils et paramètres d\'alerte'
            ],
            'rapports' => [
                'nom' => 'Rapports et Exports',
                'icone' => 'fas fa-file-alt',
                'couleur' => 'info',
                'description' => 'Configuration des rapports PDF et Excel'
            ],
            'systeme' => [
                'nom' => 'Paramètres Système',
                'icone' => 'fas fa-server',
                'couleur' => 'secondary',
                'description' => 'Configuration technique avancée'
            ],
        ];

        return view('parametres.index', compact('parametres', 'categories'));
    }

    /**
     * Affiche les paramètres d'une catégorie spécifique
     */
    public function categorie(string $categorie)
    {
        $parametres = Parametre::parCategorie($categorie)
            ->visibles()
            ->modifiables()
            ->ordonnes()
            ->get();

        if ($parametres->isEmpty()) {
            return redirect()->route('parametres.index')
                ->with('error', 'Catégorie de paramètres introuvable.');
        }

        $categorieInfo = $this->getCategorieInfo($categorie);

        return view('parametres.categorie', compact('parametres', 'categorie', 'categorieInfo'));
    }

    /**
     * Met à jour un paramètre
     */
    public function update(Request $request, string $cle)
    {
        $parametre = Parametre::where('cle', $cle)->first();

        if (!$parametre || !$parametre->modifiable) {
            return response()->json([
                'success' => false,
                'message' => 'Paramètre non modifiable ou introuvable.'
            ], 403);
        }

        // Validation selon le type et les règles
        $rules = $this->getValidationRules($parametre);
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides.',
                'errors' => $validator->errors()
            ], 422);
        }

        // Validation spécifique au paramètre
        $valeur = $request->input('valeur');
        if (!$parametre->validerValeur($valeur)) {
            return response()->json([
                'success' => false,
                'message' => 'Valeur incompatible avec le type de paramètre.'
            ], 422);
        }

        // Mettre à jour
        $success = Parametre::set($cle, $valeur);

        if ($success) {
            return response()->json([
                'success' => true,
                'message' => 'Paramètre mis à jour avec succès.',
                'valeur' => Parametre::get($cle)
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la mise à jour.'
        ], 500);
    }

    /**
     * Met à jour plusieurs paramètres d'une catégorie
     */
    public function updateCategorie(Request $request, string $categorie)
    {
        $parametres = Parametre::parCategorie($categorie)
            ->modifiables()
            ->get();

        if ($parametres->isEmpty()) {
            return back()->with('error', 'Aucun paramètre modifiable dans cette catégorie.');
        }

        $errors = [];
        $successes = [];

        foreach ($parametres as $parametre) {
            if ($request->has($parametre->cle)) {
                $valeur = $request->input($parametre->cle);

                // Validation
                if (!$parametre->validerValeur($valeur)) {
                    $errors[] = "Valeur invalide pour {$parametre->libelle}";
                    continue;
                }

                // Mise à jour
                if (Parametre::set($parametre->cle, $valeur)) {
                    $successes[] = $parametre->libelle;
                } else {
                    $errors[] = "Erreur lors de la mise à jour de {$parametre->libelle}";
                }
            }
        }

        if (!empty($successes)) {
            $message = count($successes) . ' paramètre(s) mis à jour avec succès.';
            if (!empty($errors)) {
                $message .= ' ' . count($errors) . ' erreur(s) rencontrée(s).';
            }
            return back()->with('success', $message);
        }

        return back()->with('error', 'Aucune mise à jour effectuée.');
    }

    /**
     * Réinitialise un paramètre à sa valeur par défaut
     */
    public function reset(string $cle)
    {
        $parametre = Parametre::where('cle', $cle)->first();

        if (!$parametre || !$parametre->modifiable) {
            return response()->json([
                'success' => false,
                'message' => 'Paramètre non modifiable ou introuvable.'
            ], 403);
        }

        // Récupérer la valeur par défaut depuis le seeder
        $valeursDefaut = $this->getValeursDefaut();
        $valeurDefaut = $valeursDefaut[$cle] ?? null;

        if ($valeurDefaut === null) {
            return response()->json([
                'success' => false,
                'message' => 'Valeur par défaut introuvable.'
            ], 404);
        }

        $success = Parametre::set($cle, $valeurDefaut);

        if ($success) {
            return response()->json([
                'success' => true,
                'message' => 'Paramètre réinitialisé avec succès.',
                'valeur' => Parametre::get($cle)
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la réinitialisation.'
        ], 500);
    }

    /**
     * Vide le cache des paramètres
     */
    public function clearCache()
    {
        Parametre::viderCache();

        return response()->json([
            'success' => true,
            'message' => 'Cache des paramètres vidé avec succès.'
        ]);
    }

    /**
     * Export des paramètres actuels
     */
    public function export()
    {
        $parametres = Parametre::all()->map(function ($param) {
            return [
                'cle' => $param->cle,
                'valeur' => $param->valeur,
                'type' => $param->type,
                'categorie' => $param->categorie,
                'libelle' => $param->libelle,
                'description' => $param->description,
            ];
        });

        $filename = 'parametres_' . now()->format('Y-m-d_H-i-s') . '.json';

        return response()->json($parametres)
            ->header('Content-Disposition', "attachment; filename={$filename}");
    }

    /**
     * Helpers privées
     */
    private function getCategorieInfo(string $categorie): array
    {
        $infos = [
            'general' => [
                'nom' => 'Paramètres Généraux',
                'icone' => 'fas fa-cog',
                'couleur' => 'primary',
                'description' => 'Configuration de base de la pharmacie'
            ],
            'alertes' => [
                'nom' => 'Configuration des Alertes',
                'icone' => 'fas fa-bell',
                'couleur' => 'warning',
                'description' => 'Seuils et paramètres d\'alerte'
            ],
            'rapports' => [
                'nom' => 'Rapports et Exports',
                'icone' => 'fas fa-file-alt',
                'couleur' => 'info',
                'description' => 'Configuration des rapports PDF et Excel'
            ],
            'systeme' => [
                'nom' => 'Paramètres Système',
                'icone' => 'fas fa-server',
                'couleur' => 'secondary',
                'description' => 'Configuration technique avancée'
            ],
        ];

        return $infos[$categorie] ?? [
            'nom' => ucfirst($categorie),
            'icone' => 'fas fa-cog',
            'couleur' => 'secondary',
            'description' => 'Paramètres de configuration'
        ];
    }

    private function getValidationRules(Parametre $parametre): array
    {
        $rules = ['valeur' => 'required'];

        // Ajouter les règles spécifiques au type
        switch ($parametre->type) {
            case 'int':
                $rules['valeur'] = array_merge(['integer'], $parametre->validation ?? []);
                break;
            case 'float':
                $rules['valeur'] = array_merge(['numeric'], $parametre->validation ?? []);
                break;
            case 'bool':
                $rules['valeur'] = ['boolean'];
                break;
            case 'json':
                $rules['valeur'] = ['json'];
                break;
            default:
                if ($parametre->validation) {
                    $rules['valeur'] = array_merge(['string'], $parametre->validation);
                }
        }

        return $rules;
    }

    private function getValeursDefaut(): array
    {
        return [
            'alerte.peremption.j90' => '90',
            'alerte.peremption.j60' => '60',
            'alerte.peremption.j30' => '30',
            'alerte.peremption.critique' => '15',
            'alerte.stock.seuil_critique' => '0.5',
            'alerte.nettoyage.jours' => '30',
            'general.nom_pharmacie' => 'Pharmacie Oumy',
            'general.adresse_pharmacie' => 'Dakar, Sénégal',
            'general.telephone' => '+221 XX XXX XX XX',
            'general.email' => 'contact@pharmacieoumy.sn',
            'general.devise' => 'FCFA',
            'rapport.pagination.limite' => '50',
            'rapport.logo_url' => '/images/logo-pharmacie.png',
            'rapport.footer_texte' => 'Document généré automatiquement par le système de gestion',
            'systeme.debug_mode' => '0',
            'systeme.maintenance_mode' => '0',
            'systeme.backup_auto' => '1',
        ];
    }
}
