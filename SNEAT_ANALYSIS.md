# Analyse du Template Sneat

## 📋 Informations générales

- **Version** : 1.0.0
- **Framework** : Bootstrap 5.1.3
- **License** : MIT
- **Auteur** : ThemeSelection

---

## 🏗️ Structure des fichiers analysée

### **Assets principaux**

tmp-sneat/
├── assets/
│   ├── css/
│   │   └── demo.css                    # Styles de démonstration
│   ├── img/                           # Images et illustrations
│   │   ├── avatars/                   # Photos de profil
│   │   ├── backgrounds/               # Images de fond
│   │   ├── elements/                  # Éléments UI
│   │   ├── favicon/                   # Favicons
│   │   ├── icons/                     # Icônes personnalisées
│   │   ├── illustrations/             # Illustrations
│   │   └── layouts/                   # Images de layouts
│   ├── js/
│   │   ├── main.js                    # Script principal ⭐
│   │   ├── config.js                  # Configuration globale
│   │   ├── dashboards-analytics.js    # Dashboard analytics
│   │   └── [autres scripts spécialisés]
│   └── vendor/                        # Librairies tierces
│       ├── css/
│       │   ├── core.css              # Styles core Bootstrap ⭐
│       │   └── theme-default.css     # Thème par défaut ⭐
│       ├── fonts/
│       │   └── boxicons.css          # Police d'icônes
│       ├── js/
│       │   └── helpers.js            # Fonctions utilitaires ⭐
│       └── libs/                     # Librairies externes
│           ├── jquery/
│           ├── perfect-scrollbar/
│           ├── apex-charts/
│           ├── popper/
│           └── masonry/

### **Pages HTML de référence**

html/
├── index.html                         # Dashboard principal ⭐
├── auth-login-basic.html             # Page de connexion ⭐
├── auth-register-basic.html          # Page d'inscription
├── auth-forgot-password-basic.html   # Mot de passe oublié
├── tables-basic.html                 # Tableaux ⭐
├── forms-basic-inputs.html           # Formulaires ⭐
├── cards-basic.html                  # Cards et widgets
├── pages-account-settings-account.html # Paramètres utilisateur
└── [autres pages de démonstration]

---

## 🔧 Dépendances analysées

### **CSS/SCSS (Version compilée)**

- **Bootstrap 5.1.3** - Framework CSS principal
- **Boxicons 2.0.9** - Police d'icônes
- **Perfect Scrollbar 1.5.1** - Barres de défilement personnalisées
- **Theme-default.css** - Thème principal Sneat

### **JavaScript**

- **jQuery 3.5.1** - Manipulation DOM
- **@popperjs/core 2.9.2** - Tooltips et popovers
- **ApexCharts 3.28.3** - Graphiques et charts
- **Perfect Scrollbar 1.5.1** - Scrollbars
- **Masonry Layout 4.2.1** - Layouts en grille
- **Bootstrap 5.1.3** - Composants interactifs

### **Outils de build**

- **Gulp** - Task runner pour compilation
- **Webpack** - Module bundler
- **Sass** - Préprocesseur CSS
- **Babel** - Transpileur JavaScript

---

## 🎨 Composants réutilisables identifiés

### **Layout principal**

- ✅ **Sidebar verticale** avec menu collapsible
- ✅ **Header/Navbar** avec notifications et profil utilisateur
- ✅ **Footer** simple et responsive
- ✅ **Layout responsive** avec breakpoints Bootstrap

### **Navigation**

- ✅ **Menu vertical** avec icônes Boxicons
- ✅ **Dropdown menus** multi-niveaux
- ✅ **Search bar** globale
- ✅ **Breadcrumbs** pour navigation

### **Composants UI**

- ✅ **Cards** avec headers, body, actions
- ✅ **Tables** avec DataTables intégré
- ✅ **Forms** avec validation Bootstrap
- ✅ **Modals** responsive
- ✅ **Alerts** et notifications
- ✅ **Buttons** avec variants et états
- ✅ **Progress bars** et spinners

