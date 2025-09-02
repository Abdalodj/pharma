<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class HelpController extends Controller
{
    /**
     * Page d'accueil de l'aide
     */
    public function index()
    {
        return view('help.index');
    }

    /**
     * Formulaire de contact
     */
    public function contact()
    {
        return view('help.contact');
    }

    /**
     * Envoyer un message de contact
     */
    public function sendContact(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
            'category' => 'required|in:bug,feature,question,other'
        ]);

        // Pour l'instant, on simule l'envoi et on affiche un message de succès
        // Dans un vrai projet, on enverrait un email ici

        return back()->with('success', 'Votre message a été envoyé avec succès! Nous vous répondrons dans les plus brefs délais.');
    }

    /**
     * Documentation système
     */
    public function documentation()
    {
        return view('help.documentation');
    }

    /**
     * Politique de confidentialité
     */
    public function privacy()
    {
        return view('help.privacy');
    }

    /**
     * Questions fréquemment posées
     */
    public function faq()
    {
        $faqs = [
            [
                'category' => 'Stock',
                'questions' => [
                    [
                        'question' => 'Comment ajouter un nouveau produit ?',
                        'answer' => 'Allez dans le menu "Inventaire" → "Produits" → "Ajouter un produit". Remplissez le formulaire avec les informations du produit.'
                    ],
                    [
                        'question' => 'Comment gérer les alertes de stock ?',
                        'answer' => 'Les alertes se configurent dans "Alertes" → "Configuration". Vous pouvez définir des seuils par produit ou par catégorie.'
                    ]
                ]
            ],
            [
                'category' => 'Ventes',
                'questions' => [
                    [
                        'question' => 'Comment annuler une vente ?',
                        'answer' => 'Allez dans "Commerce" → "Historique des ventes", trouvez la vente et cliquez sur "Annuler". Cette action nécessite une autorisation.'
                    ],
                    [
                        'question' => 'Qu\'est-ce que le système FEFO ?',
                        'answer' => 'FEFO (First Expired, First Out) prioritise la vente des produits qui expirent en premier pour réduire les pertes.'
                    ]
                ]
            ],
            [
                'category' => 'Rapports',
                'questions' => [
                    [
                        'question' => 'Comment générer un rapport de ventes ?',
                        'answer' => 'Allez dans "Analyses" → "Rapports de vente". Choisissez la période et le type de rapport souhaité.'
                    ]
                ]
            ]
        ];

        return view('help.faq', compact('faqs'));
    }

    /**
     * Tutoriels et guides
     */
    public function tutorials()
    {
        $tutorials = [
            [
                'title' => 'Premiers pas avec PharmaStock',
                'description' => 'Guide complet pour débuter avec le système de gestion de pharmacie',
                'duration' => '10 min',
                'level' => 'Débutant',
                'icon' => 'bx-play-circle',
                'sections' => [
                    'Configuration initiale',
                    'Ajout des premiers produits',
                    'Première vente',
                    'Consultation des rapports'
                ]
            ],
            [
                'title' => 'Gestion avancée du stock',
                'description' => 'Optimisez votre gestion de stock avec les fonctionnalités avancées',
                'duration' => '15 min',
                'level' => 'Intermédiaire',
                'icon' => 'bx-package',
                'sections' => [
                    'Configuration des alertes',
                    'Gestion des lots',
                    'Dates d\'expiration',
                    'Inventaires automatiques'
                ]
            ],
            [
                'title' => 'Analyse et rapports',
                'description' => 'Utilisez les données pour optimiser votre pharmacie',
                'duration' => '12 min',
                'level' => 'Avancé',
                'icon' => 'bx-bar-chart-alt-2',
                'sections' => [
                    'Tableaux de bord',
                    'Rapports personnalisés',
                    'Analyse de performance',
                    'Prévisions de stock'
                ]
            ]
        ];

        return view('help.tutorials', compact('tutorials'));
    }

    /**
     * Raccourcis clavier
     */
    public function shortcuts()
    {
        $shortcuts = [
            [
                'category' => 'Navigation',
                'shortcuts' => [
                    ['keys' => 'Ctrl + D', 'action' => 'Accéder au tableau de bord'],
                    ['keys' => 'Ctrl + P', 'action' => 'Recherche globale de produits'],
                    ['keys' => 'Ctrl + N', 'action' => 'Nouvelle vente'],
                    ['keys' => 'Ctrl + I', 'action' => 'Inventaire'],
                ]
            ],
            [
                'category' => 'Ventes',
                'shortcuts' => [
                    ['keys' => 'F1', 'action' => 'Ajouter un produit au panier'],
                    ['keys' => 'F2', 'action' => 'Modifier la quantité'],
                    ['keys' => 'F3', 'action' => 'Appliquer une remise'],
                    ['keys' => 'F9', 'action' => 'Finaliser la vente'],
                    ['keys' => 'Échap', 'action' => 'Annuler l\'action en cours'],
                ]
            ],
            [
                'category' => 'Général',
                'shortcuts' => [
                    ['keys' => 'Ctrl + S', 'action' => 'Sauvegarder'],
                    ['keys' => 'Ctrl + Z', 'action' => 'Annuler'],
                    ['keys' => 'Ctrl + /', 'action' => 'Afficher l\'aide'],
                    ['keys' => 'Alt + M', 'action' => 'Menu principal'],
                ]
            ]
        ];

        return view('help.shortcuts', compact('shortcuts'));
    }
}
