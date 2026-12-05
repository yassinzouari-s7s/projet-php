# Guide du projet eShop (boutique en ligne en PHP, MVC et AJAX)

## 1. Installation (XAMPP, environ 10 minutes)

1. Installer XAMPP (PHP 8.1 ou plus) et démarrer **Apache** et **MySQL**.
2. Copier le dossier `eshop` dans `C:\xampp\htdocs\`.
3. Ouvrir `http://localhost/phpmyadmin`, onglet **Importer**, choisir `database/eshop.sql`.
4. Si votre MySQL a un mot de passe : copier `.env.example` en `.env` et l'adapter.
5. Ouvrir `http://localhost/eshop/public/`.

| Compte de démonstration | E-mail | Mot de passe |
|---|---|---|
| Administrateur | admin@eshop.tn | Admin@2026 |
| Client | client@eshop.tn | Client@2026 |

Bootstrap est chargé depuis un CDN : il faut une connexion Internet.

## 2. L'architecture MVC

**Idée :** séparer les données, l'affichage et la logique qui les relie.

| Couche | Rôle | Ce qu'elle ne fait jamais | Dossier |
|---|---|---|---|
| **Model** | SQL et règles métier (stock, statuts) | Produire du HTML | `models/` |
| **View** | Afficher le HTML | Exécuter du SQL | `views/` |
| **Controller** | Lire la requête, valider, appeler le modèle, choisir la réponse | Écrire du SQL | `controllers/` |

### Le trajet d'une requête

```
Navigateur : index.php?r=product&id=3
   |
public/index.php          Front controller : session, autoload, erreurs
   |
routes/web.php + Router   "GET product" -> ProductController::show (+ CSRF, droits)
   |
ProductController::show   lit id=3
   |
Product::find(3)          requête préparée -> MySQL
   |
views/products/show.php   génère le HTML
   |
Navigateur
```

Exemple réel :

```php
// controllers/ProductController.php
$product = Product::find((int) ($_GET['id'] ?? 0)) ?? $this->notFound();  // Model
$this->view('products/show', ['product' => $product]);                    // View
```

### La structure

```
eshop/
├── public/        seul dossier destiné au navigateur (index.php, css, js, images)
├── config/        database.php (connexion PDO)
├── core/          Router, Controller (classe mère), Mailer, helpers
├── models/        User, Category, Product, Cart, Order
├── controllers/   Product, Cart, User, Order + 3 contrôleurs Admin
├── views/         layouts, products, cart, users, orders, admin
├── routes/        web.php (toutes les URL)
├── database/      eshop.sql
└── storage/mails/ copie des e-mails envoyés
```

Par rapport à votre structure initiale, ont été ajoutés : `core/` (code commun), `Category` et `Cart` (exigés par le cahier des charges) et les contrôleurs Admin (back office).

**Ajouter une page** : 1) une ligne dans `routes/web.php`, 2) une méthode dans un contrôleur, 3) au besoin une méthode dans un modèle, 4) une vue.

## 3. AJAX expliqué pas à pas

### 3.1 Le principe

Sans AJAX, chaque clic recharge **toute** la page. Avec AJAX, JavaScript envoie une requête en arrière-plan, reçoit des **données JSON** et modifie **seulement la partie concernée**.

```
Clic -> JavaScript (fetch) -> Router -> Controller -> Model -> BD
                                            |
Page mise à jour <- JavaScript <------- réponse JSON
```

En MVC, rien ne change côté serveur, sauf que le contrôleur répond avec `$this->json(...)` au lieu de `$this->view(...)`. La « vue » est alors construite par JavaScript.

### 3.2 `fetch`, `async`, `await`

```js
async function charger() {                 // async : la fonction peut attendre
  const response = await fetch('index.php?r=api/products'); // 1. envoyer et attendre
  const data = await response.json();      // 2. convertir le JSON en objet JS
  console.log(data.products);              // 3. utiliser les données
}
```

