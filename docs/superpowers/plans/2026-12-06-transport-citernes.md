# Transport Citernes — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Construire une application web Laravel de gestion du transport des citernes de carburant : enregistrement des transports multi-stations, suivi financier (avoir = total transports − dépenses), bibliothèque de justificatifs, exports PDF/Excel, PWA installable.

**Architecture:** Monolithe Laravel 12 avec Blade + Tailwind CSS + Alpine.js. Toute la logique métier passe par des Services (FinancialCalculator, TransportService, ExportService). Les montants sont stockés en BIGINT FCFA entiers — zéro décimale. Les opérations financières sont protégées par des transactions DB et des SoftDeletes.

**Tech Stack:** Laravel 12, PHP 8.3+, MySQL 8.0+, Tailwind CSS 3, Alpine.js 3, Spatie Laravel Permission, Barryvdh/laravel-dompdf, Maatwebsite/Laravel-Excel, Intervention Image, Chart.js.

**Spec:** `docs/01-cahier-des-charges.md`

## Global Constraints

- Montants financiers : BIGINT en FCFA entiers, jamais de float, jamais de DECIMAL
- SoftDeletes obligatoires sur toutes les tables financières
- Transactions DB pour toute opération touchant plusieurs tables financières
- Gestionnaire : modification autorisée 24h après création ; au-delà, admin uniquement avec justification
- Avoir global unique (pas d'avoir par station) : `AVOIR = Σ transports − Σ frais_route − Σ gasoil − Σ dépenses_supp`
- Tarifs historisés : chaque allocation stocke `rate_snapshot` et `amount_calculated` au moment de la saisie
- Langue : français, Devise : FCFA, Format date : d/m/Y (PHP) → JJ/MM/AAAA (affichage)
- Offline : consultation uniquement (Service Worker cache les assets statiques + page offline)
- Toute suppression d'opération financière = annulation avec motif, jamais de delete physique

## Review Focus

1. **Double déduction** — Une dépense enregistrée deux fois réduirait l'avoir de façon silencieuse : vérifier que chaque POST dépense est idempotent via idempotency key ou confirmation UI.
2. **Tarif modifié après transport** — Modifier le tarif d'une station ne doit jamais recalculer les allocations passées : tester qu'une allocation existante conserve son `rate_snapshot` original.
3. **Dépassement de volume** — Si `Σ volumes_stations > volume_total_camion`, l'enregistrement doit être bloqué côté serveur (pas seulement côté Alpine.js) : tester la validation FormRequest.
4. **Fenêtre de modification 24h** — Un gestionnaire ne doit pas pouvoir modifier via appel API direct après 24h : tester la Policy avec un transport créé à `now() - 25 heures`.
5. **Avoir négatif** — Si les dépenses dépassent les transports, l'avoir est négatif : afficher une alerte rouge, ne pas bloquer l'enregistrement. Tester l'affichage avec données négatives.

---

## File Map

```
Créer (projet Laravel vierge) :
├── app/Http/Controllers/
│   ├── Auth/LoginController.php
│   ├── DashboardController.php
│   ├── StationController.php
│   ├── TransportController.php
│   ├── ExpenseController.php
│   ├── DocumentController.php
│   ├── ReportController.php
│   ├── UserController.php
│   └── SettingsController.php
├── app/Http/Requests/
│   ├── StoreTransportRequest.php
│   ├── StoreAllocationRequest.php
│   ├── StoreExpenseRequest.php
│   └── StoreStationRequest.php
├── app/Http/Middleware/
│   └── CheckEditWindow.php
├── app/Models/
│   ├── Station.php
│   ├── TransportOperation.php
│   ├── TransportAllocation.php
│   ├── RouteExpense.php
│   ├── FuelExpense.php
│   ├── TransportExpense.php
│   ├── ExpenseCategory.php
│   ├── Document.php
│   └── AuditLog.php
├── app/Services/
│   ├── FinancialCalculator.php
│   ├── TransportService.php
│   ├── ExportService.php
│   └── DocumentService.php
├── app/Observers/
│   ├── TransportObserver.php
│   └── ExpenseObserver.php
├── app/Policies/
│   └── TransportPolicy.php
├── app/Exports/
│   ├── FinancialExport.php
│   └── TransportDetailExport.php
├── database/migrations/ (10 fichiers, voir tâches)
├── database/seeders/
│   ├── RolePermissionSeeder.php
│   └── AdminUserSeeder.php
├── resources/views/
│   ├── layouts/{app,auth,print}.blade.php
│   ├── components/{sidebar,topbar,kpi-card,data-table,modal}.blade.php
│   ├── dashboard/index.blade.php
│   ├── transports/{index,create,edit,show}.blade.php
│   ├── expenses/{index,create}.blade.php
│   ├── documents/{index,show}.blade.php
│   ├── stations/{index,create,edit}.blade.php
│   ├── reports/index.blade.php
│   ├── users/{index,create,edit}.blade.php
│   ├── settings/index.blade.php
│   └── auth/login.blade.php
├── public/{manifest.json,sw.js,offline.html,icons/}
└── tests/Feature/
    ├── FinancialCalculatorTest.php
    ├── TransportAllocationTest.php
    ├── PermissionTest.php
    └── ExportTest.php
```

---

### Task 1: Création du projet Laravel et configuration de base

**Files:**
- Create: `composer.json` (via `composer create-project`)
- Create: `.env` (depuis `.env.example`)
- Create: `tailwind.config.js`
- Create: `vite.config.js`
- Create: `resources/css/app.css`
- Create: `resources/js/app.js`

**Interfaces:**
- Produces: projet Laravel 12 fonctionnel, base de données connectée, Tailwind compilé

- [ ] **Step 1: Créer le projet Laravel 12**

```bash
cd "c:\Users\DELL\app ib"
composer create-project laravel/laravel . "^12.0"
```

- [ ] **Step 2: Installer les dépendances PHP**

```bash
composer require spatie/laravel-permission
composer require barryvdh/laravel-dompdf
composer require maatwebsite/excel
composer require intervention/image-laravel
```

- [ ] **Step 3: Installer les dépendances JS**

```bash
npm install
npm install -D tailwindcss @tailwindcss/forms @tailwindcss/typography autoprefixer
npx tailwindcss init -p
```

- [ ] **Step 4: Configurer `tailwind.config.js`**

Contenu `content` : `["./resources/**/*.blade.php", "./resources/**/*.js"]`. Ajouter plugins `@tailwindcss/forms`.

- [ ] **Step 5: Configurer `resources/css/app.css`**

```css
@tailwind base;
@tailwind components;
@tailwind utilities;
```

- [ ] **Step 6: Configurer `vite.config.js`** pour inclure `resources/css/app.css` et `resources/js/app.js` avec le plugin Laravel.

- [ ] **Step 7: Installer Alpine.js**

```bash
npm install alpinejs
```

Dans `resources/js/app.js` : `import Alpine from 'alpinejs'; window.Alpine = Alpine; Alpine.start();`

- [ ] **Step 8: Configurer `.env`**

```
APP_NAME="Transport Citernes"
APP_LOCALE=fr
DB_CONNECTION=mysql
DB_DATABASE=transport_citernes
FILESYSTEM_DISK=local
```

- [ ] **Step 9: Créer la base de données et vérifier la connexion**

```bash
php artisan migrate
```
Attendu : tables `migrations` et `failed_jobs` créées.

- [ ] **Step 10: Compiler les assets**

```bash
npm run build
```
Attendu : dossier `public/build/` créé sans erreur.

- [ ] **Step 11: Publier les configurations Spatie et Excel**

```bash
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan vendor:publish --tag="excel-config"
```

- [ ] **Step 12: Commit**

```bash
git init
git add .
git commit -m "feat: initialisation projet Laravel 12 avec Tailwind, Alpine.js et dépendances"
```

---

### Task 2: Authentification, rôles et permissions

**Files:**
- Create: `database/migrations/*_create_permission_tables.php` (Spatie, déjà publié)
- Create: `database/seeders/RolePermissionSeeder.php`
- Create: `database/seeders/AdminUserSeeder.php`
- Create: `app/Http/Controllers/Auth/LoginController.php`
- Create: `resources/views/auth/login.blade.php`
- Create: `resources/views/layouts/auth.blade.php`
- Create: `app/Http/Middleware/CheckEditWindow.php`
- Modify: `routes/web.php`
- Modify: `app/Models/User.php`
- Create: `tests/Feature/PermissionTest.php`

**Interfaces:**
- Consumes: projet Laravel configuré (Task 1)
- Produces:
  - `Auth::user()` avec méthodes Spatie (`hasRole()`, `can()`)
  - Rôles : `admin`, `gestionnaire`, `comptable`
  - Middleware `role:admin` et `role:admin|gestionnaire` disponibles
  - Middleware `CheckEditWindow` : vérifie que `created_at > now() - 24h` pour gestionnaire

- [ ] **Step 1: Écrire le test d'authentification**

```php
// tests/Feature/PermissionTest.php
test('admin peut accéder au dashboard', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin)->get('/dashboard')->assertStatus(200);
});

test('gestionnaire ne peut pas accéder à gestion utilisateurs', function () {
    $gestionnaire = User::factory()->create();
    $gestionnaire->assignRole('gestionnaire');
    $this->actingAs($gestionnaire)->get('/users')->assertStatus(403);
});

test('visiteur non connecté redirigé vers login', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});
```

- [ ] **Step 2: Exécuter pour vérifier l'échec**

```bash
php artisan test --filter=PermissionTest
```
Attendu : FAIL (routes inexistantes)

- [ ] **Step 3: Exécuter les migrations Spatie**

```bash
php artisan migrate
```

- [ ] **Step 4: Créer `RolePermissionSeeder`**

Rôles : `admin`, `gestionnaire`, `comptable`.
Permissions admin : toutes.
Permissions gestionnaire : `transport.create`, `transport.edit-own`, `expense.create`, `document.upload`, `station.view`.
Permissions comptable : `transport.view`, `expense.view`, `report.export`.

- [ ] **Step 5: Créer `AdminUserSeeder`**

Créer un utilisateur admin avec email `admin@transport.local` et mot de passe `password` assigné au rôle `admin`.

- [ ] **Step 6: Exécuter les seeders**

```bash
php artisan db:seed --class=RolePermissionSeeder
php artisan db:seed --class=AdminUserSeeder
```

- [ ] **Step 7: Implémenter `LoginController`** avec méthodes `showLoginForm()` et `login()` utilisant `Auth::attempt()`. Rediriger vers `/dashboard` après succès.

- [ ] **Step 8: Créer `CheckEditWindow` middleware**

Logique : si `Auth::user()->hasRole('gestionnaire')` ET `$record->created_at < now()->subHours(24)` → `abort(403, 'Délai de modification dépassé.')`.

- [ ] **Step 9: Créer les vues `auth/login.blade.php` et `layouts/auth.blade.php`** — formulaire simple email + mot de passe avec Tailwind, logo de l'app.

- [ ] **Step 10: Définir les routes dans `routes/web.php`**

```php
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // routes protégées par rôle ajoutées dans les tâches suivantes
});
```

- [ ] **Step 11: Exécuter les tests**

```bash
php artisan test --filter=PermissionTest
```
Attendu : PASS

- [ ] **Step 12: Commit**

```bash
git add .
git commit -m "feat: authentification, rôles admin/gestionnaire/comptable, middleware fenêtre 24h"
```

---

### Task 3: Layout principal et composants UI

**Files:**
- Create: `resources/views/layouts/app.blade.php`
- Create: `resources/views/layouts/print.blade.php`
- Create: `resources/views/components/sidebar.blade.php`
- Create: `resources/views/components/topbar.blade.php`
- Create: `resources/views/components/kpi-card.blade.php`
- Create: `resources/views/components/data-table.blade.php`
- Create: `resources/views/components/modal.blade.php`
- Create: `resources/views/dashboard/index.blade.php` (placeholder)

**Interfaces:**
- Consumes: Tailwind + Alpine.js compilés (Task 1), Auth (Task 2)
- Produces: layout `@extends('layouts.app')` utilisable par toutes les vues suivantes. Composants `<x-kpi-card>`, `<x-data-table>`, `<x-modal>`.

- [ ] **Step 1: Implémenter `layouts/app.blade.php`**

Structure : sidebar fixe 256px (desktop) + main flex. Sur mobile : sidebar en drawer Alpine.js (état `open`, toggle au clic hamburger). Inclure `@vite(['resources/css/app.css', 'resources/js/app.js'])`. Section `@yield('content')`.

- [ ] **Step 2: Implémenter `components/sidebar.blade.php`**

Navigation groupée (voir ci-dessous). Liens actifs via `request()->routeIs()`.
```
PRINCIPAL : Dashboard, Transports, Dépenses, Avoirs
GESTION : Stations, Justificatifs, Rapports
ADMIN (si hasRole admin) : Utilisateurs, Paramètres, Audit
```

- [ ] **Step 3: Implémenter `components/kpi-card.blade.php`**

Props : `title`, `value`, `icon`, `color` (`blue|green|red|orange`). Affiche une card avec titre, valeur formatée en FCFA (helper `formatFcfa()`), et couleur de bordure gauche.

- [ ] **Step 4: Créer le helper `formatFcfa(int $amount): string`** dans `app/Helpers/helpers.php` : retourne `number_format($amount, 0, ',', ' ') . ' FCFA'`. Autoloader dans `composer.json`.

- [ ] **Step 5: Implémenter `components/modal.blade.php`**

Alpine.js `x-data="{ open: false }"`, slot pour le contenu, overlay sombre.

- [ ] **Step 6: Créer `dashboard/index.blade.php`** (placeholder avec `<x-kpi-card>` exemple). Vérifier que la page se charge.

- [ ] **Step 7: Vérifier manuellement sur navigateur**

```bash
php artisan serve
```
Naviguer vers `http://localhost:8000/login`, se connecter en admin, vérifier dashboard, sidebar, responsive sur 375px.

- [ ] **Step 8: Commit**

```bash
git add .
git commit -m "feat: layout principal sidebar+topbar, composants KPI card et modal"
```

---

### Task 4: Gestion des stations

**Files:**
- Create: `database/migrations/*_create_stations_table.php`
- Create: `app/Models/Station.php`
- Create: `app/Http/Controllers/StationController.php`
- Create: `app/Http/Requests/StoreStationRequest.php`
- Create: `resources/views/stations/{index,create,edit}.blade.php`
- Modify: `routes/web.php`

**Interfaces:**
- Consumes: layout (Task 3), Auth + rôles (Task 2)
- Produces: `Station::active()` scope, `Station::all()` pour sélecteurs dans formulaire transport

- [ ] **Step 1: Écrire le test de gestion des stations**

```php
test('admin peut créer une station', function () {
    $admin = User::factory()->create()->assignRole('admin');
    $this->actingAs($admin)
        ->post('/stations', ['name' => 'Station Belleville', 'city' => 'Belleville', 'status' => 'active'])
        ->assertRedirect('/stations');
    $this->assertDatabaseHas('stations', ['name' => 'Station Belleville']);
});

test('station inactive nexiste pas dans le sélecteur de transport', function () {
    Station::factory()->create(['status' => 'inactive']);
    $this->assertEquals(0, Station::active()->count());
});
```

- [ ] **Step 2: Exécuter pour vérifier l'échec**

```bash
php artisan test --filter=StationTest
```

- [ ] **Step 3: Créer la migration `stations`**

Colonnes : `id`, `name` (string 150, NOT NULL), `city` (string 100, NOT NULL), `address` (text, nullable), `status` (enum `active|inactive`, default `active`), `created_by` (unsignedBigInteger nullable), `timestamps`, `softDeletes`.

- [ ] **Step 4: Exécuter la migration**

```bash
php artisan migrate
```

- [ ] **Step 5: Implémenter `Station` model**

Fillable : `name`, `city`, `address`, `status`, `created_by`. Scope `scopeActive` : `where('status', 'active')`. SoftDeletes. Cast `status` en string.

- [ ] **Step 6: Implémenter `StoreStationRequest`**

Règles : `name` required|string|max:150, `city` required|string|max:100, `address` nullable|string, `status` required|in:active,inactive.

- [ ] **Step 7: Implémenter `StationController`** avec méthodes `index`, `create`, `store`, `edit`, `update`, `destroy`. Protéger par `role:admin`. Dans `store` et `update` : affecter `created_by = Auth::id()`.

- [ ] **Step 8: Créer les vues stations** — tableau paginé dans `index`, formulaires Tailwind dans `create` et `edit`.

- [ ] **Step 9: Exécuter les tests**

```bash
php artisan test --filter=StationTest
```
Attendu : PASS

- [ ] **Step 10: Commit**

```bash
git add .
git commit -m "feat: gestion des stations CRUD, scope active, admin uniquement"
```

---

### Task 5: FinancialCalculator — cœur des calculs

**Files:**
- Create: `app/Services/FinancialCalculator.php`
- Create: `tests/Feature/FinancialCalculatorTest.php`

**Interfaces:**
- Consumes: rien (service pur)
- Produces:
  - `FinancialCalculator::allocationAmount(int $volume, int $ratePerLiter): int`
  - `FinancialCalculator::transportTotal(array $allocations): int` où chaque item a `amount_calculated`
  - `FinancialCalculator::avoir(int $totalTransports, int $totalRoute, int $totalFuel, int $totalOther): int`
  - `FinancialCalculator::globalTotals(array $filters): array` retourne `['transports', 'route', 'fuel', 'other', 'avoir']`

- [ ] **Step 1: Écrire les tests avec les données réelles du cahier**

```php
// tests/Feature/FinancialCalculatorTest.php
test('calcul allocation : volume × tarif en entier FCFA', function () {
    expect(FinancialCalculator::allocationAmount(9000, 19))->toBe(171000);
    expect(FinancialCalculator::allocationAmount(6000, 15))->toBe(90000);
    expect(FinancialCalculator::allocationAmount(4000, 15))->toBe(60000);
});

test('total transport = somme des allocations', function () {
    $allocations = [
        ['amount_calculated' => 171000],
        ['amount_calculated' => 90000],
        ['amount_calculated' => 60000],
    ];
    expect(FinancialCalculator::transportTotal($allocations))->toBe(321000);
});

test('avoir intermédiaire du cahier réel', function () {
    // 1 489 000 − 90 000 − 432 000 − 263 000 = 704 000
    expect(FinancialCalculator::avoir(1489000, 90000, 432000, 263000))->toBe(704000);
});

test('avoir final du cahier réel', function () {
    // 1 774 000 − 120 000 − 432 000 − 465 000 = 757 000
    expect(FinancialCalculator::avoir(1774000, 120000, 432000, 465000))->toBe(757000);
});

test('avoir négatif si dépenses supérieures aux transports', function () {
    expect(FinancialCalculator::avoir(100000, 50000, 60000, 20000))->toBe(-30000);
});

test('pas darrondi flottant', function () {
    // multiplication entière, jamais de float
    expect(FinancialCalculator::allocationAmount(9000, 15))->toBe(135000);
    expect(is_int(FinancialCalculator::allocationAmount(9000, 15)))->toBeTrue();
});
```

- [ ] **Step 2: Exécuter pour vérifier l'échec**

```bash
php artisan test --filter=FinancialCalculatorTest
```

- [ ] **Step 3: Implémenter `FinancialCalculator`**

```php
// app/Services/FinancialCalculator.php
class FinancialCalculator
{
    public static function allocationAmount(int $volume, int $ratePerLiter): int
    {
        return $volume * $ratePerLiter; // multiplication entière
    }

    public static function transportTotal(array $allocations): int
    {
        return array_sum(array_column($allocations, 'amount_calculated'));
    }

    public static function avoir(int $totalTransports, int $totalRoute, int $totalFuel, int $totalOther): int
    {
        return $totalTransports - $totalRoute - $totalFuel - $totalOther;
    }

    public static function globalTotals(array $filters = []): array
    {
        // Requêtes agrégées sur les tables financières selon les filtres (période, station)
        // Retourne ['transports' => int, 'route' => int, 'fuel' => int, 'other' => int, 'avoir' => int]
    }
}
```

- [ ] **Step 4: Exécuter les tests**

```bash
php artisan test --filter=FinancialCalculatorTest
```
Attendu : tous PASS, notamment les deux assertions du cahier réel.

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "feat: FinancialCalculator — calculs validés avec données cahier (704k et 757k)"
```

---

### Task 6: Opérations de transport

**Files:**
- Create: `database/migrations/*_create_transport_operations_table.php`
- Create: `database/migrations/*_create_transport_allocations_table.php`
- Create: `app/Models/TransportOperation.php`
- Create: `app/Models/TransportAllocation.php`
- Create: `app/Services/TransportService.php`
- Create: `app/Http/Controllers/TransportController.php`
- Create: `app/Http/Requests/StoreTransportRequest.php`
- Create: `app/Policies/TransportPolicy.php`
- Create: `resources/views/transports/{index,create,edit,show}.blade.php`
- Create: `tests/Feature/TransportAllocationTest.php`
- Modify: `routes/web.php`

**Interfaces:**
- Consumes: `FinancialCalculator::allocationAmount()` (Task 5), `Station::active()` (Task 4)
- Produces:
  - `TransportOperation` model avec relation `hasMany(TransportAllocation::class)`
  - `TransportService::create(array $data, array $allocations): TransportOperation`
  - `TransportService::cancel(TransportOperation $op, string $reason): void`

- [ ] **Step 1: Écrire les tests d'allocation**

```php
// tests/Feature/TransportAllocationTest.php
test('enregistrement transport 3 stations calcule correctement', function () {
    $stations = Station::factory()->count(3)->create();
    $data = ['date' => '2026-11-10', 'total_volume' => 19000, ...];
    $allocations = [
        ['station_id' => $stations[0]->id, 'volume' => 9000, 'rate_per_liter' => 19],
        ['station_id' => $stations[1]->id, 'volume' => 6000, 'rate_per_liter' => 15],
        ['station_id' => $stations[2]->id, 'volume' => 4000, 'rate_per_liter' => 15],
    ];
    $transport = TransportService::create($data, $allocations);
    expect($transport->total_amount)->toBe(321000);
    expect($transport->allocations->sum('amount_calculated'))->toBe(321000);
    expect($transport->allocations[0]->amount_calculated)->toBe(171000);
});

test('dépassement volume bloqué par FormRequest', function () {
    $this->actingAs(User::factory()->create()->assignRole('gestionnaire'))
        ->post('/transports', [
            'total_volume' => 10000,
            'allocations' => [['volume' => 11000, 'rate_per_liter' => 15, 'station_id' => 1]],
        ])
        ->assertSessionHasErrors('allocations');
});

test('tarif snapshot préservé après modification du tarif de la station', function () {
    $transport = TransportOperation::factory()->create();
    $allocation = $transport->allocations->first();
    $originalRate = $allocation->rate_snapshot;
    // modifier le tarif courant de la station
    $allocation->station->update(['default_rate' => 999]);
    // le snapshot ne change pas
    expect($allocation->fresh()->rate_snapshot)->toBe($originalRate);
});
```

- [ ] **Step 2: Exécuter pour vérifier l'échec**

```bash
php artisan test --filter=TransportAllocationTest
```

- [ ] **Step 3: Créer la migration `transport_operations`**

Colonnes : `id`, `reference` (string 20, unique, généré automatiquement : `TR-YYYYMM-XXXX`), `date` (date), `total_volume` (integer NOT NULL), `total_amount` (bigInteger NOT NULL default 0), `supplier` (string nullable), `truck_plate` (string nullable), `driver_name` (string nullable), `notes` (text nullable), `status` (enum `draft|confirmed|cancelled` default `draft`), `cancelled_at` (timestamp nullable), `cancellation_reason` (text nullable), `created_by` (unsignedBigInteger), `updated_by` (unsignedBigInteger nullable), `timestamps`, `softDeletes`.

- [ ] **Step 4: Créer la migration `transport_allocations`**

Colonnes : `id`, `transport_operation_id` (FK), `station_id` (FK), `volume` (integer NOT NULL), `rate_snapshot` (integer NOT NULL — tarif au moment de la saisie en FCFA/L), `amount_calculated` (bigInteger NOT NULL — `volume × rate_snapshot`), `timestamps`. Pas de softDeletes (cascade delete avec l'opération parente).

- [ ] **Step 5: Exécuter les migrations**

```bash
php artisan migrate
```

- [ ] **Step 6: Implémenter les modèles `TransportOperation` et `TransportAllocation`**

`TransportOperation` : `hasMany(TransportAllocation)`, auto-génération de `reference` dans `boot()`. `TransportAllocation` : `belongsTo(TransportOperation)`, `belongsTo(Station)`. Cast `amount_calculated` et `rate_snapshot` en integer.

- [ ] **Step 7: Implémenter `TransportService::create()`**

Dans une transaction DB : créer `TransportOperation`, pour chaque allocation calculer `amount_calculated = FinancialCalculator::allocationAmount(volume, rate)`, créer `TransportAllocation` avec `rate_snapshot = rate`. Mettre à jour `transport.total_amount = sum(amount_calculated)`.

- [ ] **Step 8: Implémenter `StoreTransportRequest`**

Validation : `date` required|date, `total_volume` required|integer|min:1, `allocations` required|array|min:1, `allocations.*.station_id` exists:stations,id, `allocations.*.volume` integer|min:1, `allocations.*.rate_per_liter` integer|min:1. Rule personnalisée : `sum(allocations.*.volume) <= total_volume`.

- [ ] **Step 9: Implémenter `TransportPolicy`**

`update()` : si rôle gestionnaire, vérifier `$transport->created_at > now()->subHours(24)`. Admin : toujours autorisé.

- [ ] **Step 10: Implémenter `TransportController`** avec méthodes `index`, `create`, `store`, `show`, `edit`, `update`, `cancel`.

- [ ] **Step 11: Créer la vue `transports/create.blade.php` avec formulaire Alpine.js dynamique**

Données Alpine : `{ totalVolume: 0, lines: [], get totalAllocated() { return lines.sum('volume') }, get remaining() { return totalVolume - totalAllocated }, get globalAmount() { return lines.sum(l => l.volume * l.rate) } }`. Bouton "Ajouter une station". Alerte rouge si `remaining < 0`. Montant par ligne calculé en temps réel. Affichage du total global en FCFA.

- [ ] **Step 12: Exécuter les tests**

```bash
php artisan test --filter=TransportAllocationTest
```
Attendu : PASS

- [ ] **Step 13: Commit**

```bash
git add .
git commit -m "feat: transport multi-stations, calcul automatique, snapshot tarif, policy 24h"
```

---

### Task 7: Tableau financier et gestion des dépenses

**Files:**
- Create: `database/migrations/*_create_expense_categories_table.php`
- Create: `database/migrations/*_create_route_expenses_table.php`
- Create: `database/migrations/*_create_fuel_expenses_table.php`
- Create: `database/migrations/*_create_transport_expenses_table.php`
- Create: `app/Models/{ExpenseCategory,RouteExpense,FuelExpense,TransportExpense}.php`
- Create: `app/Http/Controllers/ExpenseController.php`
- Create: `app/Http/Requests/StoreExpenseRequest.php`
- Create: `database/seeders/ExpenseCategorySeeder.php`
- Create: `resources/views/expenses/{index,create}.blade.php`
- Modify: `app/Services/FinancialCalculator.php` (méthode `globalTotals`)

**Interfaces:**
- Consumes: `TransportOperation` (Task 6), `Station` (Task 4), `FinancialCalculator` (Task 5)
- Produces: vue tableau financier reproduisant le cahier : Date | Transport | Frais de route | Gasoil | Dépenses transport | Avoir

- [ ] **Step 1: Créer les migrations des tables de dépenses**

`expense_categories` : `id`, `name`, `color` (hex, pour affichage), `created_by`, `timestamps`, `softDeletes`.

`route_expenses` : `id`, `transport_operation_id` (FK nullable), `date`, `amount` (bigInteger), `label` (string), `notes` (text nullable), `created_by`, `timestamps`, `softDeletes`.

`fuel_expenses` : `id`, `transport_operation_id` (FK nullable), `date`, `amount` (bigInteger NOT NULL), `label` (string), `notes` (text nullable), `created_by`, `timestamps`, `softDeletes`.

`transport_expenses` : `id`, `expense_category_id` (FK), `transport_operation_id` (FK nullable), `station_id` (FK nullable), `date`, `amount` (bigInteger), `label` (string NOT NULL), `notes` (text nullable), `created_by`, `timestamps`, `softDeletes`.

- [ ] **Step 2: Exécuter les migrations**

```bash
php artisan migrate
```

- [ ] **Step 3: Implémenter les modèles**

Chaque modèle : fillable, SoftDeletes, relations `belongsTo(TransportOperation)` et `belongsTo(Station)` (nullable). Cast `amount` en integer.

- [ ] **Step 4: Implémenter `FinancialCalculator::globalTotals(array $filters)`**

Agréger depuis la DB :
```php
$transports = TransportOperation::confirmed()->filterBy($filters)->sum('total_amount');
$route = RouteExpense::filterBy($filters)->sum('amount');
$fuel = FuelExpense::filterBy($filters)->sum('amount');
$other = TransportExpense::filterBy($filters)->sum('amount');
return ['transports' => $transports, 'route' => $route, 'fuel' => $fuel, 'other' => $other, 'avoir' => self::avoir($transports, $route, $fuel, $other)];
```

- [ ] **Step 5: Écrire le test du tableau financier**

```php
test('tableau financier calcule les totaux du cahier réel', function () {
    // Recréer exactement les données du cahier manuscrit
    // Transports : 317k + 295k + 817k + 285k + 285k (période 1)
    // Frais route : 30k + 30k + 30k = 90k
    // Gasoil : 155k + 122k + 155k = 432k
    // Dépenses supp : 148k + 115k = 263k
    $totals = FinancialCalculator::globalTotals([]);
    expect($totals['transports'])->toBe(1489000);
    expect($totals['route'])->toBe(90000);
    expect($totals['fuel'])->toBe(432000);
    expect($totals['other'])->toBe(263000);
    expect($totals['avoir'])->toBe(704000);
});
```

- [ ] **Step 6: Implémenter `ExpenseController`** avec méthodes pour créer frais de route, gasoil et dépense supplémentaire. Validation que le montant est un entier positif.

- [ ] **Step 7: Créer la vue `expenses/index.blade.php`**

Tableau reproduisant le cahier : colonnes Date | Transport | Frais de route | Gasoil | Dépenses transport | Avoir. Chaque ligne est un événement financier (transport ou dépense). Ligne de sous-total à chaque fin de période. Ligne de total général en bas. Avoir affiché en vert si positif, rouge si négatif.

- [ ] **Step 8: Exécuter les tests**

```bash
php artisan test --filter=FinancialCalculatorTest
```
Attendu : PASS incluant les données du cahier réel.

- [ ] **Step 9: Commit**

```bash
git add .
git commit -m "feat: tableau financier, dépenses (route/gasoil/autres), avoir automatique"
```

---

### Task 8: Bibliothèque de justificatifs

**Files:**
- Create: `database/migrations/*_create_documents_table.php`
- Create: `app/Models/Document.php`
- Create: `app/Services/DocumentService.php`
- Create: `app/Http/Controllers/DocumentController.php`
- Create: `resources/views/documents/{index,show}.blade.php`
- Modify: `config/filesystems.php` (disk `documents`)

**Interfaces:**
- Consumes: `RouteExpense`, `FuelExpense`, `TransportExpense` (Task 7)
- Produces: `DocumentService::store(UploadedFile, array $meta): Document`. Accès aux fichiers via `DocumentController::show()` avec vérification de permission.

- [ ] **Step 1: Configurer le disk `documents`**

Dans `config/filesystems.php`, ajouter disk `documents` : `local`, root `storage/app/documents`. Ce dossier n'est PAS public (pas de lien symbolique).

- [ ] **Step 2: Créer la migration `documents`**

Colonnes : `id`, `documentable_type` (morphs — pour lier à RouteExpense, FuelExpense ou TransportExpense), `documentable_id`, `original_name`, `stored_name` (généré UUID), `mime_type`, `size` (integer bytes), `label` (string nullable), `uploaded_by`, `timestamps`, `softDeletes`.

- [ ] **Step 3: Implémenter `DocumentService::store(UploadedFile $file, array $meta): Document`**

Vérifier le MIME réel (pas l'extension) : accepter `image/jpeg`, `image/png`, `image/webp`, `application/pdf`. Générer un nom UUID. Stocker dans `documents/` disk. Retourner le model `Document` créé.

- [ ] **Step 4: Implémenter `DocumentController::show(Document $document)`**

Vérifier que `Auth::user()` a accès (appartient à l'entreprise). Retourner `Storage::disk('documents')->response($document->stored_name)`.

- [ ] **Step 5: Créer la vue `documents/index.blade.php`**

Grille de vignettes. Pour les images : miniature `<img>`. Pour les PDF : icône PDF + nom. Filtres : type, date, station. Clic → modal prévisualisation ou téléchargement.

- [ ] **Step 6: Intégrer l'upload dans les formulaires de dépenses**

Dans `expenses/create.blade.php` : `<input type="file" accept="image/*,application/pdf">`. Sur mobile : attribut `capture="environment"` pour ouvrir l'appareil photo directement.

- [ ] **Step 7: Commit**

```bash
git add .
git commit -m "feat: bibliothèque justificatifs, upload sécurisé hors public, prévisualisation"
```

---

### Task 9: Tableau de bord

**Files:**
- Create: `app/Http/Controllers/DashboardController.php`
- Modify: `resources/views/dashboard/index.blade.php`

**Interfaces:**
- Consumes: `FinancialCalculator::globalTotals()` (Task 7), tous les modèles
- Produces: page dashboard avec KPIs et graphiques Chart.js

- [ ] **Step 1: Implémenter `DashboardController::index()`**

Accepter filtres query string : `period` (`today|week|month|quarter|year|custom`), `station_id`, `date_from`, `date_to`. Passer `$totals`, `$recentTransports`, `$chartData` à la vue.

- [ ] **Step 2: Calculer `$chartData`**

Évolution mensuelle sur 12 mois : tableau `['labels' => ['Jan', ...], 'transports' => [int, ...], 'avoir' => [int, ...]]`. Répartition par station : tableau `['labels' => ['Station A', ...], 'amounts' => [int, ...]]`.

- [ ] **Step 3: Implémenter la vue `dashboard/index.blade.php`**

6 cartes KPI : Nombre de transports, Volume total (L), Total transports (FCFA), Total dépenses (FCFA), Avoir disponible (FCFA en vert/rouge), Dernier transport.

2 graphiques Chart.js : courbe évolution mensuelle, camembert répartition par station.

Tableau des 10 derniers transports.

Sélecteur de période en haut.

- [ ] **Step 4: Vérifier sur navigateur avec données réelles**

Après avoir saisi les données du cahier dans l'application : vérifier que l'avoir affiche bien **757 000 FCFA**.

- [ ] **Step 5: Commit**

```bash
git add .
git commit -m "feat: tableau de bord KPIs, graphiques Chart.js, filtres période et station"
```

---

### Task 10: Exports PDF et Excel

**Files:**
- Create: `app/Services/ExportService.php`
- Create: `app/Http/Controllers/ReportController.php`
- Create: `app/Exports/FinancialExport.php`
- Create: `resources/views/reports/index.blade.php`
- Create: `resources/views/pdf/financial-report.blade.php`
- Create: `resources/views/pdf/transport-detail.blade.php`
- Create: `tests/Feature/ExportTest.php`

**Interfaces:**
- Consumes: `FinancialCalculator::globalTotals()`, tous les modèles
- Produces: fichiers PDF téléchargeables, fichiers .xlsx avec feuilles multiples, CSV

- [ ] **Step 1: Écrire les tests d'export**

```php
test('export PDF retourne un fichier application/pdf', function () {
    $admin = User::factory()->create()->assignRole('admin');
    $response = $this->actingAs($admin)->get('/reports/pdf?period=month');
    $response->assertStatus(200);
    $response->assertHeader('Content-Type', 'application/pdf');
});

test('export Excel retourne un fichier xlsx', function () {
    $admin = User::factory()->create()->assignRole('admin');
    $response = $this->actingAs($admin)->get('/reports/excel?period=month');
    $response->assertStatus(200);
    $response->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
});
```

- [ ] **Step 2: Implémenter `resources/views/pdf/financial-report.blade.php`**

Entête : nom entreprise (depuis settings), période, date génération. Tableau : colonnes Date | Transport | Frais route | Gasoil | Dépenses | Avoir. Ligne de total. Pied de page.

- [ ] **Step 3: Implémenter `ExportService::generatePDF(array $filters): Response`**

Utiliser `Pdf::loadView('pdf.financial-report', $data)->download('rapport-transport.pdf')`.

- [ ] **Step 4: Implémenter `FinancialExport` (Maatwebsite)**

Feuilles : `Récapitulatif`, `Transports`, `Répartition stations`, `Frais de route`, `Gasoil`, `Dépenses`, `Historique avoir`. Montants formatés en entiers.

- [ ] **Step 5: Implémenter `ReportController`** avec méthodes `pdf()`, `excel()`, `csv()`. Vérifier permission `report.export`.

- [ ] **Step 6: Créer la vue `reports/index.blade.php`**

Formulaire de sélection : type de rapport, période, station. Boutons PDF, Excel, CSV.

- [ ] **Step 7: Exécuter les tests**

```bash
php artisan test --filter=ExportTest
```
Attendu : PASS

- [ ] **Step 8: Commit**

```bash
git add .
git commit -m "feat: exports PDF (DOMPDF), Excel multi-feuilles (Maatwebsite), CSV"
```

---

### Task 11: Audit log et traçabilité

**Files:**
- Create: `database/migrations/*_create_audit_logs_table.php`
- Create: `app/Models/AuditLog.php`
- Create: `app/Observers/TransportObserver.php`
- Create: `app/Observers/ExpenseObserver.php`
- Create: `resources/views/audit/index.blade.php`
- Modify: `app/Providers/AppServiceProvider.php`

**Interfaces:**
- Consumes: tous les modèles financiers
- Produces: `AuditLog::record(string $action, Model $subject, array $changes): void`

- [ ] **Step 1: Créer la migration `audit_logs`**

Colonnes : `id`, `user_id` (FK), `action` (string : `created|updated|cancelled|exported`), `auditable_type`, `auditable_id`, `old_values` (JSON nullable), `new_values` (JSON nullable), `ip_address`, `created_at` (timestamp, pas d'`updated_at`). Pas de SoftDeletes — les logs sont immuables.

- [ ] **Step 2: Implémenter `TransportObserver`**

Écouter `created`, `updated`, `deleted`. Appeler `AuditLog::record()` avec les diff.

- [ ] **Step 3: Implémenter la vue `audit/index.blade.php`**

Tableau paginé : Date | Utilisateur | Action | Objet | Modifications. Filtre par utilisateur et action. Accessible admin uniquement.

- [ ] **Step 4: Commit**

```bash
git add .
git commit -m "feat: audit log immuable, observers sur transports et dépenses"
```

---

### Task 12: PWA — Installation mobile

**Files:**
- Create: `public/manifest.json`
- Create: `public/sw.js`
- Create: `public/offline.html`
- Create: `public/icons/icon-192.png`
- Create: `public/icons/icon-512.png`
- Create: `public/icons/apple-touch-icon.png`
- Modify: `resources/views/layouts/app.blade.php` (balises meta PWA)

**Interfaces:**
- Consumes: layout (Task 3)
- Produces: application installable sur Android (Chrome) et iOS (Safari), consultation offline des pages déjà visitées

- [ ] **Step 1: Créer `manifest.json`**

```json
{
  "name": "Transport Citernes",
  "short_name": "Transport",
  "start_url": "/dashboard",
  "display": "standalone",
  "background_color": "#1e3a5f",
  "theme_color": "#2563eb",
  "icons": [
    {"src": "/icons/icon-192.png", "sizes": "192x192", "type": "image/png"},
    {"src": "/icons/icon-512.png", "sizes": "512x512", "type": "image/png"}
  ]
}
```

- [ ] **Step 2: Créer `sw.js` (Service Worker)**

Stratégie : cache-first pour les assets statiques (`/build/`, `/icons/`). Network-first pour les pages. Si réseau indisponible sur une page non cachée : retourner `/offline.html`. Ne jamais cacher les routes POST/PUT/DELETE.

- [ ] **Step 3: Créer `offline.html`**

Page simple Tailwind : message "Connexion indisponible. Les saisies nécessitent Internet. Consultez les pages déjà visitées."

- [ ] **Step 4: Générer les icônes PWA**

Créer des icônes SVG/PNG 192×192 et 512×512 avec logo de l'application.

- [ ] **Step 5: Ajouter les balises meta dans `layouts/app.blade.php`**

```html
<link rel="manifest" href="/manifest.json">
<meta name="theme-color" content="#2563eb">
<link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
<script>if ('serviceWorker' in navigator) navigator.serviceWorker.register('/sw.js');</script>
```

- [ ] **Step 6: Vérifier avec Lighthouse**

```bash
# Ouvrir Chrome DevTools > Lighthouse > PWA
# Score attendu : toutes les cases PWA cochées
```

- [ ] **Step 7: Tester l'installation**

Sur Android Chrome : banner "Ajouter à l'écran d'accueil" apparaît. Sur iOS Safari : menu partage → "Sur l'écran d'accueil". Vérifier que l'app s'ouvre en mode standalone (sans barre de navigation navigateur).

- [ ] **Step 8: Commit**

```bash
git add .
git commit -m "feat: PWA installable Android/iOS, Service Worker cache statique, page offline"
```

---

### Task 13: Gestion des utilisateurs et paramètres

**Files:**
- Create: `app/Http/Controllers/UserController.php`
- Create: `app/Http/Controllers/SettingsController.php`
- Create: `database/migrations/*_create_settings_table.php`
- Create: `resources/views/users/{index,create,edit}.blade.php`
- Create: `resources/views/settings/index.blade.php`

**Interfaces:**
- Consumes: Spatie roles/permissions (Task 2)
- Produces: gestion CRUD utilisateurs par admin, paramètres entreprise (nom pour PDF), catégories de dépenses

- [ ] **Step 1: Créer la migration `settings`**

Colonnes : `key` (string, unique), `value` (text nullable), `timestamps`. Seeder avec `company_name = 'Mon Entreprise'`.

- [ ] **Step 2: Implémenter `UserController`**

CRUD utilisateurs, assignation de rôle, désactivation. Admin uniquement.

- [ ] **Step 3: Implémenter `SettingsController`**

Afficher et mettre à jour `company_name`. Gérer les catégories de dépenses (CRUD). Admin uniquement.

- [ ] **Step 4: Commit**

```bash
git add .
git commit -m "feat: gestion utilisateurs et paramètres, catégories de dépenses configurables"
```

---

### Task 14: Tests QA finaux et corrections

**Files:**
- Create: `docs/06-test-results.md`
- Modify: bugs identifiés

- [ ] **Step 1: Exécuter toute la suite de tests**

```bash
php artisan test
```
Attendu : tous PASS.

- [ ] **Step 2: Tester le scénario complet du cahier manuscrit**

Saisir manuellement dans l'interface les données exactes du cahier. Vérifier que l'avoir intermédiaire affiche **704 000 FCFA** et l'avoir final **757 000 FCFA**.

- [ ] **Step 3: Tester les permissions par rôle**

Vérifier chaque rôle : admin, gestionnaire, comptable. Tester les accès directs par URL.

- [ ] **Step 4: Tester responsive sur 375px, 768px, 1280px**

Vérifier sidebar mobile, formulaire transport sur téléphone, upload photo sur mobile.

- [ ] **Step 5: Corriger les bugs trouvés et re-tester**

- [ ] **Step 6: Produire `docs/06-test-results.md`** avec statuts PASS/FAIL/PARTIAL/BLOCKED.

- [ ] **Step 7: Commit final**

```bash
git add .
git commit -m "test: QA complet — calculs financiers validés, permissions, responsive, PWA"
```
