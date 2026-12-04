# Classification finale

Critique : aucune vulnérabilité confirmée. Élevée : aucune vulnérabilité confirmée. Moyenne : aucune vulnérabilité confirmée. Les constats ci-dessous sont des risques conditionnels ou des limites de vérification, pas des vulnérabilités démontrées.

| Constat | Classement | Fichier ou preuve | Conclusion |
|---|---|---|---|
| Seeder de développement utilisable hors production | Faiblesse potentielle, corrigée | database/seeders/DatabaseSeeder.php:19-21 | Désormais réservé à local/testing; production et staging refusés. |
| Lien direct potentiel vers un reçu | Faiblesse potentielle, corrigée | resources/views/admin/paiements/show.blade.php:70-73 | Remplacé par route admin authentifiée et disque local privé. |
| Couverture upload/XSS incomplète | Lacune partiellement comblée | tests/Feature/Admin/ProduitControllerTest.php et PaiementControllerTest.php | Cas synthétiques upload et échappement client ajoutés; couverture XSS globale reste partielle. |
| Stack Docker de développement | Risque conditionnel, non applicable au local seul | Dockerfile:63; compose.yaml | artisan serve et root restent dev-only; ports liés à 127.0.0.1. |
| Vulnérabilités confirmées | Aucune | Tests et revue de code | Aucun scénario exécuté n’a démontré d’exploitation. |
