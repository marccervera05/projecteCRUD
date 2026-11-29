# projecteCRUD

CRUD de llibres fet amb Symfony 7.4, Doctrine, SQLite i Bootstrap 5.

Marc Cervera - 2n DAW

## Instal·lació

```
composer install
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
symfony serve
```

Després obre http://127.0.0.1:8000/llibre

## Rutes

- `/llibre` llistat
- `/llibre/new` crear
- `/llibre/{id}` veure
- `/llibre/{id}/edit` editar

La documentació de la pràctica és a `docs/documentacio.pdf`.
