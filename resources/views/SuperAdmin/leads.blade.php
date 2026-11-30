@extends('layout.superadmin')

@section('title', 'Leads & Enquiries - JewelERP Super Admin')

@section('content')
<div class="leads-page">
    <div class="leads-breadcrumb">
        <a href="{{ route('superadmin.dashboard') }}" class="text-decoration-none text-muted">JewelERP</a>
        <i class="bi bi-chevron-right"></i>
        <strong>Leads &amp; Enquiries</strong>
    </div>

    <div class="leads-header">
        <div>
            <h1>Leads &amp; Enquiries</h1>
            <p>Capture, qualify and convert demo requests and website enquiries.</p>
        </div>
        <button class="leads-add-btn" type="button" data-bs-toggle="modal" data-bs-target="#leadModal">
            <i class="bi bi-plus-lg"></i>
            Add lead
        </button>
    </div>

    <div class="leads-stat-grid">
        <div class="leads-stat-card">
            <span class="leads-stat-label">New &amp; Pending</span>
            <h3>{{ $newLeadsCount }}</h3>
            <span class="leads-stat-growth">Demo &amp; contact enquiries</span>
        </div>
        <div class="leads-stat-card">
            <span class="leads-stat-label">Contacted / Scheduled</span>
            <h3>{{ $qualifiedCount }}</h3>
            <span class="leads-stat-growth">Assigned to team</span>
        </div>
        <div class="leads-stat-card">
            <span class="leads-stat-label">Demo Scheduled</span>
            <h3>{{ $proposalsCount }}</h3>
            <span class="leads-stat-growth">Upcoming demos</span>
        </div>
        <div class="leads-stat-card">
            <span class="leads-stat-label">Completed</span>
            <h3>{{ $wonCount }}</h3>
            <span class="leads-stat-growth">Converted / closed</span>
        </div>
    </div>

    <div class="leads-table-card">
        <div class="leads-table-toolbar">
            <div class="leads-search">
                <i class="bi bi-search"></i>
                <input type="text" id="leadSearch" placeholder="Search records...">
            </div>
            <div class="leads-toolbar-actions">
                <select id="leadStatusFilter">
                    <option value="all">All status</option>
                    <option value="Pending">Pending</option>
                    <option value="Contacted">Contacted</option>
                    <option value="Scheduled">Scheduled</option>
                    <option value="Completed">Completed</option>
                    <option value="Cancelled">Cancelled</option>
                    <option value="Visitor">Website Enquiry</option>
                </select>
                <button class="leads-icon-btn" id="leadExportBtn" type="button" title="Export CSV">
                    <i class="bi bi-download"></i>
                </button>
            </div>
        </div>

        <div class="leads-table-responsive">
            <table class="leads-table" id="leadsTable">
                <thead>
                    <tr>
                        <th>LEAD ID</th>
                        <th>CONTACT</th>
                        <th>SOURCE</th>
                        <th>PHONE</th>
                        <th>ENQUIRY DATE</th>
                        <th>MESSAGE</th>
                        <th>STATUS</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="leadsTableBody">
                    @foreach ($demoRequests as $req)
                        @php
                            $statusSlug = strtolower($req->status ?? 'pending');
                            $badgeClass = match ($statusSlug) {
                                'contacted' => 'contacted',
                                'scheduled' => 'proposal',
                                'completed' => 'qualified',
                                default => 'new',
                            };
                        @endphp
                        <tr data-status="{{ $req->status }}"
                            data-email="{{ $req->email }}"
                            data-phone="{{ $req->phone }}"
                            data-message="{{ $req->message }}">
                            <td><a href="javascript:void(0);" class="lead-id">DR-{{ 4000 + $req->id }}</a></td>
                            <td>
                                <div class="lead-contact">
                                    <strong>{{ $req->full_name }}</strong>
                                    <small>{{ $req->business_name ?: $req->email }}</small>
                                </div>
                            </td>
                            <td>{{ $req->source ?: 'Demo Request' }}</td>
                            <td>{{ $req->phone }}</td>
                            <td>{{ $req->created_at ? $req->created_at->format('d M Y') : '-' }}</td>
                            <td class="text-truncate" style="max-width: 220px;">{{ $req->message }}</td>
                            <td>
                                <form action="{{ route('superadmin.demo-requests.update-status', $req->id) }}" method="POST" class="d-inline-block">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm" style="min-width: 120px;" onchange="this.form.submit()">
                                        @foreach (['Pending', 'Contacted', 'Scheduled', 'Completed', 'Cancelled'] as $st)
                                            <option value="{{ $st }}" {{ $req->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-1">
                                    <button class="lead-more-btn" type="button" title="View lead">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <form action="{{ route('superadmin.demo-requests.destroy', $req->id) }}" method="POST" onsubmit="return confirm('Delete this demo request?');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-1" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    @foreach ($visitors as $visitor)
                        <tr data-status="Visitor"
                            data-email="{{ $visitor->email }}"
                            data-phone="{{ $visitor->phone }}"
                            data-message="{{ $visitor->message }}">
                            <td><a href="javascript:void(0);" class="lead-id">VS-{{ 1000 + $visitor->id }}</a></td>
                            <td>
                                <div class="lead-contact">
                                    <strong>{{ $visitor->full_name }}</strong>
                                    <small>{{ $visitor->business_name ?: $visitor->email }}</small>
                                </div>
                            </td>
                            <td>Contact Form</td>
                            <td>{{ $visitor->phone }}</td>
                            <td>{{ $visitor->created_at ? $visitor->created_at->format('d M Y') : '-' }}</td>
                            <td class="text-truncate" style="max-width: 220px;">{{ $visitor->message }}</td>
                            <td><span class="lead-status new"><span></span>Website Enquiry</span></td>
                            <td>
                                <button class="lead-more-btn" type="button" title="View enquiry">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach

                    @if ($demoRequests->isEmpty() && $visitors->isEmpty())
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No leads or enquiries recorded yet.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="leads-table-footer">
            @php $totalLeads = $demoRequests->count() + $visitors->count(); @endphp
            <span id="leadRecordCount">Showing 1–{{ $totalLeads }} of {{ $totalLeads }}</span>
        </div>
    </div>
</div>
@endsection

@push('modals')
<!-- ADD LEAD MODAL -->
<div class="modal fade" id="leadModal" tabindex="-1" aria-labelledby="leadModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered create-ticket-dialog">
        <div class="modal-content create-ticket-modal">
            <div class="modal-header create-ticket-header">
                <div class="create-ticket-icon">
                    <i class="bi bi-plus-lg"></i>
                </div>
                <div class="create-ticket-heading">
                    <h4 id="leadModalTitle">Add Lead</h4>
                    <p>Add a prospective customer demo request.</p>
                </div>
                <button type="button" class="ticket-close-btn" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <form action="{{ route('demo-request.store') }}" method="POST">
                @csrf
                <div class="modal-body create-ticket-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="ticket-form-label">Full Name <span>*</span></label>
                            <input name="full_name" type="text" class="form-control ticket-form-control" placeholder="Enter full name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="ticket-form-label">Company Name <span>*</span></label>
                            <input name="business_name" type="text" class="form-control ticket-form-control" placeholder="Enter company name" required>
                        </div>
                         <div class="col-md-6">
                            <label class="ticket-form-label">Email <span>*</span></label>
                            <input name="email" type="email" class="form-control ticket-form-control" placeholder="Enter email" required>
                        </div>
                        <div class="col-md-6">
                            <label class="ticket-form-label">Source <span>*</span></label>
                            <select name="source" class="form-control ticket-form-control">
                                <option value="">Select source</option>
                                <option value="Website">Website</option>
                                <option value="Referral">Referral</option>
                                <option value="Social Media">Social Media</option>
                                <option value="Advertisement">Advertisement</option>
                                <option value="Campaign">Campaign</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                       
                        <div class="col-md-6">
                            <label class="ticket-form-label">Phone <span>*</span></label>
                            <input name="phone" type="text" class="form-control ticket-form-control" placeholder="Enter phone number" required>
                        </div>
                         <div class="col-md-6">
                            <label for="customerCity" class="ticket-form-label">City <span>*</span></label>
                            <input id="customerCity" name="city" type="text" class="form-control ticket-form-control" placeholder="Enter city" required>
                        </div>
                        <div class="col-md-6">
                            <label for="customerState" class="ticket-form-label">State <span>*</span></label>
                            <select id="customerState" name="state" class="form-control ticket-form-control" required>
                                <option value="">Select state</option>
                                <option value="Andhra Pradesh">Andhra Pradesh</option>
                                <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                <option value="Assam">Assam</option>
                                <option value="Bihar">Bihar</option>
                                <option value="Chhattisgarh">Chhattisgarh</option>
                                <option value="Goa">Goa</option>
                                
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="ticket-form-label">Message <span>*</span></label>
                            <textarea name="message" class="form-control ticket-form-control" rows="3" placeholder="Requirement or notes" required></textarea>
                        </div>
                       
                    </div>
                </div>

                <div class="modal-footer create-ticket-footer">
                    <button type="button" class="ticket-cancel-btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="ticket-save-btn">Save lead</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- PROFILE OVERLAY & DRAWER -->
<div class="profile-overlay" id="profileOverlay"></div>

<div class="profile-drawer" id="profileDrawer">
    <div class="profile-header">
        <div class="profile-header-top">
            <div>
                <div class="profile-small-label">Quick view</div>
                <div class="profile-title">Lead details</div>
            </div>
            <button class="close-profile" id="closeProfile" type="button">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </div>

    <div class="profile-customer-info">
        <div class="profile-avatar" id="profileAvatar">LD</div>
        <div>
            <div class="profile-customer-name" id="profileLeadName">-</div>
            <div class="profile-customer-meta">
                <span id="profileLeadId">-</span>
                &nbsp;•&nbsp;
                <span class="lead-status contacted" id="profileLeadStatus"><span></span>Pending</span>
            </div>
        </div>
    </div>

    <div class="profile-tabs">
        <button class="profile-tab active" data-tab="overview" type="button">Overview</button>
         <button class="profile-tab" data-tab="activity">Activity</button>
        <button class="profile-tab" data-tab="notes">Notes</button>
    </div>

    <div class="profile-body">
        <div class="profile-content active" id="tab-overview">
            <div class="profile-grid">
                <div class="profile-field">
                    <label>ID</label>
                    <strong id="fieldLeadId">-</strong>
                </div>
                <div class="profile-field">
                    <label>Name</label>
                    <strong id="fieldLeadName">-</strong>
                </div>
                <div class="profile-field">
                    <label>Business</label>
                    <strong id="fieldLeadBusiness">-</strong>
                </div>
                <div class="profile-field">
                    <label>Email</label>
                    <strong id="fieldLeadEmail">-</strong>
                </div>
                <div class="profile-field">
                    <label>Phone</label>
                    <strong id="fieldLeadPhone">-</strong>
                </div>
                <div class="profile-field">
                    <label>Source</label>
                    <strong id="fieldLeadSource">-</strong>
                </div>
                <div class="profile-field">
                    <label>Date</label>
                    <strong id="fieldLeadDate">-</strong>
                </div>
                <div class="profile-field">
                    <label>Status</label>
                    <strong id="fieldLeadStatus">-</strong>
                </div>
                <div class="profile-field" style="grid-column: 1 / -1;">
                    <label>Message</label>
                    <strong id="fieldLeadMessage">-</strong>
                </div>
            </div>
        </div>
    
        <!-- PERSONAL -->
        <div class="profile-content" id="tab-activity">
            <ol class="lead-activity-timeline" aria-label="Lead activity">
                <li class="lead-activity-item">
                    <strong>Record updated</strong>
                    <span>Today, 10:42 AM by Arjun Singh</span>
                </li>
                <li class="lead-activity-item">
                    <strong>Status changed</strong>
                    <span>Yesterday, 4:18 PM by Priya Sharma</span>
                </li>
                <li class="lead-activity-item">
                    <strong>Record created</strong>
                    <span>18 June 2025</span>
                </li>
            </ol>
        </div>

        <div class="profile-content" id="tab-notes">
            <div class="lead-notes-panel">
                <div class="lead-note-list" id="leadNoteList" aria-live="polite"></div>
                <label class="visually-hidden" for="leadNoteInput">Write an internal note</label>
                <textarea id="leadNoteInput" placeholder="Write an internal note..."></textarea>
                <button class="lead-save-note" id="leadSaveNote" type="button">Save note</button>
            </div>
        </div>

        <!-- SUBSCRIPTION -->
        <div class="profile-content" id="tab-subscription">
            <div class="profile-grid">
                <div class="profile-field">
                    <label>Plan</label>
                    <strong>Premium</strong>
                </div>

                <div class="profile-field">
                    <label>Subscription Status</label>
                    <strong>Active</strong>
                </div>

                <div class="profile-field">
                    <label>Start Date</label>
                    <strong>18 Jun 2025</strong>
                </div>

                <div class="profile-field">
                    <label>Expiry Date</label>
                    <strong>18 Jun 2026</strong>
                </div>
            </div>
        </div>

        <!-- PAYMENTS -->
        <div class="profile-content" id="tab-payments">
            <div class="profile-grid">
                <div class="profile-field">
                    <label>Total Paid</label>
                    <strong>₹45,000</strong>
                </div>

                <div class="profile-field">
                    <label>Last Payment</label>
                    <strong>₹4,500</strong>
                </div>
            </div>
        </div>

  

    </div>
    <div class="profile-footer">

       

        <button id="editProfileBtn" type="button" data-bs-toggle="modal" data-bs-target="#leadModal">
            <i class="bi bi-pencil me-2" id="editProfileIcon"></i><span id="editProfileLabel">Edit</span>
        </button>

         <button id="saveProfileBtn" class="save-btn" type="button">
            <i class="bi bi-check2 me-2"></i> Save changes
        </button>

    </div>

</div>
@endpush

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('leadExportBtn')?.addEventListener('click', function () {
        const table = document.getElementById('leadsTable');
        if (!table) return;
        const rows = Array.from(table.querySelectorAll('tr')).filter(r => r.style.display !== 'none');
        const csv = rows.map(r => Array.from(r.querySelectorAll('th, td')).slice(0, 7).map(c => '"' + c.innerText.replace(/\s+/g, ' ').trim().replace(/"/g, '""') + '"').join(',')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'leads-enquiries.csv';
        link.click();
        URL.revokeObjectURL(link.href);
    });
});
</script>
@endsection
