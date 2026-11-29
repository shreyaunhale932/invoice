@extends('layout.superadmin')

@section('title', 'Reports & Analytics - JewelERP Super Admin')

@section('content')
<div class="reports-page">
    <!-- BREADCRUMB -->
    <div class="reports-breadcrumb">
        <a href="{{ route('superadmin.dashboard') }}" class="text-decoration-none text-muted">JewelERP</a>
        <i class="bi bi-chevron-right"></i>
        <strong>Reports &amp; Analytics</strong>
    </div>

    <!-- HEADER -->
    <div class="reports-header">
        <div>
            <h1>Reports &amp; Analytics</h1>
            <p>Analyze your reports and identify trends and exportable data.</p>
        </div>

        <button class="reports-export-main" id="exportReportBtn" type="button">
            <i class="bi bi-download"></i>
            Export
        </button>
    </div>

    <!-- REPORT TABS -->
    <div class="report-tabs-wrapper">
        <div class="report-tabs">
            <button class="report-tab" type="button" data-report="User Registration">User Registration</button>
            <button class="report-tab" type="button" data-report="Trial Conversion">Trial Conversion</button>
            <button class="report-tab" type="button" data-report="Subscription">Subscription</button>
            <button class="report-tab active" type="button" data-report="Revenue">Revenue</button>
            <button class="report-tab" type="button" data-report="Payment">Payment</button>
            <button class="report-tab" type="button" data-report="Renewal">Renewal</button>
            <button class="report-tab" type="button" data-report="Coupon Usage">Coupon Usage</button>
            <button class="report-tab" type="button" data-report="Branch Usage">Branch Usage</button>
            <button class="report-tab" type="button" data-report="Product Usage">Product Usage</button>
            <button class="report-tab" type="button" data-report="Website Conversion">Website Conversion</button>
        </div>
    </div>

    <!-- FILTERS -->
    <div class="reports-filter-row">
        <div class="reports-filter-left">
            <div class="report-filter dropdown">
                <button class="report-filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-calendar3"></i>
                    Last 6 months
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="javascript:void(0);">Last 30 days</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0);">Last 3 months</a></li>
                    <li><a class="dropdown-item active" href="javascript:void(0);">Last 6 months</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0);">Last 12 months</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0);">This year</a></li>
                </ul>
            </div>

            <div class="report-filter dropdown">
                <button class="report-filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    All plans
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="javascript:void(0);">All plans</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0);">Basic</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0);">Standard</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0);">Premium</a></li>
                </ul>
            </div>

            <div class="report-filter dropdown">
                <button class="report-filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    All businesses ({{ $totalBusinesses }})
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="javascript:void(0);">All businesses ({{ $totalBusinesses }})</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0);">Active businesses ({{ $activeBusinesses }})</a></li>
                </ul>
            </div>
        </div>

        <div class="reports-filter-right">
            <button class="report-export-btn" id="exportCsv" type="button">CSV</button>
            <button class="report-export-btn" id="exportExcel" type="button">Excel</button>
            <button class="report-export-btn" id="exportPdf" type="button">PDF</button>
        </div>
    </div>

    <!-- KPI SUMMARY -->
    <div class="reports-summary-grid">
        <div class="reports-summary-card">
            <div class="reports-summary-label">Total value</div>
            <h3>₹54.8L</h3>
            <span class="reports-summary-growth positive">+14.7% growth</span>
        </div>

        <div class="reports-summary-card">
            <div class="reports-summary-label">Monthly average</div>
            <h3>₹9.13L</h3>
            <span class="reports-summary-growth positive">Above target</span>
        </div>

        <div class="reports-summary-card">
            <div class="reports-summary-label">Best month</div>
            <h3>June</h3>
            <span class="reports-summary-growth positive">₹12.4L recorded</span>
        </div>

        <div class="reports-summary-card">
            <div class="reports-summary-label">Growth rate</div>
            <h3>18.2%</h3>
            <span class="reports-summary-growth positive">Year over year</span>
        </div>
    </div>

    <div class="reports-charts-row">
        <!-- REVENUE TREND -->
        <div class="report-panel revenue-trend-panel">
            <div class="report-panel-header">
                <div>
                    <h5>Revenue trend</h5>
                    <p>Performance over selected period</p>
                </div>
            </div>
            <div class="revenue-chart-area">
                <canvas id="reportsRevenueChart"></canvas>
            </div>
        </div>

        <!-- PLAN DISTRIBUTION -->
        <div class="report-panel plan-distribution-panel">
            <div class="report-panel-header">
                <div>
                    <h5>Breakdown by plan</h5>
                    <p>Share of total</p>
                </div>
            </div>
            <div class="plan-distribution-content">
                <div class="plan-doughnut-wrapper">
                    <canvas id="reportsPlanChart"></canvas>
                    <div class="plan-doughnut-center">
                        <strong>1,246</strong>
                        <span>Total</span>
                    </div>
                </div>
                <div class="plan-legend">
                    <div><span class="legend-dot premium"></span><span>Premium</span><strong>38%</strong></div>
                    <div><span class="legend-dot standard"></span><span>Standard</span><strong>29%</strong></div>
                    <div><span class="legend-dot basic"></span><span>Basic</span><strong>21%</strong></div>
                    <div><span class="legend-dot enterprise"></span><span>Enterprise</span><strong>12%</strong></div>
                </div>
            </div>
        </div>
    </div>

    <!-- REVENUE REPORT TABLE -->
    <div class="report-panel revenue-report-panel">
        <div class="report-panel-header">
            <div>
                <h5>Revenue report</h5>
                <p>Period by period performance</p>
            </div>
        </div>

        <div class="revenue-table-wrapper">
            <table class="revenue-report-table" id="revenueReportTable">
                <thead>
                    <tr>
                        <th>PERIOD</th>
                        <th>BUSINESSES</th>
                        <th>TRANSACTIONS</th>
                        <th>GROSS VALUE</th>
                        <th>DISCOUNT</th>
                        <th>NET VALUE</th>
                        <th>GROWTH</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>January 2025</td><td>925</td><td>1,240</td><td>₹8.5L</td><td>₹2.1K</td><td>₹8.4L</td><td class="growth-positive">+6.8%</td>
                    </tr>
                    <tr>
                        <td>February 2025</td><td>987</td><td>1,358</td><td>₹7.8L</td><td>₹3.2K</td><td>₹7.4L</td><td class="growth-positive">+9.3%</td>
                    </tr>
                    <tr>
                        <td>March 2025</td><td>974</td><td>1,478</td><td>₹8.2L</td><td>₹1.4K</td><td>₹8.1L</td><td class="growth-positive">+10.6%</td>
                    </tr>
                    <tr>
                        <td>April 2025</td><td>981</td><td>1,594</td><td>₹9.3L</td><td>₹2.4K</td><td>₹9.1L</td><td class="growth-positive">+11.9%</td>
                    </tr>
                    <tr>
                        <td>May 2025</td><td>1,006</td><td>1,712</td><td>₹10.1L</td><td>₹4.9K</td><td>₹10.4L</td><td class="growth-positive">+13.2%</td>
                    </tr>
                    <tr>
                        <td>June 2025</td><td>1,055</td><td>1,830</td><td>₹12.4L</td><td>₹5.2K</td><td>₹11.4L</td><td class="growth-positive">+14.5%</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    function exportReportCSV() {
        const table = document.getElementById('revenueReportTable');
        if (!table) return;
        const rows = Array.from(table.querySelectorAll('tr'));
        const csv = rows.map(r => Array.from(r.querySelectorAll('th, td')).map(c => '"' + c.innerText.trim().replace(/"/g, '""') + '"').join(',')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'revenue-report.csv';
        link.click();
        URL.revokeObjectURL(link.href);
    }
    document.getElementById('exportReportBtn')?.addEventListener('click', exportReportCSV);
    document.getElementById('exportCsv')?.addEventListener('click', exportReportCSV);
});
</script>
@endsection
