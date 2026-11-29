<?php $page = 'add-order'; ?>
@extends('layout.mainlayout')

@section('content')
<div class="page-wrapper">
    <div class="content container-fluid">

        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title">Create Customer Order</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Orders</a></li>
                        <li class="breadcrumb-item active">New Order</li>
                    </ul>
                </div>
                <div class="col-auto">
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Back to Orders
                    </a>
                </div>
            </div>
        </div>
        <!-- /Page Header -->

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa fa-exclamation-circle me-2"></i><strong>Please correct the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Section 1: Customer & Order Meta -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0 text-primary">
                        <i class="fa fa-file-invoice me-2"></i>Order & Customer Details
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Order No <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="order_no" value="{{ old('order_no', $suggestedOrderNo) }}" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Order Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="order_date" value="{{ old('order_date', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Promised Delivery Date</label>
                            <input type="date" class="form-control" name="due_date" value="{{ old('due_date', date('Y-m-d', strtotime('+7 days'))) }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Order Priority</label>
                            <select name="priority" class="form-select">
                                <option value="normal" {{ old('priority', 'normal') == 'normal' ? 'selected' : '' }}>Normal</option>
                                <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Select Customer <span class="text-danger">*</span></label>
                            <select name="customer_id" class="form-select select2" required>
                                <option value="">Select Existing Customer</option>
                                @foreach($customers as $c)
                                    <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                                        {{ $c->name }} ({{ $c->phone ?: 'No Phone' }}) {{ $c->city ? ' - ' . $c->city : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Need a new customer? <a href="{{ route('add-customer') }}" target="_blank">Add Customer in new tab</a></small>
                        </div>
                    </div>
                </div>
            </div>

            @include('orders.partials.order-form-fields')

            <!-- Workflow Quick Option -->
            <div class="card shadow-sm border-0 mb-4 bg-light">
                <div class="card-body">
                    <div class="form-check form-switch fs-6">
                        <input class="form-check-input" type="checkbox" name="assign_immediately" value="1" id="assign_immediately" checked>
                        <label class="form-check-label fw-bold text-dark ms-2" for="assign_immediately">
                            <i class="fa fa-user-plus text-primary me-1"></i> Proceed to Assign to Karigar immediately after creating order
                        </label>
                        <div class="small text-muted ms-4">You will be taken directly to the raw gold issue and Karigar job card screen.</div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mb-5">
                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                <button type="submit" class="btn btn-primary px-5">
                    <i class="fa fa-check me-1"></i> Save Order
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
