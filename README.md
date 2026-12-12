# Page blanche

Un carnet personnel en ligne : on crée un compte, on écrit des entrées et on les feuillette comme les pages d'un cahier. 

Projet réalisé avec **Laravel** et **SQLite**.

---

## Fonctionnalités

- **Compte** : inscription, connexion, déconnexion, changement de mot de passe, suppression du compte.
- **Entrées** : titre, contenu, choix de styles, une image.
- **Lecture** : les entrées s'affichent page par page, sur une feuille de cahier, avec boutons « Previous » / « Next ».
- **Poème du jour** : un poème tiré au hasard sur la page de compte (middleware `random.poem`).
- **Interface** : fond peinture, carnet animé, stylo qui apparaît au survol de « New Entry ».

---

## Installation

Prérequis : PHP, Composer, l'extension PHP SQLite.

```bash
composer install
cp .env.example .env
php artisan key:generate

# base SQLite
touch database/database.sqlite
# dans .env : DB_CONNECTION=sqlite

php artisan migrate
php artisan storage:link

php artisan serve
```

---

## Structure du projet

```
app/
├── Http/Controllers/
│   ├── UserController.php      # inscription, connexion, mot de passe, suppression
│   └── EntryController.php     # ajout et affichage des entrées
└── Models/
    ├── MyUser.php              # utilisateur (accès PDO, table myusers)
    ├── Entry.php               # entrée (table entries)
    └── Poem.php                # poème (table poems)

database/migrations/            # myusers, entries, poems, ajout style/image
resources/views/
├── layouts/mainLayout.blade.php
├── signin / signup
├── account.blade.php           # accueil, poème, carnet
├── formentry.blade.php         # création d'une entrée
├── entrylist.blade.php         # lecture des entrées
└── formpassword.blade.php
public/
├── css/style.css
└── img/                        # painting.jpg, notebook.png, pen.png
routes/web.php
```

---

## Routes

### Publiques

| Méthode | URL            | Nom                 | Rôle                |
|---------|----------------|---------------------|---------------------|
| GET     | `/`, `/signin` | `view_signin`       | Page de connexion   |
| GET     | `/signup`      | `view_signup`       | Page d'inscription  |
| POST    | `/authenticate`| `user_authenticate` | Connexion           |
| POST    | `/adduser`     | `user_adduser`      | Création du compte  |

### Protégées (`/admin`, middlewares `auth.myuser` et `random.poem`)

| Méthode | URL                      | Nom                   | Rôle                      |
|---------|--------------------------|-----------------------|---------------------------|
| GET     | `/admin/account`         | `view_account`        | Page de compte            |
| GET     | `/admin/formpassword`    | `view_formpassword`   | Formulaire mot de passe   |
| POST    | `/admin/changepassword`  | `user_changepassword` | Changer le mot de passe   |
| POST    | `/admin/deleteuser`      | `user_deleteuser`     | Supprimer le compte       |
| POST    | `/admin/signout`         | `user_signout`        | Déconnexion               |
| POST    | `/admin/addentry`        | `user_addentry`       | Enregistrer une entrée    |
| POST    | `/admin/showentry`       | `user_showentry`      | Afficher ses entrées      |

---

## Base de données

| Table     | Colonnes principales                                        |
|-----------|-------------------------------------------------------------|
| `myusers` | `login`, `password` (haché avec `password_hash`)            |
| `entries` | `id`, `title`, `content`, `login` (clé étrangère), `style`, `image` |
| `poems`   | `id`, `content`, `author`                                   |

La clé étrangère `entries.login` est en `ON DELETE CASCADE` : supprimer un compte supprime ses entrées.
Les images ne sont, elles, pas supprimées avec le compte.

---

## Sécurité

- Mots de passe hachés (`password_hash` / `password_verify`).
- Requêtes SQL préparées (PDO) dans `MyUser`.
- Protection CSRF sur tous les formulaires (`@csrf`).
- Contenu des entrées échappé à l'affichage (`{{ }}`).
- Style validé côté serveur (`Rule::in`), image limitée à 4 Mo et aux formats image.

---

## Idées d'amélioration

- Modifier et supprimer une entrée.
- Recherche et tri des entrées.
- Laisser les utilisateurs ajouter des poèmes.

---

## Crédits

- Fond : *Amandier en fleurs*, Vincent van Gogh (domaine public).
