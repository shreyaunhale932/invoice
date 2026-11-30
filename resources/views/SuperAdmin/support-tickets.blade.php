@extends('layout.superadmin')

@section('title', 'Support & Tickets - JewelERP Super Admin')

@section('content')
<div class="support-page">
    <!-- BREADCRUMB -->
    <div class="support-breadcrumb">
        <a href="{{ route('superadmin.dashboard') }}">JewelERP</a>
        <i class="bi bi-chevron-right"></i>
        <strong>Support &amp; Tickets</strong>
    </div>

    <!-- PAGE HEADER -->
    <div class="support-page-header">
        <div>
            <h1>Support &amp; Tickets</h1>
            <p>Resolve customer issues with fast, contextual support.</p>
        </div>

        <button class="create-ticket-btn"
            type="button"
            data-bs-toggle="modal"
            data-bs-target="#createTicketModal">
            <i class="bi bi-plus-lg"></i>
            Create ticket
        </button>
    </div>

    <!-- STATISTICS -->
    <div class="ticket-statistics">
        <div class="ticket-stat-card">
            <div class="stat-label">Open tickets</div>
            <div class="stat-number">24</div>
            <div class="stat-caption green">
                <i class="bi bi-arrow-up-right"></i>
                +8 this week
            </div>
        </div>

        <div class="ticket-stat-card">
            <div class="stat-label">In progress</div>
            <div class="stat-number">18</div>
            <div class="stat-caption green">Assigned to team</div>
        </div>

        <div class="ticket-stat-card">
            <div class="stat-label">High priority</div>
            <div class="stat-number">7</div>
            <div class="stat-caption orange">Needs attention</div>
        </div>

        <div class="ticket-stat-card">
            <div class="stat-label">Resolved today</div>
            <div class="stat-number">42</div>
            <div class="stat-caption green">92% SLA met</div>
        </div>
    </div>

    <!-- TICKET TABLE SECTION -->
    <div class="tickets-container">
        <div class="tickets-toolbar">
            <div class="ticket-search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="ticketSearch" placeholder="Search records...">
            </div>

            <div class="ticket-toolbar-actions">
                <select id="ticketStatusFilter" class="ticket-status-filter">
                    <option value="all">All status</option>
                    <option value="open">Open</option>
                    <option value="in progress">In Progress</option>
                    <option value="resolved">Resolved</option>
                </select>

                <button class="ticket-icon-btn" id="filterTicketBtn" type="button" title="Filter">
                    <i class="bi bi-funnel"></i>
                </button>

                <button class="ticket-icon-btn" id="downloadTicketBtn" type="button" title="Download">
                    <i class="bi bi-download"></i>
                </button>
            </div>
        </div>

        <div class="ticket-table-wrapper">
            <table class="ticket-table ">
                <thead>
                    <tr>
                        <th>TICKET ID <i class="bi bi-arrow-down-up"></i></th>
                        <th>SUBJECT <i class="bi bi-arrow-down-up"></i></th>
                        <th>CATEGORY <i class="bi bi-arrow-down-up"></i></th>
                        <th>PRIORITY <i class="bi bi-arrow-down-up"></i></th>
                        <th>ASSIGNED STAFF <i class="bi bi-arrow-down-up"></i></th>
                        <th>LAST UPDATED <i class="bi bi-arrow-down-up"></i></th>
                        <th>STATUS <i class="bi bi-arrow-down-up"></i></th>
                        <th></th>
                    </tr>
                </thead>

                <tbody id="ticketTableBody">
                    <tr>
                        <td><a href="javascript:void(0);" class="ticket-id">TKT-3015</a></td>
                        <td>
                            <div class="ticket-subject">Unable to export sales report</div>
                            <div class="ticket-customer">Elara Diamonds</div>
                        </td>
                        <td>Reports</td>
                        <td><span class="priority-badge priority-low"><span></span> Low</span></td>
                        <td>Ria S.</td>
                        <td>3 hrs ago</td>
                        <td><span class="ticket-status status-resolved"><span></span> Resolved</span></td>
                        <td>
                            <button class="view-customer view-subscriber" type="button" title="View Ticket">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td><a href="javascript:void(0);" class="ticket-id">TKT-3016</a></td>
                        <td>
                            <div class="ticket-subject">Add new branch to subscription</div>
                            <div class="ticket-customer">Mira Fine Jewellery</div>
                        </td>
                        <td>Subscription</td>
                        <td><span class="priority-badge priority-medium"><span></span> Medium</span></td>
                        <td>Karan M.</td>
                        <td>1 hr ago</td>
                        <td><span class="ticket-status status-open"><span></span> Open</span></td>
                        <td>
                            <button class="view-customer view-subscriber" type="button" title="View Ticket">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td><a href="javascript:void(0);" class="ticket-id">TKT-3017</a></td>
                        <td>
                            <div class="ticket-subject">Inventory sync is delayed</div>
                            <div class="ticket-customer">Nayra Gold House</div>
                        </td>
                        <td>Technical</td>
                        <td><span class="priority-badge priority-urgent"><span></span> Urgent</span></td>
                        <td>Ria S.</td>
                        <td>28 min ago</td>
                        <td><span class="ticket-status status-progress"><span></span> In Progress</span></td>
                        <td>
                            <button class="view-customer view-subscriber" type="button" title="View Ticket">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td><a href="javascript:void(0);" class="ticket-id">TKT-3018</a></td>
                        <td>
                            <div class="ticket-subject">Invoice GST number correction</div>
                            <div class="ticket-customer">Aurum Jewels</div>
                        </td>
                        <td>Billing</td>
                        <td><span class="priority-badge priority-high"><span></span> High</span></td>
                        <td>Karan M.</td>
                        <td>12 min ago</td>
                        <td><span class="ticket-status status-open"><span></span> Open</span></td>
                        <td>
                            <button class="view-customer view-subscriber" type="button" title="View Ticket">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="ticket-pagination">
            <div class="pagination-info">Showing 1–4 of 4</div>
            <div class="pagination-buttons">
                <button type="button" disabled>Previous</button>
                <button type="button" class="active">1</button>
                <button type="button" disabled>Next</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('modals')
