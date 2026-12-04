# Journal des corrections

Date : 4 décembre 2026. Branche locale : `security/fix-audit-findings`. Aucun commit ni push.

Seeder : n’autorise plus les données de développement hors local/testing; tests production, staging et testing ajoutés.

Reçus : ajout d’une route admin protégée par auth et role:admin; le contrôleur vérifie la présence sur le disque local privé et renvoie le fichier en téléchargement. La vue ne construit plus d’URL publique.

Tests upload : acceptation JPEG/PNG; rejet PDF, MIME non image et fichier supérieur à 2 Mo; traitement d’un nom à double extension et d’un nom inhabituel; remplacement et suppression vérifiés via Storage::fake.

XSS : test de rendu confirmant l’échappement du nom client dans le détail d’un paiement admin.

Durcissements précédents conservés : APP_DEBUG=false dans .env.example, cookie Secure par défaut en production, ports Compose liés à 127.0.0.1, phpMyAdmin épinglé et dépendances actualisées dans les lockfiles.
