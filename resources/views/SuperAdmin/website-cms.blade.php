@extends('layout.superadmin')

@section('title', 'Website CMS - JewelERP Super Admin')

@section('content')
<div class="cms-wrapper">
    <div class="reports-breadcrumb">
        <a href="{{ route('superadmin.dashboard') }}" class="text-decoration-none text-muted">JewelERP</a>
        <i class="bi bi-chevron-right"></i>
        <strong>Website CMS</strong>
    </div>

    <!-- PAGE HEADER -->
    <div class="cms-heading">
        <div>
            <h2>Website CMS</h2>
            <p>Edit, preview and manage customer-facing website content.</p>
        </div>

        <a href="{{ route('invoice-front') }}" target="_blank" class="primary-btn text-decoration-none">
            <i class="bi bi-box-arrow-up-right me-2"></i> Preview live website
        </a>
    </div>

    <!-- PUBLISH STATUS -->
    <div class="publish-status">
        <div class="live-info">
            <span class="live-dot"></span>
            <div>
                <strong>JewelERP front website is live</strong>
                <small id="publishInfo">
                    {{ $solutionsCount }} Solutions · {{ $faqsCount }} FAQs · {{ $testimonialsCount }} Testimonials · {{ $videosCount }} Videos
                </small>
            </div>
        </div>

        <div class="publish-actions">
            <a href="{{ route('superadmin.cms') }}" class="outline-btn text-decoration-none">
                <i class="bi bi-images me-2"></i> Home Images
            </a>
            <a href="{{ route('superadmin.cms.home.edit') }}" class="primary-btn text-decoration-none">
                <i class="bi bi-pencil me-2"></i> Edit Banners
            </a>
        </div>
    </div>

    <!-- MAIN CMS LAYOUT -->
    <div class="cms-layout">
        <!-- PAGE STRUCTURE SIDEBAR -->
        <aside class="page-structure">
            <div class="structure-title">WEBSITE SECTIONS</div>

            <a href="{{ route('superadmin.cms.home.edit') }}" class="structure-item active text-decoration-none">
                <span class="number">1</span>
                Home Banners
                <i class="bi bi-chevron-right"></i>
            </a>

            <a href="{{ route('superadmin.cms.home.benefits.edit') }}" class="structure-item text-decoration-none">
                <span class="number">2</span>
                Home Benefits
                <i class="bi bi-chevron-right"></i>
            </a>

            <a href="{{ route('superadmin.cms.dashboard') }}" class="structure-item text-decoration-none">
                <span class="number">3</span>
                Dashboard Image
                <i class="bi bi-chevron-right"></i>
            </a>

            <a href="{{ route('superadmin.cms.solutions.index') }}" class="structure-item text-decoration-none">
                <span class="number">4</span>
                Our Solutions ({{ $solutionsCount }})
                <i class="bi bi-chevron-right"></i>
            </a>

            <a href="{{ route('superadmin.cms.ai-tools.edit') }}" class="structure-item text-decoration-none">
                <span class="number">5</span>
                AI Tools
                <i class="bi bi-chevron-right"></i>
            </a>

            <a href="{{ route('superadmin.cms.faq.index') }}" class="structure-item text-decoration-none">
                <span class="number">6</span>
                FAQs ({{ $faqsCount }})
                <i class="bi bi-chevron-right"></i>
            </a>

            <a href="{{ route('superadmin.cms.testimonials.index') }}" class="structure-item text-decoration-none">
                <span class="number">7</span>
                Testimonials ({{ $testimonialsCount }})
                <i class="bi bi-chevron-right"></i>
            </a>

            <a href="{{ route('superadmin.cms.videos.index') }}" class="structure-item text-decoration-none">
                <span class="number">8</span>
                Tutorial Videos ({{ $videosCount }})
                <i class="bi bi-chevron-right"></i>
            </a>
        </aside>

        <!-- EDITOR CONTENT -->
        <main class="cms-editor">
            <div class="section-panel active">
                <div class="editor-heading">
                    <h4>Website Content Overview</h4>
                    <p>Manage banners, benefits, solutions, FAQs, testimonials, and tutorial videos stored in your CMS database.</p>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="fw-semibold mb-1">Home Banners &amp; Mobile Slides</h6>
                                <p class="text-muted small mb-3">Update desktop (1400x600) and mobile (768x1000) hero banners.</p>
                            </div>
                            <a href="{{ route('superadmin.cms.home.edit') }}" class="outline-btn text-decoration-none text-center">Manage Home Banners</a>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="fw-semibold mb-1">Home Benefits &amp; Dashboard Preview</h6>
                                <p class="text-muted small mb-3">Configure homepage benefit cards and product preview image.</p>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('superadmin.cms.home.benefits.edit') }}" class="outline-btn text-decoration-none flex-fill text-center">Benefits</a>
                                <a href="{{ route('superadmin.cms.dashboard') }}" class="outline-btn text-decoration-none flex-fill text-center">Dashboard Img</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="fw-semibold mb-1">Our Solutions ({{ $solutionsCount }})</h6>
                                <p class="text-muted small mb-3">Add or edit industry solutions showcased on the landing page.</p>
                            </div>
                            <a href="{{ route('superadmin.cms.solutions.index') }}" class="outline-btn text-decoration-none text-center">Manage Solutions</a>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="fw-semibold mb-1">Purchase Management Page</h6>
                                <p class="text-muted small mb-3">Edit the purchase management page text, features, workflow, and images.</p>
                            </div>
                            <a href="{{ route('superadmin.cms.purchase-management.edit') }}" class="outline-btn text-decoration-none text-center">Manage Purchase Page</a>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="fw-semibold mb-1">Karigar &amp; Job Work Page</h6>
                                <p class="text-muted small mb-3">Edit the job work page text, features, workflow, and images.</p>
                            </div>
                            <a href="{{ route('superadmin.cms.karigar-job-work.edit') }}" class="outline-btn text-decoration-none text-center">Manage Karigar Page</a>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="fw-semibold mb-1">Barcode &amp; RFID Tagging Page</h6>
                                <p class="text-muted small mb-3">Edit barcode tagging page text, features, workflow, and images.</p>
                            </div>
                            <a href="{{ route('superadmin.cms.barcode-tagging.edit') }}" class="outline-btn text-decoration-none text-center">Manage Barcode Page</a>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="fw-semibold mb-1">Discount &amp; Scheme Management Page</h6>
                                <p class="text-muted small mb-3">Edit discount page text, features, workflow, and images.</p>
                            </div>
                            <a href="{{ route('superadmin.cms.discount-scheme.edit') }}" class="outline-btn text-decoration-none text-center">Manage Discount Page</a>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="fw-semibold mb-1">Real-Time MIS Reports Page</h6>
                                <p class="text-muted small mb-3">Edit MIS page text, features, workflow, and images.</p>
                            </div>
                            <a href="{{ route('superadmin.cms.real-time-mis.edit') }}" class="outline-btn text-decoration-none text-center">Manage MIS Page</a>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="fw-semibold mb-1">Multi-Branch Management Page</h6>
                                <p class="text-muted small mb-3">Edit multi-branch page text, features, workflow, and images.</p>
                            </div>
                            <a href="{{ route('superadmin.cms.multi-branch.edit') }}" class="outline-btn text-decoration-none text-center">Manage Multi-Branch Page</a>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="fw-semibold mb-1">Old Gold Exchange Page</h6>
                                <p class="text-muted small mb-3">Edit old-gold exchange page text, features, workflow, and images.</p>
                            </div>
                            <a href="{{ route('superadmin.cms.old-gold.edit') }}" class="outline-btn text-decoration-none text-center">Manage Old Gold Page</a>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="fw-semibold mb-1">Inventory Management Page</h6>
                                <p class="text-muted small mb-3">Edit inventory page text, features, workflow, and images.</p>
                            </div>
                            <a href="{{ route('superadmin.cms.inventory-management.edit') }}" class="outline-btn text-decoration-none text-center">Manage Inventory Page</a>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="fw-semibold mb-1">FAQs, Testimonials &amp; Videos</h6>
                                <p class="text-muted small mb-3">Keep customer stories, FAQs, and tutorial videos up to date.</p>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('superadmin.cms.faq.index') }}" class="outline-btn text-decoration-none flex-fill text-center">FAQs</a>
                                <a href="{{ route('superadmin.cms.testimonials.index') }}" class="outline-btn text-decoration-none flex-fill text-center">Stories</a>
                                <a href="{{ route('superadmin.cms.videos.index') }}" class="outline-btn text-decoration-none flex-fill text-center">Videos</a>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($banners && ($banners->image1 || $banners->image2 || $banners->image3))
                    <div class="mt-3">
                        <h6 class="fw-semibold mb-2">Current Active Home Banners</h6>
                        <div class="row g-2">
                            @foreach ([1, 2, 3] as $pos)
                                @if ($banners->{'image' . $pos})
                                    <div class="col-md-4">
                                        <img src="{{ asset($banners->{'image' . $pos}) }}" alt="Banner {{ $pos }}" class="img-fluid rounded border" style="max-height: 110px; width: 100%; object-fit: cover;">
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </main>
    </div>
</div>
@endsection
