# ERP Laravel — Système de gestion d'entreprise intégré

Application ERP modulaire développée avec **Laravel 13.x**, **PHP 8.3+**, **MySQL 8.0**, **Bootstrap 5**, **Chart.js** et **DomPDF**.

---

## Architecture

| Couche | Technologie |
|--------|-------------|
| Backend | Laravel 13.x, PHP 8.3+ |
| Base de données | MySQL 8.0 (40 tables) |
| Frontend | Blade, Bootstrap 5, Vanilla JS |
| Graphiques | Chart.js |
| PDF | DomPDF (factures, rapports) |
| Authentification | Laravel Breeze + Sanctum (API tokens) |
| RBAC | Spatie Laravel Permissions |
| Audit | Activity Log (maison) |
| Stockage sessions | Database driver |
| Cache / Queue | Laravel native (database driver) |

### Patrons de conception

- **Architecture en couches** : Controller → Service → Model
- **Service Layer** : 13 classes de service (Business Logic Layer)
- **Repository** : Modèles Eloquent avec scopes, relations, casts
- **MVC** : 30+ Controllers, 95+ Vues Blade, 35 Modèles
- **Soft Deletes** : 25/40 tables
- **Audit trail** : Journalisation automatique via ActivityLogService

---

## Modules fonctionnels

### 1. Authentification & RBAC
| Fonctionnalité | Routes |
|---|---|
| Login / Logout | `login`, `logout` |
| Inscription | `register` |
| Mot de passe oublié | `password.request`, `password.reset` |
| Permissions | 80+ permissions, 8 rôles (Super Admin, Admin, Manager, Employee…) |
| Middleware permission | Vérification en temps réel |

### 2. Tableau de bord
| Fonctionnalité | Routes |
|---|---|
| Vue d'ensemble | `dashboard` |
| Graphiques Chart.js | Ventes, stocks, présence HR |
| Statistiques clés | Totaux, tendances, alertes |

### 3. Gestion des utilisateurs
| Fonctionnalité | Routes |
|---|---|
| CRUD utilisateurs | `users.*` |
| Profil, avatar, statut | |
| Contrôle d'accès | Permissions Spatie |

### 4. Ressources humaines (HR)
| Fonctionnalité | Routes |
|---|---|
| Départements | `departments.*` |
| Postes / Designations | `designations.*` |
| Employés | `employees.*` |
| Pointages | `attendances.*` |
| Types de congés | `leaves.*` |
| Demandes de congé | Approbation / Rejet (`leaves.approve`, `leaves.reject`) |

### 5. Inventaire
| Fonctionnalité | Routes |
|---|---|
| Catégories | `categories.*` |
| Marques | `brands.*` |
| Unités de mesure | `units.*` |
| Entrepôts | `warehouses.*` |
| Produits (SKU, prix, taxe) | `products.*` |
| Variantes de produits | liées aux produits |
| Stocks par entrepôt | `stock.*`, ajustement (`stock.adjust`) |
| Transferts entre entrepôts | `stock-transfers.*` |

### 6. Fournisseurs
| Fonctionnalité | Routes |
|---|---|
| CRUD fournisseurs | `suppliers.*` |
| Code fournisseur unique | |
| Solde comptable | |

### 7. Clients (CRM)
| Fonctionnalité | Routes |
|---|---|
| CRUD clients | `customers.*` |
| Code client unique | |
| Limite de crédit | |
| Solde | |

### 8. Ventes
| Fonctionnalité | Routes |
|---|---|
| Devis (Quotations) | `quotations.*` |
| Commandes clients | `sales-orders.*`, statuts (`sales-orders.status`) |
| Factures | `invoices.*`, export PDF (`invoices.pdf`) |
| Lignes de facture | Automatiques |
| Paiements | `payments.*` |
| Avoirs / Retours | `sales-returns.*` |

### 9. Achats
| Fonctionnalité | Routes |
|---|---|
| Demandes d'achat | `purchase-requests.*` |
| Commandes fournisseur | `purchase-orders.*` |

### 10. Comptabilité
| Fonctionnalité | Routes |
|---|---|
| Plan comptable | `chart-of-accounts.*` (Asset, Liability, Equity, Income, Expense) |
| Écritures journal | `journal-entries.*` |
| Comptes bancaires | `bank-accounts.*` |
| Transactions | Débit / Crédit |

### 11. Projets & Tâches
| Fonctionnalité | Routes |
|---|---|
| Projets | `projects.*` |
| Tâches (assignation, priorité, statut) | `tasks.*` |

### 12. Documents
| Fonctionnalité | Routes |
|---|---|
| Gestion de fichiers | `documents.*` |
| Upload, catégorie, type MIME | |

### 13. Paramètres
| Fonctionnalité | Routes |
|---|---|
| Configuration générale | `settings.index`, `settings.update` |

