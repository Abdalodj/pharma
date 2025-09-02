# 🧪 TESTS D'AUTHENTIFICATION

## Comptes à tester

### 1. Compte Gérante

- **Email** : <gerante@pharma.com>
- **Mot de passe** : password123
- **Rôle attendu** : Gérante
- **Accès** : Dashboard complet + menus Gestion et Rapports

### 2. Compte Assistant 1  

- **Email** : <assistant1@pharma.com>
- **Mot de passe** : password123
- **Rôle attendu** : Assistant
- **Accès** : Dashboard limité + menus Stock et Ventes seulement

### 3. Compte Assistant 2

- **Email** : <assistant2@pharma.com>  
- **Mot de passe** : password123
- **Rôle attendu** : Assistant
- **Accès** : Dashboard limité + menus Stock et Ventes seulement

## URLs de test

- **Page d'accueil** : <http://127.0.0.1:8002>
- **Connexion** : <http://127.0.0.1:8002/login>
- **Dashboard** : <http://127.0.0.1:8002/dashboard> (après connexion)

## Tests à effectuer

1. ✅ **Connexion avec compte gérante**
   - Vérifier navigation complète (Dashboard, Stock, Ventes, Gestion, Rapports)
   - Vérifier dashboard avec statistiques étendues
   - Vérifier affichage du rôle "Gérante"

2. ✅ **Connexion avec compte assistant**
   - Vérifier navigation limitée (Dashboard, Stock, Ventes)
   - Vérifier dashboard avec options limitées
   - Vérifier affichage du rôle "Assistant"

3. ✅ **Test de sécurité**
   - Tentative d'accès direct aux routes protégées
   - Vérification des redirections

## Résultats attendus

- [x] Système d'authentification fonctionnel
- [x] Dashboards différenciés par rôle
- [x] Navigation adaptée selon les permissions
- [x] Affichage du rôle utilisateur
- [x] Redirections sécurisées