### **Widgets Dashboard**

- ✅ **Statistics cards** avec icônes et métriques
- ✅ **Charts** (ApexCharts) - Line, Bar, Donut, Area
- ✅ **Tables** de données récentes
- ✅ **Timeline** d'activités
- ✅ **Calendar** widget

### **Pages d'authentification**

- ✅ **Login** simple et centré
- ✅ **Register** avec validation
- ✅ **Forgot password** avec email
- ✅ **Layouts** sans menu pour auth

---

## 🔄 Compatibilité avec Laravel

### **Points forts**

- ✅ Structure modulaire adaptable en Blade components
- ✅ Assets organisés (CSS/JS séparés)
- ✅ Compatible avec Vite/Laravel Mix
- ✅ Responsive design mobile-first
- ✅ Thème sombre/clair configurable

### **Adaptations nécessaires**

- 🔧 Conversion HTML → Blade templates
- 🔧 Intégration des assets avec Vite
- 🔧 Adaptation des chemins statiques
- 🔧 Configuration des variables SCSS
- 🔧 Intégration des scripts avec Laravel

---

## 📁 Plan de copie des assets

### **Priorité 1 - Core**

tmp-sneat/assets/vendor/css/core.css           → public/assets/sneat/css/
tmp-sneat/assets/vendor/css/theme-default.css → public/assets/sneat/css/
tmp-sneat/assets/vendor/js/helpers.js          → public/assets/sneat/js/
tmp-sneat/assets/js/main.js                    → public/assets/sneat/js/

### **Priorité 2 - Vendor Libraries**

tmp-sneat/assets/vendor/libs/jquery/           → public/assets/sneat/vendor/libs/
tmp-sneat/assets/vendor/libs/perfect-scrollbar/→ public/assets/sneat/vendor/libs/
tmp-sneat/assets/vendor/libs/apex-charts/      → public/assets/sneat/vendor/libs/
tmp-sneat/assets/vendor/libs/popper/           → public/assets/sneat/vendor/libs/

### **Priorité 3 - Assets statiques**

tmp-sneat/assets/img/                          → public/assets/sneat/img/
tmp-sneat/assets/vendor/fonts/                 → public/assets/sneat/fonts/
tmp-sneat/assets/css/demo.css                  → public/assets/sneat/css/

### **Priorité 4 - Scripts spécialisés**

tmp-sneat/assets/js/dashboards-analytics.js    → public/assets/sneat/js/
tmp-sneat/assets/js/config.js                  → public/assets/sneat/js/
tmp-sneat/assets/js/[autres scripts]           → public/assets/sneat/js/

---

## 🎯 Composants prioritaires pour pharmacie

### **Dashboard adapté**

- 📊 **Widgets métriques** : Stock total, ventes, alertes
- 📈 **Graphiques** : Évolution ventes, rotation stock
- 📋 **Tableaux rapides** : Dernières ventes, stocks faibles

### **Gestion médicaments**

- 🔍 **Tables avec recherche** avancée
- 📝 **Formulaires** de saisie médicaments
- 🏷️ **Cards** d'affichage détaillé

### **Interface de vente**

- 🛒 **Panier dynamique** avec calculs
- 🔍 **Recherche rapide** de produits
- 🧾 **Impression** de tickets

### **Alertes système**

- 🚨 **Notifications** en temps réel
- 📋 **Dashboard centralisé** des alertes
- ⚙️ **Configuration** des seuils

---

## ✅ Validation de l'étape 1.2

- [x] **Template téléchargé** : Sneat Free v1.0.0
- [x] **Structure analysée** : 4 dossiers principaux identifiés
- [x] **Composants catalogués** : 25+ composants réutilisables
- [x] **Dépendances listées** : 11 librairies principales
- [x] **Plan de migration défini** : Copie en 4 priorités
- [x] **Compatibilité Laravel validée** : Adaptations identifiées

**Status : ✅ ÉTAPE 1.2 TERMINÉE**

---

*Prêt pour l'étape 1.3 : Audit de l'existant*
