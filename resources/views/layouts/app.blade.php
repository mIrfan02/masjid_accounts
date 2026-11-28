<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ org_name() }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #1a2744;
            --sidebar-active: #2563eb;
            --sidebar-hover: #253563;
            --header-height: 60px;
            --green-primary: #1a472a;
            --green-light: #2d6a4f;
        }
        body { background: #f0f4f8; min-height: 100vh; font-family: 'Segoe UI', system-ui, sans-serif; }
        #sidebar { position: fixed; top: 0; left: 0; height: 100vh; width: var(--sidebar-width); background: var(--sidebar-bg); z-index: 1050; overflow-y: auto; transition: transform 0.3s ease; }
        #sidebar .sidebar-brand { padding: 1.2rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.1); }
        #sidebar .sidebar-brand h6 { color: white; font-weight: 700; font-size: 0.9rem; margin: 0; }
        #sidebar .sidebar-brand p { color: rgba(255,255,255,0.6); font-size: 0.72rem; margin: 0; }
        #sidebar .nav-section { padding: 0.5rem 1rem 0.25rem; font-size: 0.65rem; font-weight: 700; text-transform: uppercase; color: rgba(255,255,255,0.4); letter-spacing: 0.08em; }
        #sidebar .nav-item-link { display: flex; align-items: center; gap: 0.6rem; padding: 0.55rem 1.5rem; color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.85rem; transition: all 0.2s; border-left: 3px solid transparent; }
        #sidebar .nav-item-link:hover { background: var(--sidebar-hover); color: white; border-left-color: rgba(255,255,255,0.3); }
        #sidebar .nav-item-link.active { background: var(--sidebar-active); color: white; border-left-color: #60a5fa; }
        #sidebar .nav-item-link .icon { width: 18px; text-align: center; font-size: 0.85rem; }
        #sidebar .collapse-toggle { cursor: pointer; }
        #sidebar .sub-nav { padding-left: 0; background: rgba(0,0,0,0.15); }
        #sidebar .sub-nav .nav-item-link { padding-left: 3rem; font-size: 0.8rem; }
        #main { margin-left: var(--sidebar-width); min-height: 100vh; }
        .topbar { position: sticky; top: 0; z-index: 1040; background: white; border-bottom: 1px solid #e2e8f0; height: var(--header-height); display: flex; align-items: center; padding: 0 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .page-content { padding: 1.5rem; }
        .stat-card { border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-card .card-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        .card { border-radius: 12px; border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .card-header { border-bottom: 1px solid #f0f4f8; background: white; border-radius: 12px 12px 0 0 !important; font-weight: 600; padding: 1rem 1.25rem; }
        .table { font-size: 0.875rem; }
        .table thead th { background: #f8fafc; font-weight: 600; color: #374151; border-bottom: 2px solid #e5e7eb; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; }
        .table tbody tr:hover { background: #f8fafc; }
        .badge-active { background: #dcfce7; color: #166534; }
        .badge-inactive { background: #fee2e2; color: #991b1b; }
        .badge-paid { background: #dcfce7; color: #166534; }
        .badge-partial { background: #fef3c7; color: #92400e; }
        .badge-unpaid { background: #fee2e2; color: #991b1b; }
        .badge-masjid { background: #dbeafe; color: #1e40af; }
        .badge-madrassa { background: #f3e8ff; color: #6b21a8; }
        .alert { border-radius: 10px; border: none; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-danger { background: #fee2e2; color: #991b1b; }
        .form-control, .form-select { border-radius: 8px; border-color: #d1d5db; }
        .form-control:focus, .form-select:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .btn { border-radius: 8px; font-size: 0.875rem; }
        .btn-primary { background: #2563eb; border-color: #2563eb; }
        .btn-success { background: var(--green-primary); border-color: var(--green-primary); }
        .btn-success:hover { background: var(--green-light); border-color: var(--green-light); }
        .breadcrumb { background: transparent; padding: 0; margin: 0; font-size: 0.8rem; }
        .amount { font-family: 'Courier New', monospace; font-weight: 600; }
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav id="sidebar">
        <div class="sidebar-brand">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-mosque text-warning fa-lg"></i>
                <div>
                    <h6>{{ org_name('masjid') }}</h6>
                    <p>{{ org_name('madrassa') }}</p>
                </div>
            </div>
        </div>

        <div class="pt-2 pb-4">
            <a href="{{ route('dashboard') }}" class="nav-item-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-tachometer-alt"></i></span> Dashboard
            </a>

            @canany(['view fund_transactions', 'create fund_transactions', 'view reports', 'view yearly_reports', 'view students', 'view student_fees'])
            <div class="nav-section mt-2">Masjid</div>
            @endcanany
            @can('view fund_transactions')
            <a href="{{ route('fund-transactions.funds-list', ['org' => 'masjid']) }}"
               class="nav-item-link {{ request()->routeIs('fund-transactions.funds-list') && request('org') === 'masjid' ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-list-alt"></i></span> Masjid Funds
            </a>
            @endcan
            @can('create fund_transactions')
            <a href="{{ route('fund-transactions.create-unified', ['org' => 'masjid']) }}"
               class="nav-item-link {{ request()->routeIs('fund-transactions.create-unified') && request('org') === 'masjid' ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-plus-circle"></i></span> Add Transaction
            </a>
            <a href="{{ route('fund-transactions.bulk-create', ['org' => 'masjid']) }}"
               class="nav-item-link {{ request()->routeIs('fund-transactions.bulk-create') && request('org') === 'masjid' ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-table"></i></span> Bulk Welfare Entry
            </a>
            @endcan
            @canany(['view reports', 'view yearly_reports'])
            <div>
                <a class="nav-item-link collapse-toggle {{ request()->routeIs('reports.masjid.*') ? 'active' : '' }}"
                   data-bs-toggle="collapse" data-bs-target="#masjidReports">
                    <span class="icon"><i class="fas fa-chart-bar"></i></span> Reports
                    <i class="fas fa-chevron-down ms-auto small"></i>
                </a>
                <div class="collapse {{ request()->routeIs('reports.masjid.*') ? 'show' : '' }}" id="masjidReports">
                    <div class="sub-nav">
                        @can('view reports')
                        <a href="{{ route('reports.masjid.monthly') }}" class="nav-item-link {{ request()->routeIs('reports.masjid.monthly') ? 'active' : '' }}">
                            <span class="icon"><i class="fas fa-calendar-alt"></i></span> Monthly Report
                        </a>
                        @endcan
                        @can('view yearly_reports')
                        <a href="{{ route('reports.masjid.yearly') }}" class="nav-item-link {{ request()->routeIs('reports.masjid.yearly') ? 'active' : '' }}">
                            <span class="icon"><i class="fas fa-calendar"></i></span> Yearly Report
                        </a>
                        @endcan
                    </div>
                </div>
            </div>
            @endcanany

            @canany(['view fund_transactions', 'create fund_transactions', 'view reports', 'view yearly_reports', 'view students', 'view student_fees'])
            <div class="nav-section mt-2">Madrassa</div>
            @endcanany
            @can('view fund_transactions')
            <a href="{{ route('fund-transactions.funds-list', ['org' => 'madrassa']) }}"
               class="nav-item-link {{ request()->routeIs('fund-transactions.funds-list') && request('org') === 'madrassa' ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-list-alt"></i></span> Madrassa Funds
            </a>
            @endcan
            @can('create fund_transactions')
            <a href="{{ route('fund-transactions.create-unified', ['org' => 'madrassa']) }}"
               class="nav-item-link {{ request()->routeIs('fund-transactions.create-unified') && request('org') === 'madrassa' ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-plus-circle"></i></span> Add Transaction
            </a>
            <a href="{{ route('fund-transactions.bulk-create', ['org' => 'madrassa']) }}"
               class="nav-item-link {{ request()->routeIs('fund-transactions.bulk-create') && request('org') === 'madrassa' ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-table"></i></span> Bulk Welfare Entry
            </a>
            @endcan
            @can('view students')
            <a href="{{ route('students.index') }}" class="nav-item-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-user-graduate"></i></span> Students
            </a>
            @endcan
            @can('view student_fees')
            <a href="{{ route('student-fees.index') }}" class="nav-item-link {{ request()->routeIs('student-fees.*') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-file-invoice-dollar"></i></span> Monthly Fees
            </a>
            @endcan
            @canany(['view reports', 'view yearly_reports'])
            <div>
                <a class="nav-item-link collapse-toggle {{ request()->routeIs('reports.madrassa.*') ? 'active' : '' }}"
                   data-bs-toggle="collapse" data-bs-target="#madrassaReports">
                    <span class="icon"><i class="fas fa-chart-bar"></i></span> Reports
                    <i class="fas fa-chevron-down ms-auto small"></i>
                </a>
                <div class="collapse {{ request()->routeIs('reports.madrassa.*') ? 'show' : '' }}" id="madrassaReports">
                    <div class="sub-nav">
                        @can('view reports')
                        <a href="{{ route('reports.madrassa.monthly') }}" class="nav-item-link {{ request()->routeIs('reports.madrassa.monthly') ? 'active' : '' }}">
                            <span class="icon"><i class="fas fa-calendar-alt"></i></span> Monthly Report
                        </a>
                        @endcan
                        @can('view yearly_reports')
                        <a href="{{ route('reports.madrassa.yearly') }}" class="nav-item-link {{ request()->routeIs('reports.madrassa.yearly') ? 'active' : '' }}">
                            <span class="icon"><i class="fas fa-calendar"></i></span> Yearly Report
                        </a>
                        @endcan
                    </div>
                </div>
            </div>
            @endcanany

            @canany(['view persons', 'view groups', 'manage staff'])
            <div class="nav-section mt-2">People</div>
            @endcanany
            @can('view persons')
            <a href="{{ route('persons.index') }}" class="nav-item-link {{ request()->routeIs('persons.*') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-users"></i></span> All Funders
            </a>
            @endcan
            @can('create persons')
            <a href="{{ route('persons.create') }}" class="nav-item-link {{ request()->routeIs('persons.create') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-user-plus"></i></span> Add Funder
            </a>
            @endcan
            @can('view groups')
            <a href="{{ route('groups.index') }}" class="nav-item-link {{ request()->routeIs('groups.*') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-layer-group"></i></span> Groups
            </a>
            @endcan
            @can('manage staff')
            <a href="{{ route('staff.index') }}" class="nav-item-link {{ request()->routeIs('staff.*') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-id-badge"></i></span> Staff
            </a>
            @endcan

            @canany(['view box_locations', 'view fund_transactions'])
            <div class="nav-section mt-2">Collections</div>
            @endcanany
            @can('view box_locations')
            <a href="{{ route('box-locations.index') }}" class="nav-item-link {{ request()->routeIs('box-locations.*') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-map-marker-alt"></i></span> Box Locations
            </a>
            @endcan
            @can('view fund_transactions')
            <a href="{{ route('fund-transactions.index') }}" class="nav-item-link {{ request()->routeIs('fund-transactions.index') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-list-alt"></i></span> All Transactions
            </a>
            @endcan

            {{-- EXPENSES --}}
            @canany(['view expenses', 'create expenses'])
            <div class="nav-section mt-2">Masjid Expenses</div>
            @endcanany
            @can('view expenses')
            <a href="{{ route('expenses.index', ['org' => 'masjid']) }}"
               class="nav-item-link {{ request()->routeIs('expenses.index') && request('org') === 'masjid' ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-receipt"></i></span> View Expenses
            </a>
            @endcan
            @can('create expenses')
            <a href="{{ route('expenses.create', ['org' => 'masjid']) }}"
               class="nav-item-link {{ request()->routeIs('expenses.create') && request('org') === 'masjid' ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-plus-circle"></i></span> Add Expense
            </a>
            @endcan
            @can('view reports')
            <a href="{{ route('expenses.reports.monthly', ['org' => 'masjid']) }}"
               class="nav-item-link {{ request()->routeIs('expenses.reports.*') && request('org') === 'masjid' ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-chart-pie"></i></span> Expense Reports
            </a>
            @endcan

            @canany(['view expenses', 'create expenses'])
            <div class="nav-section mt-2">Madrassa Expenses</div>
            @endcanany
            @can('view expenses')
            <a href="{{ route('expenses.index', ['org' => 'madrassa']) }}"
               class="nav-item-link {{ request()->routeIs('expenses.index') && request('org') === 'madrassa' ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-receipt"></i></span> View Expenses
            </a>
            @endcan
            @can('create expenses')
            <a href="{{ route('expenses.create', ['org' => 'madrassa']) }}"
               class="nav-item-link {{ request()->routeIs('expenses.create') && request('org') === 'madrassa' ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-plus-circle"></i></span> Add Expense
            </a>
            @endcan
            @can('view reports')
            <a href="{{ route('expenses.reports.monthly', ['org' => 'madrassa']) }}"
               class="nav-item-link {{ request()->routeIs('expenses.reports.*') && request('org') === 'madrassa' ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-chart-pie"></i></span> Expense Reports
            </a>
            @endcan

            @canany(['view overall_report', 'view reports'])
            <div class="nav-section mt-2">Reports</div>
            @endcanany
            @can('view overall_report')
            <a href="{{ route('reports.overall') }}" class="nav-item-link {{ request()->routeIs('reports.overall') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-globe"></i></span> Overall Report
            </a>
            @endcan
            @can('view reports')
            <a href="{{ route('reports.user') }}" class="nav-item-link {{ request()->routeIs('reports.user') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-user-check"></i></span> User Report
            </a>
            @endcan

            {{-- MEHFIL / EVENTS --}}
            @can('view events')
            <div class="nav-section mt-2">Mehfil / Events</div>
            <a href="{{ route('mehfils.index') }}" class="nav-item-link {{ request()->routeIs('mehfils.index') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-star"></i></span> All Events
            </a>
            @endcan
            @can('manage events')
            <a href="{{ route('mehfils.create') }}" class="nav-item-link {{ request()->routeIs('mehfils.create') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-plus-circle"></i></span> Add Event
            </a>
            @endcan

            {{-- SPECIAL PROJECTS --}}
            @can('view projects')
            <div class="nav-section mt-2">Special Projects</div>
            <a href="{{ route('special-projects.index') }}" class="nav-item-link {{ request()->routeIs('special-projects.index') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-project-diagram"></i></span> All Projects
            </a>
            @endcan
            @can('manage projects')
            <a href="{{ route('special-projects.create') }}" class="nav-item-link {{ request()->routeIs('special-projects.create') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-plus-circle"></i></span> New Project
            </a>
            @endcan

            @canany(['view users', 'view audit_logs'])
            <div class="nav-section mt-2">Administration</div>
            @endcanany
            @can('view users')
            <a href="{{ route('users.index') }}" class="nav-item-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-user-shield"></i></span> Users
            </a>
            @endcan
            @can('view audit_logs')
            <a href="{{ route('audit-logs.index') }}" class="nav-item-link {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                <span class="icon"><i class="fas fa-history"></i></span> Audit Logs
            </a>
            @endcan
        </div>
    </nav>

    <div id="main">
        <div class="topbar">
            <button class="btn btn-sm btn-outline-secondary d-md-none me-2" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="ms-auto d-flex align-items-center gap-3">
                <span class="text-muted small d-none d-md-block">
                    <i class="fas fa-calendar me-1"></i>{{ now()->format('D, d M Y') }}
                </span>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i>
                        <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text text-muted small">{{ auth()->user()->email }}</span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="page-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('receipt_url'))
                <div class="alert d-flex align-items-center gap-2 flex-wrap mb-3" role="alert" style="background:#dcfce7;color:#166534;">
                    <i class="fab fa-whatsapp fa-lg"></i>
                    <span class="me-auto">Send the donor one receipt for everything just recorded.</span>
                    <a href="{{ session('receipt_url') }}" target="_blank" rel="noopener" class="btn btn-sm text-white" style="background:#25D366">
                        <i class="fab fa-whatsapp me-1"></i>Send Receipt
                    </a>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('duplicate'))
                <div class="alert alert-warning alert-dismissible fade show mb-3" role="alert" style="background:#fef3c7;color:#92400e;">
                    <i class="fas fa-exclamation-triangle me-2"></i><strong>Donation already added.</strong>
                    {{ session('duplicate.message') }}
                    <a href="{{ session('duplicate.edit_url') }}" class="btn btn-sm btn-warning ms-2">
                        <i class="fas fa-edit me-1"></i>Edit Existing Donation
                    </a>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    @if(session('duplicate'))
        <div class="modal fade" id="duplicateModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header" style="background:#fef3c7;">
                        <h5 class="modal-title text-warning-emphasis">
                            <i class="fas fa-exclamation-triangle me-2"></i>Donation Already Added
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">{{ session('duplicate.message') }}</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                        <a href="{{ session('duplicate.edit_url') }}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>Edit &amp; Update Donation
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', () => {
            document.getElementById('sidebar').classList.toggle('show');
        });
        setTimeout(() => {
            document.querySelectorAll('.alert-success').forEach(el => {
                let bsAlert = bootstrap.Alert.getOrCreateInstance(el);
                bsAlert.close();
            });
        }, 4000);
        @if(session('duplicate'))
            new bootstrap.Modal(document.getElementById('duplicateModal')).show();
        @endif
    </script>
    @stack('scripts')
</body>
</html>
