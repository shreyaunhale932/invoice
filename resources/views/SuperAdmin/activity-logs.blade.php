@extends('layout.superadmin')

@section('title', 'Activity Logs - JewelERP Super Admin')

@section('content')
<div class="customer-page activity-log-page">
    <div class="breadcrumb-area">
        <a href="{{ route('superadmin.dashboard') }}">JewelERP</a>
        <i class="bi bi-chevron-right" aria-hidden="true"></i>
        <span class="current">Activity Logs</span>
    </div>

    <div class="page-header">
        <div>
            <h1 class="page-title">Activity Logs</h1>
            <p class="page-description">A complete, immutable audit trail of administrative activity.</p>
        </div>
        <div class="header-actions">
            <button class="btn-custom" id="exportActivityLogs" type="button">
                <i class="bi bi-download me-2" aria-hidden="true"></i>Export
            </button>
        </div>
    </div>

    <section class="table-card" aria-label="Activity logs">
        <div class="table-toolbar">
            <label class="search-box" for="activityLogSearch">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search" id="activityLogSearch" placeholder="Search records...">
            </label>
            <div class="d-flex gap-2">
                <select class="filter-select" id="activityModuleFilter" aria-label="Filter by module">
                    <option value="all">All modules</option>
                    <option value="Support">Support</option>
                    <option value="Payments">Payments</option>
                    <option value="Trials">Trials</option>
                    <option value="Coupons">Coupons</option>
                </select>
                <button class="filter-button" type="button" aria-label="Filter activity logs">
                    <i class="bi bi-funnel" aria-hidden="true"></i>
                </button>
                <button class="filter-button" id="downloadActivityLogs" type="button" aria-label="Download activity logs">
                    <i class="bi bi-download" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="customer-table activity-log-table" id="activityLogTable">
                <thead>
                    <tr>
                        <th scope="col">Log ID <span aria-hidden="true">↕</span></th>
                        <th scope="col">Admin name <span aria-hidden="true">↕</span></th>
                        <th scope="col">Action <span aria-hidden="true">↕</span></th>
                        <th scope="col">Module <span aria-hidden="true">↕</span></th>
                        <th scope="col">Previous value <span aria-hidden="true">↕</span></th>
                        <th scope="col">New value <span aria-hidden="true">↕</span></th>
                        <th scope="col">Date <span aria-hidden="true">↕</span></th>
                        <th scope="col">Time <span aria-hidden="true">↕</span></th>
                        <th scope="col">IP address <span aria-hidden="true">↕</span></th>
                    </tr>
                </thead>
                <tbody id="activityLogTableBody">
                    <tr data-module="Support">
                        <td><strong class="activity-log-id">LOG-88918</strong></td>
                        <td><strong class="activity-log-admin">Karan Mehta</strong></td>
                        <td>Closed ticket</td>
                        <td>Support</td>
                        <td>Resolved</td>
                        <td>Closed</td>
                        <td>18 Jun 2025</td>
                        <td>9:31 AM</td>
                        <td>103.88.12.7</td>
                    </tr>
                    <tr data-module="Payments">
                        <td><strong class="activity-log-id">LOG-88919</strong></td>
                        <td><strong class="activity-log-admin">Ria Sen</strong></td>
                        <td>Approved refund</td>
                        <td>Payments</td>
                        <td>Pending</td>
                        <td>Approved</td>
                        <td>18 Jun 2025</td>
                        <td>9:56 AM</td>
                        <td>117.99.20.6</td>
                    </tr>
                    <tr data-module="Trials">
                        <td><strong class="activity-log-id">LOG-88920</strong></td>
                        <td><strong class="activity-log-admin">Arjun Singh</strong></td>
                        <td>Extended trial</td>
                        <td>Trials</td>
                        <td>18 Jun</td>
                        <td>25 Jun</td>
                        <td>18 Jun 2025</td>
                        <td>10:18 AM</td>
                        <td>49.36.118.4</td>
                    </tr>
                    <tr data-module="Coupons">
                        <td><strong class="activity-log-id">LOG-88921</strong></td>
                        <td><strong class="activity-log-admin">Priya Sharma</strong></td>
                        <td>Created coupon</td>
                        <td>Coupons</td>
                        <td>—</td>
                        <td>MONSOON25</td>
                        <td>18 Jun 2025</td>
                        <td>10:42 AM</td>
                        <td>103.21.44.18</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <div id="activityLogCount">Showing 1–4 of 4</div>
            <div class="pagination-buttons" aria-label="Pagination">
                <button type="button" disabled>Previous</button>
                <button type="button" class="active" aria-current="page">1</button>
                <button type="button" disabled>Next</button>
            </div>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const search = document.getElementById('activityLogSearch');
    const modFilter = document.getElementById('activityModuleFilter');
    const tbody = document.getElementById('activityLogTableBody');
    const countEl = document.getElementById('activityLogCount');

    function filterLogs() {
        const q = (search ? search.value : '').toLowerCase().trim();
        const mod = modFilter ? modFilter.value : 'all';
        const rows = tbody ? Array.from(tbody.querySelectorAll('tr')) : [];
        let visible = 0;

        rows.forEach(function (row) {
            const ok = (!q || row.textContent.toLowerCase().includes(q)) && (mod === 'all' || row.dataset.module === mod);
            row.style.display = ok ? '' : 'none';
            if (ok) visible++;
        });
        if (countEl) countEl.textContent = 'Showing 1–' + visible + ' of ' + rows.length;
    }

    search?.addEventListener('input', filterLogs);
    modFilter?.addEventListener('change', filterLogs);

    function exportLogsCSV() {
        const table = document.getElementById('activityLogTable');
        if (!table) return;
        const rows = Array.from(table.querySelectorAll('tr')).filter(r => r.style.display !== 'none');
        const csv = rows.map(r => Array.from(r.querySelectorAll('th, td')).map(c => '"' + c.innerText.trim().replace(/"/g, '""') + '"').join(',')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'activity-logs.csv';
        link.click();
        URL.revokeObjectURL(link.href);
    }
    document.getElementById('exportActivityLogs')?.addEventListener('click', exportLogsCSV);
    document.getElementById('downloadActivityLogs')?.addEventListener('click', exportLogsCSV);
});
</script>
@endsection
