<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ERP System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 0px;
            --sidebar-bg: #1e293b;
            --sidebar-hover: #334155;
            --sidebar-active: #0d6efd;
            --navbar-height: 60px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f1f5f9;
            overflow-x: hidden;
        }
        .wrapper { display: flex; width: 100%; }

        .sidebar {
            width: var(--sidebar-width);
            min-height: calc(100vh - var(--navbar-height));
            background: var(--sidebar-bg);
            color: #cbd5e1;
            position: fixed;
            top: var(--navbar-height);
            left: 0;
            z-index: 100;
            transition: all 0.3s ease;
            overflow-y: auto;
            overflow-x: hidden;
        }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: #475569; border-radius: 4px; }
        .sidebar .nav-section { padding: 0.5rem 0; }
        .sidebar .nav-header {
            padding: 0.5rem 1rem 0.25rem;
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #64748b;
            font-weight: 700;
        }
        .sidebar .nav-link {
            color: #94a3b8;
            padding: 0.6rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.875rem;
            text-decoration: none;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        .sidebar .nav-link:hover {
            background: var(--sidebar-hover);
            color: #e2e8f0;
        }
        .sidebar .nav-link.active {
            background: rgba(13, 110, 253, 0.15);
            color: #60a5fa;
            border-left-color: var(--sidebar-active);
        }
        .sidebar .nav-link i { font-size: 1.1rem; width: 20px; text-align: center; }
        .sidebar .nav-link span { white-space: nowrap; }

        .navbar-top {
            height: var(--navbar-height);
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 200;
            padding: 0 1.5rem;
        }
        .navbar-top .brand { font-weight: 700; font-size: 1.25rem; color: #1e293b; text-decoration: none; }
        .navbar-top .brand i { color: var(--sidebar-active); margin-right: 0.5rem; }

        .content-area {
            margin-left: var(--sidebar-width);
            margin-top: var(--navbar-height);
            flex: 1;
            padding: 1.5rem;
            min-height: calc(100vh - var(--navbar-height));
            transition: all 0.3s ease;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 99;
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }
        .stat-card .card-body { padding: 1.25rem; }
        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        .stat-card .stat-label { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.85; }
        .stat-card .stat-value { font-size: 1.5rem; font-weight: 700; }

        .flash-toast {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 9999;
            min-width: 300px;
        }

        .sidebar .divider { border-top: 1px solid #334155; margin: 0.25rem 1rem; }

        @media (max-width: 991.98px) {
            .sidebar { left: calc(var(--sidebar-width) * -1); }
            .sidebar.show { left: 0; }
            .sidebar-overlay.show { display: block; }
            .content-area { margin-left: 0; }
        }
    </style>
    @yield('styles')
</head>
<body>
    @if(auth()->check())
        <nav class="navbar-top d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle" type="button">
                    <i class="bi bi-list"></i>
                </button>
                <a class="brand" href="{{ route('dashboard') }}">
                    <i class="bi bi-briefcase-fill"></i> ERP System
                </a>
            </div>
            <div class="dropdown">
                <a class="text-decoration-none d-flex align-items-center gap-2 text-dark dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle fs-5"></i>
                    <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                    <li><a class="dropdown-item" href="{{ route('settings.index') }}"><i class="bi bi-gear me-2"></i>Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <div class="wrapper">
            <aside class="sidebar" id="sidebar">
                <div class="nav-section">
                    <div class="nav-header">Main</div>
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i><span>Dashboard</span>
                    </a>
                </div>

                <div class="divider"></div>
                <div class="nav-section">
                    <div class="nav-header">Administration</div>
                    @can('view-users')
                        <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                            <i class="bi bi-people"></i><span>Users</span>
                        </a>
                    @endcan
                    <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.index') }}">
                        <i class="bi bi-gear"></i><span>Settings</span>
                    </a>
                </div>

                <div class="divider"></div>
                <div class="nav-section">
                    <div class="nav-header">HR Management</div>
                    <a class="nav-link {{ request()->routeIs('departments.*') ? 'active' : '' }}" href="{{ route('departments.index') }}">
                        <i class="bi bi-building"></i><span>Departments</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('designations.*') ? 'active' : '' }}" href="{{ route('designations.index') }}">
                        <i class="bi bi-person-badge"></i><span>Designations</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}" href="{{ route('employees.index') }}">
                        <i class="bi bi-person-lines-fill"></i><span>Employees</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}" href="{{ route('attendances.index') }}">
                        <i class="bi bi-calendar-check"></i><span>Attendance</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('leaves.*') ? 'active' : '' }}" href="{{ route('leaves.index') }}">
                        <i class="bi bi-file-text"></i><span>Leaves</span>
                    </a>
                </div>

                <div class="divider"></div>
                <div class="nav-section">
                    <div class="nav-header">Inventory</div>
                    <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                        <i class="bi bi-tags"></i><span>Categories</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('brands.*') ? 'active' : '' }}" href="{{ route('brands.index') }}">
                        <i class="bi bi-bookmark"></i><span>Brands</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('units.*') ? 'active' : '' }}" href="{{ route('units.index') }}">
                        <i class="bi bi-rulers"></i><span>Units</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('warehouses.*') ? 'active' : '' }}" href="{{ route('warehouses.index') }}">
                        <i class="bi bi-buildings"></i><span>Warehouses</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                        <i class="bi bi-box-seam"></i><span>Products</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('stock.*') && !request()->routeIs('stock-transfers.*') ? 'active' : '' }}" href="{{ route('stock.index') }}">
                        <i class="bi bi-cubes"></i><span>Stock</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('stock-transfers.*') ? 'active' : '' }}" href="{{ route('stock-transfers.index') }}">
                        <i class="bi bi-arrow-left-right"></i><span>Stock Transfers</span>
                    </a>
                </div>

                <div class="divider"></div>
                <div class="nav-section">
                    <div class="nav-header">Sales</div>
                    <a class="nav-link {{ request()->routeIs('quotations.*') ? 'active' : '' }}" href="{{ route('quotations.index') }}">
                        <i class="bi bi-file-earmark-text"></i><span>Quotations</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('sales-orders.*') ? 'active' : '' }}" href="{{ route('sales-orders.index') }}">
                        <i class="bi bi-cart"></i><span>Sales Orders</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}" href="{{ route('invoices.index') }}">
                        <i class="bi bi-receipt"></i><span>Invoices</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}" href="{{ route('payments.index') }}">
                        <i class="bi bi-credit-card"></i><span>Payments</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('sales-returns.*') ? 'active' : '' }}" href="{{ route('sales-returns.index') }}">
                        <i class="bi bi-arrow-return-left"></i><span>Sales Returns</span>
                    </a>
                </div>

                <div class="divider"></div>
                <div class="nav-section">
                    <div class="nav-header">Purchases</div>
                    <a class="nav-link {{ request()->routeIs('purchase-requests.*') ? 'active' : '' }}" href="{{ route('purchase-requests.index') }}">
                        <i class="bi bi-file-earmark"></i><span>Purchase Requests</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('purchase-orders.*') ? 'active' : '' }}" href="{{ route('purchase-orders.index') }}">
                        <i class="bi bi-truck"></i><span>Purchase Orders</span>
                    </a>
                </div>

                <div class="divider"></div>
                <div class="nav-section">
                    <div class="nav-header">CRM</div>
                    <a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">
                        <i class="bi bi-people"></i><span>Customers</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">
                        <i class="bi bi-truck"></i><span>Suppliers</span>
                    </a>
                </div>

                <div class="divider"></div>
                <div class="nav-section">
                    <div class="nav-header">Accounting</div>
                    <a class="nav-link {{ request()->routeIs('chart-of-accounts.*') ? 'active' : '' }}" href="{{ route('chart-of-accounts.index') }}">
                        <i class="bi bi-journal"></i><span>Chart of Accounts</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('journal-entries.*') ? 'active' : '' }}" href="{{ route('journal-entries.index') }}">
                        <i class="bi bi-journal-text"></i><span>Journal Entries</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('bank-accounts.*') ? 'active' : '' }}" href="{{ route('bank-accounts.index') }}">
                        <i class="bi bi-bank"></i><span>Bank Accounts</span>
                    </a>
                </div>

                <div class="divider"></div>
                <div class="nav-section">
                    <div class="nav-header">Projects</div>
                    <a class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}" href="{{ route('projects.index') }}">
                        <i class="bi bi-kanban"></i><span>Projects</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}" href="{{ route('tasks.index') }}">
                        <i class="bi bi-list-check"></i><span>Tasks</span>
                    </a>
                </div>

                <div class="divider"></div>
                <div class="nav-section">
                    <div class="nav-header">Documents</div>
                    <a class="nav-link {{ request()->routeIs('documents.*') ? 'active' : '' }}" href="{{ route('documents.index') }}">
                        <i class="bi bi-folder"></i><span>Documents</span>
                    </a>
                </div>

                <div class="divider"></div>
                <div class="nav-section">
                    <div class="nav-header">Reports</div>
                    <a class="nav-link {{ request()->routeIs('reports.sales') ? 'active' : '' }}" href="{{ route('reports.sales') }}">
                        <i class="bi bi-graph-up"></i><span>Sales Reports</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('reports.inventory') ? 'active' : '' }}" href="{{ route('reports.inventory') }}">
                        <i class="bi bi-box"></i><span>Inventory Reports</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('reports.financial') ? 'active' : '' }}" href="{{ route('reports.financial') }}">
                        <i class="bi bi-pie-chart"></i><span>Financial Reports</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('reports.hr') ? 'active' : '' }}" href="{{ route('reports.hr') }}">
                        <i class="bi bi-person"></i><span>HR Reports</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('reports.attendance') ? 'active' : '' }}" href="{{ route('reports.attendance') }}">
                        <i class="bi bi-calendar"></i><span>Attendance Reports</span>
                    </a>
                </div>
            </aside>

            <main class="content-area">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    @else
        <main class="d-flex align-items-center justify-content-center" style="min-height: 100vh; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            @yield('content')
        </main>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var sidebar = document.getElementById('sidebar');
            var overlay = document.getElementById('sidebarOverlay');
            var toggleBtn = document.getElementById('sidebarToggle');

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    sidebar.classList.toggle('show');
                    overlay.classList.toggle('show');
                });
            }
            if (overlay) {
                overlay.addEventListener('click', function () {
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                });
            }

            var alerts = document.querySelectorAll('.alert-dismissible');
            alerts.forEach(function (alert) {
                setTimeout(function () {
                    var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
