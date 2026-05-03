# Deploy prod (self-hosted)

Ce projet est déployé automatiquement via GitHub Actions:
- Workflow: `.github/workflows/deploy.yml`
- Branche: `prod`
- Environnement GitHub: `prod`
- Runner: `self-hosted`

## Secrets à créer dans l'environnement GitHub `prod`

Obligatoires:
- `DB_NAME`
- `DB_USER`
- `DB_PASS`

Optionnels (valeurs par défaut si absents):
- `DB_DRIVER` (défaut: `pgsql`)
- `DB_HOST` (défaut: `127.0.0.1`)
- `APP_PORT` (défaut: `8080`)

## Comportement du workflow

1. Checkout de la branche `prod`.
2. Génération de `WEB/.env` à partir des secrets de l'environnement `prod`.
3. Build et redéploiement Docker via:
   - `docker compose -f docker-compose.prod.yml up -d --build --remove-orphans`

Le fichier `WEB/.env` n'est pas versionné (ignoré par `.gitignore`).