- `await` attend le résultat **sans bloquer** la page.
- `fetch` ne signale **pas** d'erreur pour un code 404 ou 422 : il faut tester `response.ok`.
- Un objet JS s'envoie avec `JSON.stringify(...)`. PHP le lit avec `php://input` (et non `$_POST`).

Toutes nos requêtes passent par une seule fonction, `api()`, dans `public/js/app.js` (principe DRY).

### 3.3 L'API REST

| Méthode | Route (`?r=`) | Effet | Contrôleur |
|---|---|---|---|
| GET | `api/products&q=&category=&promo=&sort=` | Chercher | `ProductController::apiList` |
| GET | `api/check-email&email=` | E-mail libre ? | `UserController::apiCheckEmail` |
| GET | `api/cart` | Lire le panier | `CartController::apiShow` |
| POST | `api/cart` | Ajouter | `apiAdd` |
| PUT | `api/cart` | Changer la quantité | `apiUpdate` |
| DELETE | `api/cart` | Retirer | `apiRemove` |

La même URL `api/cart` fait des actions différentes selon la **méthode HTTP** : c'est l'esprit REST. Codes utilisés : 200 (réussi), 403 (jeton CSRF invalide), 404 (route inconnue), 422 (donnée refusée), 500 (erreur serveur).

### 3.4 Exemple complet : « Ajouter au panier »

**1. La vue** place l'identifiant du produit sur le bouton :
```html
<button class="add-to-cart" data-id="3">Ajouter au panier</button>
```
**2. JavaScript** intercepte le clic et envoie la requête :
```js
const cart = await api('api/cart', { method: 'POST', body: { id: 3, quantity: 1 } });
```
**3. La route** : `$r->add('POST', 'api/cart', 'CartController', 'apiAdd');`

**4. Le contrôleur** lit le JSON, appelle le modèle `Cart::add`, répond en JSON.

**5. Le modèle** vérifie le produit et le stock, puis enregistre dans `$_SESSION['cart']`.

**6. La réponse** :
```json
{ "items": [ { "id": 3, "name": "...", "price": 749, "quantity": 1, "amount": 749 } ], "total": 749, "count": 1 }
```
**7. JavaScript** met à jour le compteur et affiche un message, sans rechargement.

Le navigateur n'envoie jamais le **prix** : le serveur le lit dans la base. Sinon un client pourrait le modifier.

### 3.5 Les autres usages

- **Recherche instantanée** : `debounce` attend 300 ms après la dernière frappe pour éviter une requête par lettre. `lastRequest` ignore les réponses arrivées trop tard.
- **Panier** : la fonction `render(cart)` redessine le tableau à partir du JSON.
- **E-mail à l'inscription** : indication immédiate ; PHP revérifie à la validation.
- **Sécurité** : l'en-tête `X-CSRF-Token` accompagne les requêtes ; `textContent` empêche l'injection de HTML.

### 3.6 Déboguer

`F12` → onglet **Réseau** → filtre **Fetch/XHR** → cliquer sur une requête : on voit la méthode, le code, les données envoyées et la réponse. Les erreurs JavaScript sont dans l'onglet **Console**. C'est aussi un bon moment à montrer dans la vidéo.

## 4. Modélisation UML et base de données

Les diagrammes `mermaid` s'affichent sur GitHub ou sur mermaid.live (à exporter en image pour le PPT).

### Cas d'utilisation
```mermaid
flowchart LR
  V[Visiteur] --> A(Consulter et chercher des produits)
  V --> B(Gérer son panier)
  V --> C(S'inscrire)
  Cl[Client] -->|hérite du visiteur| V
  Cl --> D(Passer une commande)
  Cl --> E(Suivre ses commandes)
  Ad[Administrateur] --> F(S'authentifier)
  Ad --> G(Gérer produits et catégories)
  Ad --> H(Valider les commandes et notifier par e-mail)
```

