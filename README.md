# CyberHub v1

CyberHub est un portail web local PHP/Apache pour homelab cyber : authentification simple, dashboard, modules Recon/Web/OSINT/Blue Team, page System et historique de rapports.

> Objectif v1 : peu de modules, mais solides. Le seul module d'exécution actif est Nmap, limité par défaut aux cibles locales ou explicitement autorisées.

## Architecture

```text
/var/www/cyberhub
├── index.php              # page login
├── menu.php               # dashboard après login
├── logout.php             # destruction session
├── recon.php              # scan Nmap
├── web.php                # placeholder outils web
├── osint.php              # placeholder OSINT
├── blue.php               # état services / monitoring simple
├── system.php             # CPU/RAM/disque/température/uptime/services
├── reports.php            # historique des scans
├── download.php           # téléchargement protégé des résultats
├── includes/
│   ├── auth.php           # session + contrôle d'accès
│   ├── layout.php         # header/sidebar communs
│   └── helpers.php        # sécurité, config, historique, métriques système
├── api/
│   ├── scan_nmap.php      # API Nmap active
│   ├── scan_httpx.php     # placeholder 501
│   ├── scan_nuclei.php    # placeholder 501
│   └── scan_osint.php     # placeholder 501
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── data/
│   ├── config.json        # hash mot de passe + options
│   └── scans.json         # index historique
├── scans/                 # résultats Nmap
└── reports/               # futurs rapports
```

## Installation Apache / PHP

### Paquets utiles

```bash
sudo apt update
sudo apt install apache2 php libapache2-mod-php nmap
```

### Déploiement

```bash
sudo mkdir -p /var/www/cyberhub
sudo rsync -a ./ /var/www/cyberhub/
sudo chown -R www-data:www-data /var/www/cyberhub/data /var/www/cyberhub/scans /var/www/cyberhub/reports
sudo find /var/www/cyberhub -type d -exec chmod 750 {} \;
sudo find /var/www/cyberhub -type f -exec chmod 640 {} \;
```

### VirtualHost exemple

```apache
<VirtualHost *:80>
    ServerName cyberhub.local
    DocumentRoot /var/www/cyberhub

    <Directory /var/www/cyberhub>
        Options -Indexes
        AllowOverride All
        Require all granted
    </Directory>

    <Directory /var/www/cyberhub/data>
        Require all denied
    </Directory>

    <Directory /var/www/cyberhub/includes>
        Require all denied
    </Directory>

    <Directory /var/www/cyberhub/scans>
        Require all denied
    </Directory>

    <Directory /var/www/cyberhub/reports>
        Require all denied
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/cyberhub_error.log
    CustomLog ${APACHE_LOG_DIR}/cyberhub_access.log combined
</VirtualHost>
```

Activation recommandée :

```bash
sudo a2dissite 000-default.conf
sudo a2dissite 098-xplico.conf  # si cette conf prend la priorité
sudo a2ensite cyberhub.conf
sudo /usr/sbin/apache2ctl configtest
sudo systemctl reload apache2
sudo /usr/sbin/apache2ctl -S
```

## Authentification

Le mot de passe initial est `changeme`. Il est volontairement destiné au premier démarrage uniquement.

Générer un nouveau hash :

```bash
php -r 'echo password_hash("VotreMotDePasseLong", PASSWORD_DEFAULT), PHP_EOL;'
```

Puis remplacer `password_hash` dans `data/config.json`.

Les sessions utilisent des cookies `HttpOnly` avec `SameSite=Strict`; `Secure` est activé automatiquement si le site est servi en HTTPS.

## Sécurité v1

- Toutes les pages applicatives et API incluent `includes/auth.php`.
- Les API retournent une erreur JSON `401` si la session est absente.
- Les formulaires sensibles utilisent un jeton CSRF de session.
- Les entrées affichées passent par `htmlspecialchars()` via `e()`.
- Nmap n'accepte aucun argument libre : uniquement `quick` et `version`.
- La cible Nmap est validée strictement : pas d'espaces, pas de `; & | \` $ > <`, CIDR privé limité à `/24` ou plus petit en v1.
- Les commandes shell utilisent `escapeshellarg()` pour les arguments dynamiques.
- Aucun `sudo` n'est exécuté depuis PHP.
- Les dossiers sensibles ont un `.htaccess` `Require all denied`; le téléchargement des résultats passe par `download.php` après authentification.

## Module Nmap

Modes disponibles :

- `quick` : `nmap -Pn --top-ports 100 TARGET`
- `version` : `nmap -Pn -sV --top-ports 1000 TARGET`

Chaque scan est sauvegardé dans `scans/` et indexé dans `data/scans.json` avec date, outil, type, cible, fichier et code retour.

## Dépannage

### Apache sert le mauvais site

```bash
ls /etc/apache2/sites-enabled/
sudo /usr/sbin/apache2ctl -S
```

Vérifier que `cyberhub.conf` pointe vers `DocumentRoot /var/www/cyberhub` et désactiver les vhosts concurrents (`000-default.conf`, `098-xplico.conf`) si nécessaire.

### Page blanche PHP

```bash
sudo tail -f /var/log/apache2/cyberhub_error.log
php -l /var/www/cyberhub/index.php
```

### Nmap introuvable

```bash
command -v nmap
sudo apt install nmap
```

### Les scans ne se sauvegardent pas

```bash
sudo chown -R www-data:www-data /var/www/cyberhub/data /var/www/cyberhub/scans /var/www/cyberhub/reports
sudo chmod 750 /var/www/cyberhub/data /var/www/cyberhub/scans /var/www/cyberhub/reports
```

## Roadmap v2

- Nuclei
- Httpx
- Katana
- Amass
- Sherlock
- Maigret
- Holehe
- theHarvester
- Docker Monitor avancé
- Rapports PDF
- Planificateur de scans
- Notifications
- Multi-utilisateurs