### 14. Rapports (Reports)
| Fonctionnalité | Routes |
|---|---|
| Rapport des ventes | `reports.sales` |
| Rapport d'inventaire | `reports.inventory` |
| Rapport financier | `reports.financial` |
| Rapport RH | `reports.hr` |
| Rapport de présence | `reports.attendance` |

### 15. API REST (Sanctum)
| Endpoint | Méthodes |
|---|---|
| `POST /api/login` | Authentification |
| `POST /api/register` | Création de compte |
| `POST /api/logout` | Déconnexion |
| `GET /api/user` | Informations utilisateur |
| `api/products` | CRUD produits |
| `api/customers` | CRUD clients |
| `api/orders` | CRUD commandes |
| `api/employees` | CRUD employés |
| `api/reports/sales` | Rapport ventes |
| `api/reports/inventory` | Rapport inventaire |

### 16. Audit & Journalisation
| Fonctionnalité |
|---|
| Enregistrement de toutes les actions CRUD |
| IP, user, table, record, old/new values |
| Traçabilité complète |

---

## Base de données — 40 tables

| Module | Tables | Relations clés |
|--------|--------|----------------|
| Auth & Système | `users`, `permissions`, `roles`, `model_has_permissions`, `model_has_roles`, `role_has_permissions`, `personal_access_tokens`, `sessions`, `password_reset_tokens`, `cache`, `jobs` | users → sessions, tokens, permissions polymorphiques |
| RH | `departments`, `designations`, `employees`, `attendances`, `leave_types`, `leave_requests` | employees → users (1:1), departments, designations |
| Inventaire | `categories`, `brands`, `units`, `warehouses`, `products`, `product_variants`, `stocks`, `stock_transfers` | products → categories, brands, units; stocks → products, warehouses |
| Achats | `suppliers`, `purchase_requests`, `purchase_orders` | purchase_orders → suppliers, users, purchase_requests |
| Ventes | `customers`, `quotations`, `quotation_items`, `sales_orders`, `sale_items`, `invoices`, `invoice_items`, `payments`, `sales_returns` | invoices → customers, payments, items |
| Comptabilité | `chart_of_accounts`, `journal_entries`, `bank_accounts`, `transactions` | transactions → bank_accounts |
| Projets | `projects`, `tasks` | tasks → projects, users |
| Documents | `documents` | documents → users |
| Audit | `activity_logs` | activity_logs → users |

Voir `schema_mermaid_erp.md` pour le diagramme Mermaid complet.

---

## Installation

```bash
# Cloner le dépôt
git clone <url-du-repo>
cd erp-laravel

# Installer les dépendances
composer install
npm install && npm run build

# Configuration
cp .env.example .env
php artisan key:generate

# Base de données
# Créer la base MySQL, configurer .env (DB_DATABASE, DB_USERNAME, DB_PASSWORD)
php artisan migrate --seed

# Lancer le serveur
php artisan serve
```

### Comptes de démonstration

| Email | Mot de passe | Rôle |
|---|---|---|
| `admin@example.com` | `password123` | Super Admin |
| `test@example.com` | `password` | Employee |

---

## Services (Business Logic Layer)

| Service | Responsabilité |
|---------|---------------|
| `BaseService` | CRUD générique, pagination, recherche |
| `UserService` | Gestion des utilisateurs et permissions |
| `HRService` | Employés, départements, pointages, congés |
| `InventoryService` | Produits, stocks, transferts |
| `SalesService` | Devis, commandes, factures, paiements |
| `SupplierService` | Fournisseurs |
| `CustomerService` | Clients |
| `PurchaseService` | Demandes et commandes d'achat |
| `AccountingService` | Plan comptable, écritures, transactions |
| `ProjectService` | Projets et tâches |
| `DocumentService` | Upload et gestion de fichiers |
| `DashboardService` | Agrégation stats + graphiques |
| `ActivityLogService` | Journalisation des actions |

---

## Contrôleurs

| Module | Contrôleurs |
|--------|-------------|
| Auth | `LoginController`, `RegisterController`, `PasswordResetController` |
| Dashboard | `DashboardController` |
| Admin | `UserController` |
| HR | `DepartmentController`, `DesignationController`, `EmployeeController`, `AttendanceController`, `LeaveController` |
| Inventory | `CategoryController`, `BrandController`, `UnitController`, `WarehouseController`, `ProductController`, `StockController`, `StockTransferController` |
| Supplier | `SupplierController` |
| Customer | `CustomerController` |
| Sales | `QuotationController`, `SalesOrderController`, `InvoiceController`, `PaymentController`, `SalesReturnController` |
| Purchase | `PurchaseRequestController`, `PurchaseOrderController` |
| Accounting | `ChartOfAccountController`, `JournalEntryController`, `BankAccountController` |
| Project | `ProjectController`, `TaskController` |
| Document | `DocumentController` |
| Settings | `SettingsController` |
| Report | `ReportController` |
| API | `AuthController`, `ProductController`, `CustomerController`, `OrderController`, `EmployeeController`, `ReportController` |

---