<!-- CREATE TICKET MODAL -->
<div class="modal fade" id="createTicketModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered create-ticket-dialog">
        <div class="modal-content create-ticket-modal">
            <div class="modal-header create-ticket-header">
                <div class="create-ticket-icon"><i class="bi bi-plus-lg"></i></div>
                <div class="create-ticket-heading">
                    <h4>Create Ticket</h4>
                    <p>Open a support request.</p>
                </div>
                <button type="button" class="ticket-close-btn" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="modal-body create-ticket-body">
                <form id="createTicketForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="ticket-form-label">Name / subject <span>*</span></label>
                            <input type="text" class="form-control ticket-form-control" placeholder="Enter name / subject" required>
                        </div>
                        <div class="col-md-6">
                            <label class="ticket-form-label">Business <span>*</span></label>
                            <input type="text" class="form-control ticket-form-control" placeholder="Enter business" required>
                        </div>
                        <div class="col-md-6">
                            <label class="ticket-form-label">Email / category <span>*</span></label>
                            <input type="text" class="form-control ticket-form-control" placeholder="Enter email / category" required>
                        </div>
                        <div class="col-md-6">
                            <label class="ticket-form-label">Follow-up / priority <span>*</span></label>
                            <input type="text" class="form-control ticket-form-control" placeholder="Enter follow-up / priority" required>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer create-ticket-footer">
                <button type="button" class="ticket-cancel-btn" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="createTicketForm" class="ticket-save-btn">Save changes</button>
            </div>
        </div>
    </div>
</div>

