@extends('layout.mainlayout')
@section('content')
<style>
    .form-label{
        margin-bottom: 0px;
            color: #4a5568;
            font-weight: 500;
            font-size: 12px;
    }
    </style>
<div class="page-wrapper">
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="content-page-header">
                <div>
                    <h5>Create New Firm</h5>
                    @if(isset($firmPlan))
                        <small class="text-muted">
                            Plan: <strong>{{ $firmPlan['plan_label'] }}</strong> &middot;
                            Firms used:
                            <strong>{{ $firmPlan['current_count'] }} / {{ $firmPlan['is_unlimited'] ? 'Unlimited' : $firmPlan['limit'] }}</strong>
                        </small>
                    @endif
                </div>
            </div>
        </div>
        <!-- /Page Header -->

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-3" role="alert" style="border-radius: 12px;">
                <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-3" role="alert" style="border-radius: 12px;">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm border-0" style="border-radius: 15px;">
                    <div class="card-body">
                        <form action="{{ route('firms.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group mb-3">
                                        <label class="form-label ">Firm Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control" placeholder="Enter Firm Name" required style="border-radius: 8px;">
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group mb-3">
                                        <label class="form-label ">Email Address</label>
                                        <input type="email" name="email" class="form-control" placeholder="Enter Email" style="border-radius: 8px;">
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group mb-3">
                                        <label class="form-label ">Phone Number</label>
                                        <input type="text" name="phone" class="form-control" placeholder="Enter Phone Number" style="border-radius: 8px;">
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group mb-3">
                                        <label class="form-label ">GSTIN</label>
                                        <input type="text" name="gstin" class="form-control" placeholder="Enter GSTIN" style="border-radius: 8px;">
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3">
                                    <div class="form-group mb-3">
                                        <label class="form-label ">Address</label>
                                        <textarea name="address" class="form-control" placeholder="Enter Address" rows="3" style="border-radius: 8px;"></textarea>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group mb-3">
                                        <label class="form-label ">City</label>
                                        <input type="text" name="city" class="form-control" placeholder="Enter City" style="border-radius: 8px;">
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group mb-3">
                                        <label class="form-label ">State</label>
                                        <input type="text" name="state" class="form-control" placeholder="Enter State" style="border-radius: 8px;">
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group mb-3">
                                        <label class="form-label ">Postal Code</label>
                                        <input type="text" name="postalcode" class="form-control" placeholder="Enter Postal Code" style="border-radius: 8px;">
                                    </div>
                                </div>
                            </div>
                            <div class="text-end mt-4">
                                <button type="reset" class="btn btn-secondary me-2 shadow-sm" style="border-radius: 8px;">Reset</button>
                                <button type="submit" class="btn btn-primary shadow-sm" style="border-radius: 8px;">Create Firm</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
