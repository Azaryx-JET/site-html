# Audit CyberHub v1

## Problèmes trouvés

1. `README.md` ne documentait pas CyberHub.
2. La page `System` était absente alors que le dashboard annonçait une carte System.
3. Le dashboard ne présentait pas encore de métriques réelles : nombre de scans, derniers scans, services et uptime.
4. `reports.php` listait seulement les fichiers et ne montrait pas l'outil, le type et la cible depuis l'index des scans.
5. Les fichiers `data/config.json`, `data/scans.json`, `scans/*` et `reports/*` pouvaient être servis directement si Apache autorisait l'accès au DocumentRoot sans règles complémentaires.
6. Les API non authentifiées redirigeaient comme une page HTML au lieu de retourner un JSON `401` clair.
7. Les sessions n'avaient pas de paramètres explicites `HttpOnly` / `SameSite`.
8. Le mode Nmap `full` était moins précis fonctionnellement que la demande prioritaire `service/version`.

## Corrections appliquées

- Ajout d'un bootstrap de session sécurisé avec cookies `HttpOnly`, `SameSite=Strict` et `Secure` si HTTPS.
- Ajout d'une réponse JSON `401` pour les API appelées sans session.
- Ajout de jetons CSRF sur le login et le lancement de scans Nmap.
- Ajout de la page `system.php` avec CPU, RAM, disque, température, uptime, Apache, SSH, Docker, disponibilité Nmap et permissions d'écriture.
- Enrichissement du dashboard avec statistiques, derniers scans et état des services.
- Remplacement du mode Nmap `full` par `version` pour la détection service/version.
- Centralisation des métriques système, statuts de services, historique de scans et téléchargement sûr dans `includes/helpers.php`.
- Ajout d'un téléchargement authentifié via `download.php`.
- Ajout de `.htaccess` défensifs dans `data/`, `includes/`, `scans/` et `reports/`.
- Documentation complète Apache/PHP, permissions, dépannage et roadmap.

## Améliorations possibles

- Déplacer `data/`, `scans/` et `reports/` hors du DocumentRoot pour ne pas dépendre de `.htaccess`.
- Ajouter une expiration/rotation périodique du token CSRF.
- Ajouter un verrou de concurrence pour limiter un seul scan simultané.
- Mettre une rotation/purge des anciens résultats.
- Ajouter une politique de mots de passe et un changement de mot de passe depuis l'interface.
- Ajouter HTTPS local ou accès VPN uniquement.

## Fonctionnalités manquantes

- Logs Apache/auth.log dans l'interface Blue Team.
- Exécution httpx/nuclei/osint réelle.
- Export PDF.
- Planification de scans.
- Multi-utilisateurs et rôles.

## Roadmap v2

1. Durcir la v1 : CSRF, rate limit login, stockage hors DocumentRoot, verrouillage scans.
2. Ajouter httpx avec la même politique local-only.
3. Ajouter nuclei uniquement sur domaines explicitement autorisés.
4. Ajouter OSINT en mode rapport, sans commande libre.
5. Ajouter rapports PDF et planification.
6. Ajouter multi-utilisateurs, rôles et audit log.