<!-- EDIT TICKET MODAL -->
<div class="modal fade" id="editTicketModal" tabindex="-1" aria-labelledby="editTicketTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered create-ticket-dialog">
        <div class="modal-content create-ticket-modal">
            <div class="modal-header create-ticket-header">
                <div class="create-ticket-icon"><i class="bi bi-plus-lg"></i></div>
                <div class="create-ticket-heading">
                    <h4 id="editTicketTitle">Edit Ticket details</h4>
                    <p>Update the selected record.</p>
                </div>
                <button type="button" class="ticket-close-btn" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="modal-body create-ticket-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="ticket-form-label" for="editTicketName">Name / title <span>*</span></label>
                        <input id="editTicketName" type="text" class="form-control ticket-form-control" placeholder="Enter name / title" required>
                    </div>
                    <div class="col-md-6">
                        <label class="ticket-form-label" for="editTicketStatus">Status <span>*</span></label>
                        <input id="editTicketStatus" type="text" class="form-control ticket-form-control" placeholder="Enter status" required>
                    </div>
                    <div class="col-md-6">
                        <label class="ticket-form-label" for="editTicketOwner">Owner <span>*</span></label>
                        <input id="editTicketOwner" type="text" class="form-control ticket-form-control" placeholder="Enter owner" required>
                    </div>
                    <div class="col-md-6">
                        <label class="ticket-form-label" for="editTicketNote">Internal note <span>*</span></label>
                        <input id="editTicketNote" type="text" class="form-control ticket-form-control" placeholder="Enter internal note" required>
                    </div>
                </div>
            </div>

            <div class="modal-footer create-ticket-footer">
                <button type="button" class="ticket-cancel-btn" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="ticket-save-btn" data-bs-dismiss="modal">Save changes</button>
            </div>
        </div>
    </div>
</div>

<!-- TICKET DETAILS OVERLAY & DRAWER -->
<div class="ticket-drawer-overlay" id="ticketDrawerOverlay"></div>

<div class="ticket-details-drawer" id="ticketDetailsDrawer">
    <div class="ticket-drawer-header">
        <div>
            <span class="drawer-eyebrow">DETAIL VIEW</span>
            <h3>Ticket details</h3>
        </div>
        <button type="button" class="drawer-close-btn" id="closeTicketDrawer">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="drawer-customer-info">
        <div class="drawer-avatar" id="drawerAvatar">EL</div>
        <div>
            <h5 id="drawerBusiness">Elara Diamonds</h5>
            <div class="drawer-meta">
                <span id="drawerTicketId">TKT-3015</span>
                <span class="ticket-status status-resolved" id="drawerStatus">
                    <span></span> Resolved
                </span>
            </div>
        </div>
    </div>

    <div class="ticket-drawer-tabs">
        <button class="drawer-tab active" data-tab="conversation" type="button">Conversation</button>
        <button class="drawer-tab" data-tab="details" type="button">Details</button>
    </div>

    <div class="ticket-drawer-body">
        <div class="drawer-tab-content active" id="conversationTab">
            <div class="drawer-section-title">Customer message</div>
            <div class="message-card customer-message">
                <strong id="customerMessageName">Elara Diamonds</strong>
                <p id="customerMessage">
                    We are unable to reconcile the latest invoice with our GST records.
                    Please help us verify the tax amount.
                </p>
                <small>Today, 9:32 AM</small>
            </div>

            <div class="drawer-section-title history-title">Conversation history</div>
            <div class="message-card admin-message">
                <strong>Ria S.</strong>
                <p>Thanks for reporting this. I am reviewing the invoice and payment details now.</p>
                <small>Today, 9:48 AM</small>
            </div>

            <div class="drawer-section-title reply-title">Reply</div>
            <form id="ticketReplyForm">
                <textarea id="ticketReply" placeholder="Write a helpful response..." required></textarea>
                <button type="button" class="drawer-primary-btn">Send reply</button>
            </form>
            <div id="newReplies"></div>
        </div>
    </div>

    <div class="ticket-drawer-footer">
        <button type="button" class="drawer-resolve-btn" id="resolveTicketBtn">Mark resolved</button>
        <button type="button" class="drawer-edit-btn" id="editTicketBtn"><i class="bi bi-pencil"></i> Edit</button>
        <button type="button" class="drawer-primary-btn" id="saveTicketBtn"><i class="bi bi-check-lg"></i> Save changes</button>
    </div>
</div>
@endpush
