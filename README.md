# 📚 Biblioteca: CRUD amb Symfony

Aplicació web per gestionar els llibres d'una biblioteca: llistar, crear, veure, editar i esborrar llibres.
Feta amb **Symfony 7.4**, **Doctrine** sobre **SQLite** i **Bootstrap 5**.

![Llistat de llibres](docs/img/03-index-bootstrap.png)

## Requisits

- PHP 8.2 o superior, amb l'extensió `pdo_sqlite` activada
- Composer
- (Opcional) [Symfony CLI](https://symfony.com/download)

No cal cap servidor de base de dades: SQLite guarda les dades en un fitxer.

## Instal·lació

```bash
git clone <url-del-repositori> CrudBiblioteca
cd CrudBiblioteca
composer install                                  # dependències PHP i assets (Bootstrap)
php bin/console doctrine:migrations:migrate -n    # crea var/data_dev.db i la taula llibre
php bin/console doctrine:fixtures:load -n         # (opcional) 8 llibres de prova
symfony serve                                     # o: php -S 127.0.0.1:8000 -t public public/index.php
```

Obre <http://127.0.0.1:8000>. La portada redirigeix a `/llibre`.

## Rutes

| Ruta | Mètode | Acció |
|---|---|---|
| `/llibre` | GET | Llistat de llibres (ordenat per títol) |
| `/llibre/new` | GET, POST | Formulari per crear un llibre |
| `/llibre/{id}` | GET | Fitxa d'un llibre |
| `/llibre/{id}/edit` | GET, POST | Formulari per editar un llibre |
| `/llibre/{id}` | POST | Esborra un llibre (amb token CSRF) |

## Entitat `Llibre`

| Camp | Tipus | Obligatori | Validació |
|---|---|---|---|
| `id` | integer | sí (automàtic) | |
| `titol` | string(150) | sí | no buit, màx. 150 |
| `autor` | string(100) | sí | no buit, 2 a 100 caràcters |
| `anyPublicacio` | integer | no | entre 1000 i 2100 |
| `genere` | string(50) | no | màx. 50 |
| `disponible` | boolean | sí | per defecte `true` |

## Estructura rellevant

```
src/Entity/Llibre.php              entitat + validacions
src/Controller/LlibreController.php  CRUD generat amb make:crud (+ missatges flash)
src/Form/LlibreType.php            formulari amb etiquetes en català
src/DataFixtures/AppFixtures.php   dades de prova
templates/base.html.twig           layout amb navbar i alertes Bootstrap
templates/llibre/                  vistes del CRUD
config/packages/twig.yaml          form theme bootstrap_5_layout
docs/                              documentació (PDF) i captures
```

## Documentació

El procés pas a pas i la justificació de les decisions són a [`docs/documentacio.pdf`](docs/documentacio.pdf).