### Diagramme de classes (domaine)
```mermaid
classDiagram
  class User { id; name; email; password; role }
  class Category { id; code; name; description }
  class Product { id; reference; name; stock; price; photo; is_available; is_promo }
  class Order { id; total; address; phone; status; delivery_date; created_at }
  class OrderItem { product_name; price; quantity }
  Category "1" --> "*" Product
  User "1" --> "*" Order
  Order "1" *-- "1..*" OrderItem
  Product "0..1" --> "*" OrderItem
```

### Séquence : passer et valider une commande
```mermaid
sequenceDiagram
  Client->>OrderController: checkout(adresse, téléphone)
  OrderController->>Cart: details()
  OrderController->>Order: create() en transaction
  Order->>BD: insérer commande et lignes, diminuer le stock
  Admin->>AdminOrderController: valider(date de livraison)
  AdminOrderController->>Order: changeStatus(validee)
  AdminOrderController->>Mailer: send(e-mail au client)
```

### Modèle relationnel
- users(**id**, name, email, password, role, created_at)
- categories(**id**, code, name, description)
- products(**id**, #category_id, reference, name, description, stock, price, photo, is_available, is_promo)
- orders(**id**, #user_id, total, address, phone, status, delivery_date, created_at)
- order_items(**id**, #order_id, #product_id, product_name, price, quantity)

`order_items` recopie le nom et le prix : une ancienne commande ne change pas si le produit change.

## 5. Bonnes pratiques

**Appliquées** : MVC, `strict_types`, typage, PDO avec requêtes préparées, `password_hash`, échappement XSS (`e()`), jeton CSRF, `session_regenerate_id`, cookies HttpOnly/SameSite, validation côté serveur, transactions, upload contrôlé, erreurs journalisées, `.env` et `.gitignore`, autoload.

**Non appliquées (choix pour tenir le délai)** : Composer et namespaces PSR-4, dossier `src/` avec couches Service/Repository, tests PHPUnit, PHPStan, CI/CD. À citer comme **perspectives** dans la présentation. En soutenance : mettre `APP_DEBUG=0` correspond au mode production.

**E-mail** : XAMPP n'a pas de serveur mail configuré. Chaque message est donc archivé dans `storage/mails/` (à ouvrir dans le navigateur pour la démo). Pour un envoi réel, utiliser PHPMailer avec un compte SMTP dans `core/Mailer.php`.

## 6. Tâches, étapes et planning (binôme, 1 semaine)

Le code de base est écrit ; il reste à l'installer, le comprendre, le personnaliser et le livrer.

| Jour | Binôme A (front office) | Binôme B (back office) |
|---|---|---|
| 1 | Installer, tester le parcours client | Installer, tester le parcours admin |
| 2 | Lire `index.php`, `Router`, `ProductController` | Lire les modèles et `eshop.sql` |
| 3 | Étudier `app.js` (section 3) avec F12 | Étudier commandes, transactions, e-mail |
| 4 | Vraies photos, couleurs, nom de la boutique | Vraies données produits, PHPMailer (option) |
| 5 | Diagrammes UML et captures | Présentation PPT |
| 6 | Vidéo de 5 à 10 minutes (à deux) | idem |
| 7 | Répétition et dépôt | idem |

Échangez ensuite vos rôles d'explication : chacun doit pouvoir répondre sur tout.

**Idées en plus (si le temps le permet)** : pagination, ancien prix barré pour les promotions, liste de favoris, avis clients, graphique des ventes.

### Tests à faire avant le rendu
- [ ] Visiteur : recherche, filtres, panier
- [ ] Inscription, connexion, commande
- [ ] Quantité supérieure au stock refusée
- [ ] Admin : ajouter, modifier, supprimer produit (avec photo) et catégorie
- [ ] Valider une commande et ouvrir l'e-mail
- [ ] Affichage sur petit écran

### Scénario de la vidéo
1. Présentation et architecture (1 min) 2. Visiteur et recherche AJAX (2 min) 3. Panier et commande (2 min) 4. Back office et e-mail (2 min) 5. Code MVC et onglet Réseau (1 à 2 min)

### Livrable
Une archive nommée `section-projet_id.zip` contenant le projet web, la présentation PPT et la vidéo.
