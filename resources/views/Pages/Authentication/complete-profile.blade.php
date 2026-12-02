<?php $page = 'complete-profile'; ?>
@extends('layout.mainlayout')
@section('content')
<div class="login-wrapper d-flex align-items-center justify-content-center py-5" style="min-height: 100vh; background: linear-gradient(135deg, #f5f7fb 0%, #eef2ff 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                    <div class="card-header border-0 py-4 px-4 px-md-5 text-white" style="background: linear-gradient(135deg, #7539ff 0%, #4e22b8 100%);">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                            <div>
                                <span class="badge bg-white text-primary fw-semibold mb-2 px-3 py-1 rounded-pill">
                                    <i class="fas fa-shield-alt me-1"></i> First-Time Setup Required
                                </span>
                                <h3 class="mb-1 text-white fw-bold">Complete Your Business Profile</h3>
                                <p class="mb-0 text-white-50 small">
                                    Please fill in your business address, city, state, and pincode before accessing the software.
                                </p>
                            </div>
                            <a href="{{ route('logout') }}" class="btn btn-sm btn-outline-light rounded-3 px-3">
                                <i class="fas fa-sign-out-alt me-1"></i> Logout
                            </a>
                        </div>
                    </div>

                    <div class="card-body p-4 p-md-5 bg-white">
                        @if (session('info'))
                            <div class="alert alert-info border-0 shadow-sm mb-4">
                                <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger border-0 shadow-sm mb-4">
                                <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger border-0 shadow-sm mb-4">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('admin.complete-profile.store') }}">
                            @csrf

                            <div class="mb-4">
                                <h6 class="text-uppercase text-muted fw-bold small mb-3 border-bottom pb-2">
                                    <i class="fas fa-user-tie text-primary me-2"></i>Account &amp; Business Information
                                </h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control rounded-3"
                                            value="{{ old('name', $admin->name) }}" placeholder="Enter full name" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Company / Jewellery Store Name <span class="text-danger">*</span></label>
                                        <input type="text" name="company" class="form-control rounded-3"
                                            value="{{ old('company', $admin->company) }}" placeholder="Enter company name" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Email Address</label>
                                        <input type="email" class="form-control rounded-3 bg-light"
                                            value="{{ $admin->email }}" readonly>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Mobile Number <span class="text-danger">*</span></label>
                                        <input type="tel" name="phone" class="form-control rounded-3"
                                            value="{{ old('phone', $admin->phone) }}" placeholder="Enter mobile number" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <h6 class="text-uppercase text-muted fw-bold small mb-3 border-bottom pb-2">
                                    <i class="fas fa-map-marker-alt text-primary me-2"></i>Location &amp; Tax Details
                                </h6>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Street Address <span class="text-danger">*</span></label>
                                        <textarea name="address" class="form-control rounded-3" rows="2"
                                            placeholder="Shop / Building / Street Address" required>{{ old('address', $admin->address) }}</textarea>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">City <span class="text-danger">*</span></label>
                                        <input type="text" name="city" class="form-control rounded-3"
                                            value="{{ old('city', $admin->city) }}" placeholder="Enter city" required>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">State <span class="text-danger">*</span></label>
                                        @php
                                            $selectedState = old('state', $admin->state);
                                            $resolvedStateCode = old('state_code', ($stateCodes[$selectedState] ?? $admin->state_code));
                                        @endphp
                                        <select name="state" id="complete_profile_state" class="form-control searchable-select rounded-3" required>
                                            <option value="" data-state-code="">Select State</option>
                                            @foreach ($stateCodes as $stateName => $stateCode)
                                                <option value="{{ $stateName }}"
                                                    data-state-code="{{ $stateCode }}"
                                                    {{ $selectedState === $stateName ? 'selected' : '' }}>
                                                    {{ $stateName }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Pincode <span class="text-danger">*</span></label>
                                        <input type="text" name="pincode" class="form-control rounded-3"
                                            value="{{ old('pincode', $admin->pincode) }}" placeholder="Enter pincode" maxlength="10" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">GSTIN <span class="text-muted fw-normal small">(Optional)</span></label>
                                        <input type="text" name="gstin" class="form-control rounded-3 text-uppercase"
                                            value="{{ old('gstin', $admin->gstin) }}" placeholder="e.g. 27ABCDE1234F1Z5" maxlength="15">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">State Code</label>
                                        <input type="text" name="state_code" id="complete_profile_state_code"
                                            class="form-control rounded-3 bg-light"
                                            value="{{ $resolvedStateCode }}"
                                            placeholder="Auto-filled from state" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end pt-2">
                                <button type="submit" class="btn btn-primary btn-lg px-5 rounded-3 fw-semibold shadow-sm">
                                    Save Details &amp; Continue to Software <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        var $stateSelect = $('#complete_profile_state');
        var $stateCodeInput = $('#complete_profile_state_code');

        function syncStateCode() {
            var code = $stateSelect.find('option:selected').attr('data-state-code') || '';
            $stateCodeInput.val(code);
        }

        if ($.fn.select2) {
            $stateSelect.select2({
                placeholder: 'Select State',
                width: '100%'
            });
        }

        $stateSelect.on('change', syncStateCode);
        syncStateCode();
    });
</script>
@endsection
