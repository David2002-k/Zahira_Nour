# Plan de correction priorisé

| Priorité | Fichiers envisagés | Action | Risque et dépendance | État |
|---|---|---|---|---|
| P1, faible conditionnelle | Seeder et son test | Limiter les données de test à local/testing. | Peut bloquer un seeding intentionnel en staging; règle documentée. | Réalisé, tests production/staging/testing. |
| P2, faible conditionnelle | Contrôleur, route, vue et tests paiement | Servir les reçus privés derrière auth et role:admin. | Aucun flux de persistance réel trouvé; fichier public historique à inventorier. | Réalisé, tests de rôles et fichier absent. |
| P3, couverture | tests/Feature/Admin/ProduitControllerTest.php | Tester formats, MIME, taille, noms, remplacement et suppression avec stockage fictif. | Faible; fichiers synthétiques et SQLite mémoire. | Réalisé, suite complète réussie. |
| P3, couverture | tests/Feature/Admin/PaiementControllerTest.php | Tester l’échappement d’un nom client contrôlé dans la vue. | Faible; aucune donnée réelle. | Réalisé. |
| Avant production | Docker, serveur, secrets, MySQL, opérations | Définir cible, TLS, non-root, secrets runtime, droits DB et sauvegardes. | Changement architectural; cible non fournie. | Différé, usage local seulement. |
