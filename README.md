# 🛒 Magasin — Application de Gestion de Ventes

Application web PHP/MySQL de gestion d'un magasin : articles, clients, utilisateurs et ventes.  
Développée dans le cadre du cours de **Informatique de Gestion — L2 ENEAM / UAC**.

---

## 📋 Fonctionnalités

- 🔐 Authentification (login / inscription)
- 👤 Gestion des utilisateurs
- 📦 Gestion des articles (code, désignation, prix, catégorie)
- 👥 Gestion des clients
- 🧾 Enregistrement et liste des ventes
- 🛍️ Effectuer une vente (calcul automatique du montant)

---

## 🗂️ Structure des fichiers

```
magasin/
├── config.php          # Connexion à la base de données
├── login.php           # Page de connexion
├── inscription.php     # Création de compte
├── accueil.php         # Page d'accueil avec menu de navigation
├── voirARTICLE.php     # Liste des articles
├── addARTICLE.php      # Ajouter un article
├── voirCLIENT.php      # Liste des clients
├── listeUSER.php       # Liste des utilisateurs
├── addUSER.php         # Ajouter un utilisateur
├── listeVENTE.php      # Liste des ventes/commandes
├── addVENTE.php        # Ajouter une vente manuellement
├── effectuerVENTE.php  # Effectuer une vente (avec calcul du montant)
└── style.css           # Feuille de styles
```

---

## 🗃️ Base de données

Nom de la base : `projetbdd`

| Table          | Colonnes principales                                          |
|----------------|---------------------------------------------------------------|
| `utilisateurs` | `id`, `login`, `password`                                     |
| `articles`     | `code_article`, `designation`, `prix`, `categorie`            |
| `commande`     | `code_commande`, `date_commande`, `code_client`, `montant`    |
| `contenir`     | `code_commande`, `code_article`, `quantite`                   |

---

## ⚙️ Installation locale (XAMPP)

1. Cloner ou télécharger le projet dans `htdocs/` :
   ```
   C:/xampp/htdocs/magasin/
   ```

2. Créer la base de données `projetbdd` dans phpMyAdmin et importer le fichier `.sql`.

3. Vérifier `config.php` :
   ```php
   $conn = new mysqli("localhost", "root", "", "projetbdd");
   ```

4. Accéder à l'application : [http://localhost/magasin/login.php](http://localhost/magasin/login.php)

---

## 🌐 Déploiement sur InfinityFree

1. Créer un compte sur [infinityfree.net](https://infinityfree.net) et créer un hosting account.

2. Dans **cPanel → MySQL Databases**, créer une base et un utilisateur MySQL.

3. Importer le fichier `.sql` via **phpMyAdmin**.

4. Modifier `config.php` avec les identifiants InfinityFree :
   ```php
   $conn = new mysqli("sqlXXX.epizy.com", "epiz_XXXXXXX", "mot_de_passe", "epiz_XXXXXXX_projetbdd");
   ```

5. Uploader tous les fichiers dans `htdocs/` via le **File Manager** ou **FileZilla (FTP)**.

6. ⚠️ Renommer tous les fichiers en **minuscules** (le serveur Linux est sensible à la casse) :
   - `addARTICLE.php` → `addarticle.php`
   - `listeUSER.php` → `listeuser.php`
   - etc.

7. Accéder via : `http://tonsite.infinityfreeapp.com/login.php`

---

## 🛠️ Technologies utilisées

- **PHP** (procédural, MySQLi)
- **MySQL**
- **HTML / CSS**
- Serveur local : **XAMPP**
- Hébergement : **InfinityFree**

---

## 👨‍💻 Auteur

Projet réalisé par **plateformeaugulienne**  
ENEAM — Université d'Abomey-Calavi (UAC)
