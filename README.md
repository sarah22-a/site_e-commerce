# banane_akono (PHP MVC démo e-commerce bijoux de luxe)

## 1) Installation MySQL
1. Ouvrez `database/schema.sql`
2. Importez-le dans phpMyAdmin (ou via un client SQL)
3. La base `banane_akono` et les tables sont créées + des produits de démonstration ajoutés.

## 2) Configuration PHP (DB)
Modifiez `app/config/config.php` si besoin:
- `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`

## 3) Lancer le site
Avec WAMP, ouvrez:
- `http://localhost/banane_akono/public/index.php?r=home`

Le site utilise une navigation via le paramètre `r` (ex: `r=catalog`, `r=product&id=...`, etc.).

## 4) Paiement et sécurité
- Le paiement est une simulation (aucune API Stripe/PayPal réelle).
- Les formulaires utilisent un token CSRF basique.

