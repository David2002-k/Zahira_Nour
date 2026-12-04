# Consolidation des contrôles

Aucune vulnérabilité exploitable confirmée. Certains contrôles sont vérifiés par tests, d’autres uniquement par inspection; ceux nécessitant une production restent non vérifiables.

| Domaine | État | Preuve et limite |
|---|---|---|
| Authentification et sessions | Partiellement vérifié | Routes protégées; APP_DEBUG=false et cookie Secure en production par défaut. Valeurs runtime locales non relues. |
| Rôles et autorisations | Vérifié dans les cas testés | Groupes web protégés par auth et role; tests historiques de refus admin/client. |
| IDOR | Vérifié dans les cas testés | Accès croisés aux commandes, messages et reçus refusés dans les scénarios rapportés; couverture non exhaustive. |
| Validation des données | Partiellement vérifié | Parcours commande et coordonnées invalides testés; les autres formulaires ne sont pas tous couverts. |
| Téléversements et stockage | Vérifié par tests synthétiques | JPEG/PNG acceptés; PDF, MIME texte et >2 Mo rejetés; remplacement, suppression et noms synthétiques vérifiés. Permissions serveur non vérifiées. |
| Injection SQL | Partiellement vérifié | selectRaw fixe; payload de latitude rejeté. Aucun tri, recherche utilisateur ou filtre SQL dynamique identifié dans les contrôleurs examinés. |
| XSS | Partiellement vérifié | Échappement Blade observé et test ciblé du nom client ajouté; pas de test navigateur couvrant tous les champs. |
| CSRF | Partiellement vérifié | @csrf présent sur les formulaires d’écriture examinés; pas de test CSRF dédié. |
| Gestion des commandes | Vérifié dans les cas testés | Contrôle d’appartenance par client vérifié dans les tests historiques. |
| Gestion des paiements | Vérifié dans les cas testés | Accès admin/client et téléchargement PDF généré rapportés; route de reçu admin testée ici. |
| Protection des reçus | Vérifié pour les routes testées | PDF client généré après contrôle de propriété; reçu admin servi depuis disque local privé. Aucun reçu réel inspecté. |
| Sécurité des messages | Vérifié dans les cas testés | Lecture et suppression croisées rapportées refusées par relation propriétaire. |
| Secrets | Partiellement vérifié | .env ignoré par Git et exclu du contexte Docker; contenu local non lu et historique non rescanné exhaustivement. |
| Configuration Laravel | Partiellement vérifié | Défauts du template et session inspectés; pas de configuration de production runtime. |
| Sécurité Docker | Vérifié pour Compose local | Ports liés à 127.0.0.1 et phpMyAdmin épinglé. Aucun runtime testé; app root et artisan serve restent dev-only. |
| Sécurité MySQL | Non vérifié au runtime | Aucun accès au conteneur, à la base, aux comptes réels ou à leurs privilèges. |
| Sécurité phpMyAdmin | Partiellement vérifié | Port local et image versionnée dans Compose; service non démarré. |
| HTTPS et serveur web | Non vérifiable | Aucun serveur de production, TLS, certificat ni en-têtes HTTP de production dans le dépôt. |
| Dépendances Composer et npm | Vérifié par audits exécutés | Composer audit sans avis; npm audit et npm audit --omit=dev à zéro vulnérabilité. |
| Sauvegardes et déploiement | Non vérifiable | Aucun déploiement ni plan de sauvegarde/restauration identifié. |
