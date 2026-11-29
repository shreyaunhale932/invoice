@php
    $isEdit = isset($order) && $order !== null;

    $selectedMetal = old('metal_type', $isEdit ? $order->metal_type : 'Gold');
    $selectedPurity = old('purity', $isEdit ? $order->purity : '22K (916)');
    $selectedCategory = old('category_id', $isEdit ? $order->category_id : '');
    $selectedSubcategory = old('subcategory_id', $isEdit ? $order->subcategory_id : '');

    $defaultGross = old('expected_gross_weight', $isEdit ? $order->expected_gross_weight : '0.000');
    $defaultNet = old('expected_net_weight', $isEdit ? $order->expected_net_weight : '0.000');
    $defaultWastagePct = old('wastage_percent', $isEdit ? ($order->wastage_percent ?? '0.00') : '0.00');
    $defaultWastageWt = old('wastage_weight', $isEdit ? ($order->wastage_weight ?? '0.000') : '0.000');
    $defaultWastageAmt = old('wastage_amount', $isEdit ? ($order->wastage_amount ?? '0.00') : '0.00');

    $defaultRate = old('estimated_rate', $isEdit ? $order->estimated_rate : '0.00');
    $defaultMaking = old('estimated_making_charges', $isEdit ? $order->estimated_making_charges : '0.00');
    $defaultStoneCharges = old('estimated_stone_charges', $isEdit ? ($order->estimated_stone_charges ?? '0.00') : '0.00');
    $defaultOther = old('estimated_other_charges', $isEdit ? $order->estimated_other_charges : '0.00');
    $defaultTotal = old('estimated_total_amount', $isEdit ? $order->estimated_total_amount : '0.00');

    $defaultAdvance = old('advance_amount', $isEdit ? $order->advance_amount : '0.00');
    $defaultPaymentMode = old('advance_payment_mode', $isEdit ? $order->advance_payment_mode : 'Cash');
    $defaultAdvanceMetal = old('advance_metal_weight', $isEdit ? $order->advance_metal_weight : '0.000');

    $stoneRows = old('stones', $isEdit ? ($order->stone_details ?? []) : []);
    if (!is_array($stoneRows) || count($stoneRows) === 0) {
        $stoneRows = [
            ['name' => '', 'pieces' => '', 'weight' => '', 'unit' => 'ct', 'rate' => '', 'amount' => '', 'remarks' => '']
        ];
    }

    $standardPurities = [
        '22K (916)' => '22K (916)',
        '18K (750)' => '18K (750)',
        '14K (585)' => '14K (585)',
        '24K (999)' => '24K (999)',
        'PT950'     => 'PT950 (Platinum 95%)',
        'Silver 925'=> 'Silver 925',
    ];
@endphp

<!-- Section 2: Jewellery Item Specification -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-bottom">
        <h5 class="card-title mb-0 text-primary">
            <i class="fa fa-gem me-2"></i>Jewellery Item Specification
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label fw-bold">Jewellery Item Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="item_name" value="{{ old('item_name', $isEdit ? $order->item_name : '') }}" placeholder="e.g. Bridal Choker Necklace, Diamond Solitaire Ring" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-bold">Category</label>
                <select name="category_id" id="category_id" class="form-select">
                    <option value="">Select Category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->category_id }}" {{ $selectedCategory == $cat->category_id ? 'selected' : '' }}>
                            {{ $cat->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-bold">Subcategory</label>
                <select name="subcategory_id" id="subcategory_id" class="form-select">
                    <option value="">Select Subcategory</option>
                    @foreach($categories as $cat)
                        @foreach($cat->subcategories as $sub)
                            <option value="{{ $sub->subcategory_id }}" data-cat="{{ $cat->category_id }}" {{ $selectedSubcategory == $sub->subcategory_id ? 'selected' : '' }}>
                                {{ $cat->category_name }} &rsaquo; {{ $sub->subcategory_name }}
                            </option>
                        @endforeach
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">Metal Type <span class="text-danger">*</span></label>
                <select name="metal_type" id="metal_type" class="form-select">
                    <option value="Gold" {{ $selectedMetal == 'Gold' ? 'selected' : '' }}>Gold</option>
                    <option value="Yellow Gold" {{ in_array($selectedMetal, ['Yellow Gold', 'Gold - Yellow Gold', 'Gold – Yellow Gold']) ? 'selected' : '' }}>Gold – Yellow Gold</option>
                    <option value="Rose Gold" {{ $selectedMetal == 'Rose Gold' ? 'selected' : '' }}>Gold – Rose Gold</option>
                    <option value="White Gold" {{ $selectedMetal == 'White Gold' ? 'selected' : '' }}>Gold – White Gold</option>
                    <option value="Silver" {{ $selectedMetal == 'Silver' ? 'selected' : '' }}>Silver</option>
                    <option value="Platinum" {{ $selectedMetal == 'Platinum' ? 'selected' : '' }}>Platinum</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">Purity / Karat</label>
                <select name="purity" id="purity" class="form-select">
                    <option value="">Select Purity</option>
                    @foreach($standardPurities as $val => $label)
                        <option value="{{ $val }}" {{ $selectedPurity == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                    @foreach($purities as $p)
                        @php
                            $pVal = trim($p->purity_value . ' ' . $p->purity_type);
                            $pDisplay = $p->purity_type === 'karat'
                                ? $p->purity_value . 'K'
                                : ($p->purity_type === 'percent' ? $p->purity_value . '%' : $pVal);
                        @endphp
                        <option value="{{ $pVal }}" {{ $selectedPurity == $pVal ? 'selected' : '' }}>
                            {{ $pDisplay }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">Expected Gross Weight (g)</label>
                <div class="input-group">
                    <input type="number" step="0.001" min="0" class="form-control calc-trigger" name="expected_gross_weight" id="expected_gross_weight" value="{{ $defaultGross }}" placeholder="0.000">
                    <span class="input-group-text">g</span>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">Expected Net Weight (g)</label>
                <div class="input-group">
                    <input type="number" step="0.001" min="0" class="form-control calc-trigger" name="expected_net_weight" id="expected_net_weight" value="{{ $defaultNet }}" placeholder="0.000">
                    <span class="input-group-text">g</span>
                </div>
                <small class="text-muted" id="net_wt_helper">Metal weight excluding stones</small>
            </div>

            <!-- Wastage Inputs -->
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">Wastage (%)</label>
                <div class="input-group">
                    <input type="number" step="0.01" min="0" max="100" class="form-control calc-trigger" name="wastage_percent" id="wastage_percent" value="{{ $defaultWastagePct }}" placeholder="0.00">
                    <span class="input-group-text">%</span>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">Wastage Weight (g)</label>
                <div class="input-group">
                    <input type="number" step="0.001" min="0" class="form-control" name="wastage_weight" id="wastage_weight" value="{{ $defaultWastageWt }}" placeholder="0.000">
                    <span class="input-group-text">g</span>
                </div>
                <small class="text-muted">Chargeable Wt: <strong id="chargeable_metal_wt_display">0.000 g</strong></small>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">Size / Dimensions</label>
                <input type="text" class="form-control" name="size" value="{{ old('size', $isEdit ? $order->size : '') }}" placeholder="e.g. Ring Size 14 / Length 18 inch">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">Design Code / Catalog Ref</label>
                <input type="text" class="form-control" name="design_code" value="{{ old('design_code', $isEdit ? $order->design_code : '') }}" placeholder="e.g. DSN-502">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">{{ $isEdit ? 'Change Reference Design Photo' : 'Reference Design Photo / Sketch' }}</label>
                <input type="file" class="form-control" name="image" id="design_image" accept="image/*">
                <small class="text-muted">JPG, PNG, WEBP (Max 5MB)</small>
                @if($isEdit && $order->image)
                    <div id="image_preview_box" class="mt-2">
                        <img id="preview_img" src="{{ asset($order->image) }}" alt="Current design" class="rounded border p-1" style="max-height: 120px; object-fit: contain;">
                        <small class="text-muted d-block">Current uploaded design</small>
                    </div>
                @else
                    <div id="image_preview_box" class="mt-2" style="display: none;">
                        <img id="preview_img" src="#" alt="Preview" class="rounded border p-1" style="max-height: 120px; object-fit: contain;">
                    </div>
                @endif
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Special Customization Instructions & Specifications</label>
                <textarea class="form-control" name="specifications" rows="3" placeholder="Specify polish type (rhodium/antique), engraving name/date, clasp type, etc.">{{ old('specifications', $isEdit ? $order->specifications : '') }}</textarea>
            </div>
        </div>
    </div>
</div>

<!-- Section 2B: Stone / Diamond Details -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="card-title mb-0 text-primary">
            <i class="fa fa-shapes me-2"></i>Stone / Diamond Details
        </h5>
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-light text-dark border px-3 py-2" id="stone_summary_badge">
                Total: <strong id="stone_total_pcs_badge">0</strong> pcs |
                <strong id="stone_total_wt_badge">0.000</strong> g |
                <strong id="stone_total_amt_badge">₹0.00</strong>
            </span>
            <button type="button" class="btn btn-sm btn-outline-primary" id="add_stone_row_btn">
                <i class="fa fa-plus me-1"></i> Add Stone
            </button>
        </div>
    </div>
    <div class="card-body">
        <datalist id="stone_name_suggestions">
            @foreach($stones ?? [] as $st)
                <option value="{{ $st->name }}"></option>
            @endforeach
            <option value="Diamond"></option>
            <option value="Ruby"></option>
            <option value="Emerald"></option>
            <option value="Sapphire"></option>
            <option value="CZ / American Diamond"></option>
            <option value="Pearl"></option>
            <option value="Polki"></option>
            <option value="Kundan"></option>
        </datalist>

        <input type="hidden" name="stone_weight" id="stone_weight_total" value="{{ old('stone_weight', $isEdit ? ($order->stone_weight ?? 0) : 0) }}">
        <input type="hidden" name="stone_pieces" id="stone_pieces_total" value="{{ old('stone_pieces', $isEdit ? ($order->stone_pieces ?? 0) : 0) }}">

        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0" id="stone_details_table">
                <thead class="table-light small">
                    <tr>
                        <th style="min-width: 170px;">Stone Name / Type</th>
                        <th style="width: 95px;">Pieces</th>
                        <th style="width: 120px;">Weight</th>
                        <th style="width: 95px;">Unit</th>
                        <th style="width: 125px;">Rate (₹)</th>
                        <th style="width: 135px;">Amount (₹)</th>
                        <th style="min-width: 160px;">Quality / Remarks</th>
                        <th style="width: 55px;" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody id="stone_rows_body">
                    @foreach($stoneRows as $idx => $sRow)
                        <tr class="stone-row">
                            <td>
                                <input type="text" class="form-control form-control-sm stone-name" name="stones[{{ $idx }}][name]" list="stone_name_suggestions" value="{{ $sRow['name'] ?? '' }}" placeholder="e.g. Diamond, Ruby, CZ">
                            </td>
                            <td>
                                <input type="number" min="0" step="1" class="form-control form-control-sm stone-pieces" name="stones[{{ $idx }}][pieces]" value="{{ $sRow['pieces'] ?? '' }}" placeholder="0">
                            </td>
                            <td>
                                <input type="number" min="0" step="0.001" class="form-control form-control-sm stone-weight" name="stones[{{ $idx }}][weight]" value="{{ $sRow['weight'] ?? '' }}" placeholder="0.000">
                            </td>
                            <td>
                                <select class="form-select form-select-sm stone-unit" name="stones[{{ $idx }}][unit]">
                                    <option value="ct" {{ ($sRow['unit'] ?? 'ct') === 'ct' ? 'selected' : '' }}>ct</option>
                                    <option value="g" {{ ($sRow['unit'] ?? 'ct') === 'g' ? 'selected' : '' }}>g</option>
                                </select>
                            </td>
                            <td>
                                <input type="number" min="0" step="0.01" class="form-control form-control-sm stone-rate" name="stones[{{ $idx }}][rate]" value="{{ $sRow['rate'] ?? '' }}" placeholder="0.00">
                            </td>
                            <td>
                                <input type="number" min="0" step="0.01" class="form-control form-control-sm stone-amount" name="stones[{{ $idx }}][amount]" value="{{ $sRow['amount'] ?? '' }}" placeholder="0.00">
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm stone-remarks" name="stones[{{ $idx }}][remarks]" value="{{ $sRow['remarks'] ?? '' }}" placeholder="Cut / Clarity / Color">
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-stone-row" title="Remove Stone">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <small class="text-muted d-block mt-2">
            Note: 1 carat (ct) = 0.200 grams. When Expected Gross Weight is entered, Net Weight automatically deducts total stone weight in grams.
        </small>
    </div>
</div>

<!-- Section 3: Financial Estimation & Advance Payment -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-bottom">
        <h5 class="card-title mb-0 text-primary">
            <i class="fa fa-coins me-2"></i>Estimated Pricing, Wastage & Customer Advance
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">
                    Est. Metal Rate / g (₹)
                    <span id="rate_fetch_badge" class="badge bg-light text-muted border ms-1 fw-normal">Manual</span>
                </label>
                <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="number" step="0.01" min="0" class="form-control calc-trigger" name="estimated_rate" id="estimated_rate" value="{{ $defaultRate }}">
                    <button type="button" class="btn btn-outline-secondary" id="fetch_metal_rate_btn" title="Fetch saved rate for selected metal & purity">
                        <i class="fa fa-sync-alt"></i>
                    </button>
                </div>
                <small class="text-muted" id="rate_status_text">Auto-updates on metal & purity change</small>
            </div>
            <div class="col-md-2 mb-3">
                <label class="form-label fw-bold">Wastage Amt (₹)</label>
                <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="number" step="0.01" min="0" class="form-control bg-light" name="wastage_amount" id="wastage_amount" value="{{ $defaultWastageAmt }}" readonly>
                </div>
            </div>
            <div class="col-md-2 mb-3">
                <label class="form-label fw-bold">Making Charges (₹)</label>
                <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="number" step="0.01" min="0" class="form-control calc-trigger" name="estimated_making_charges" id="estimated_making_charges" value="{{ $defaultMaking }}">
                </div>
            </div>
            <div class="col-md-2 mb-3">
                <label class="form-label fw-bold">Stone Charges (₹)</label>
                <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="number" step="0.01" min="0" class="form-control calc-trigger" name="estimated_stone_charges" id="estimated_stone_charges" value="{{ $defaultStoneCharges }}">
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">Other Charges (₹)</label>
                <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="number" step="0.01" min="0" class="form-control calc-trigger" name="estimated_other_charges" id="estimated_other_charges" value="{{ $defaultOther }}">
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label fw-bold">Total Estimated Amount (₹)</label>
                <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="number" step="0.01" min="0" class="form-control fw-bold text-primary bg-light" name="estimated_total_amount" id="estimated_total_amount" value="{{ $defaultTotal }}">
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">Advance Payment Received (₹)</label>
                <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="number" step="0.01" min="0" class="form-control calc-trigger fw-bold text-success" name="advance_amount" id="advance_amount" value="{{ $defaultAdvance }}">
                </div>
            </div>
            <div class="col-md-2 mb-3">
                <label class="form-label fw-bold">Payment Mode</label>
                <select name="advance_payment_mode" class="form-select">
                    <option value="Cash" {{ $defaultPaymentMode == 'Cash' ? 'selected' : '' }}>Cash</option>
                    <option value="UPI / Online" {{ $defaultPaymentMode == 'UPI / Online' ? 'selected' : '' }}>UPI / Online / QR</option>
                    <option value="Bank Transfer" {{ $defaultPaymentMode == 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer / NEFT</option>
                    <option value="Cheque" {{ $defaultPaymentMode == 'Cheque' ? 'selected' : '' }}>Cheque</option>
                    <option value="Card" {{ $defaultPaymentMode == 'Card' ? 'selected' : '' }}>Debit / Credit Card</option>
                    <option value="Old Metal Only" {{ $defaultPaymentMode == 'Old Metal Only' ? 'selected' : '' }}>Old Metal Given Only</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">Old Metal Advance (g)</label>
                <div class="input-group">
                    <input type="number" step="0.001" min="0" class="form-control" name="advance_metal_weight" value="{{ $defaultAdvanceMetal }}">
                    <span class="input-group-text">g</span>
                </div>
                <small class="text-muted">Old jewellery deposited as advance</small>
            </div>

            <div class="col-md-12 mb-2">
                <div class="alert alert-light border d-flex justify-content-between align-items-center flex-wrap gap-2 mb-0">
                    <div class="small text-muted" id="cost_breakdown_display">
                        Metal Value: ₹0.00 + Wastage: ₹0.00 + Making: ₹0.00 + Stones: ₹0.00 + Other: ₹0.00
                    </div>
                    <div>
                        <span class="fw-bold text-muted me-2">Estimated Balance Due on Delivery:</span>
                        <span class="fs-5 fw-bold text-danger" id="balance_display">₹0.00</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const isEditMode = @json($isEdit);
    const metalRateUrl = @json(route('orders.metal-rate'));

    // Image preview
    const imageInput = document.getElementById('design_image');
    const previewBox = document.getElementById('image_preview_box');
    const previewImg = document.getElementById('preview_img');

    if (imageInput) {
        imageInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewBox.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else if (!isEditMode) {
                previewBox.style.display = 'none';
            }
        });
    }

    // Category -> Subcategory filtering
    const categorySelect = document.getElementById('category_id');
    const subcategorySelect = document.getElementById('subcategory_id');
    function filterSubcategories() {
        if (!categorySelect || !subcategorySelect) return;
        const catId = categorySelect.value;
        Array.from(subcategorySelect.options).forEach(opt => {
            if (!opt.value) return;
            const matches = !catId || opt.dataset.cat === catId;
            opt.hidden = !matches;
            if (!matches && opt.selected) {
                subcategorySelect.value = '';
            }
        });
    }
    if (categorySelect) {
        categorySelect.addEventListener('change', filterSubcategories);
        filterSubcategories();
    }

    // Element refs
    const metalSelect = document.getElementById('metal_type');
    const puritySelect = document.getElementById('purity');
    const grossInput = document.getElementById('expected_gross_weight');
    const netInput = document.getElementById('expected_net_weight');
    const wastagePctInput = document.getElementById('wastage_percent');
    const wastageWtInput = document.getElementById('wastage_weight');
    const wastageAmtInput = document.getElementById('wastage_amount');
    const chargeableWtDisplay = document.getElementById('chargeable_metal_wt_display');

    const rateInput = document.getElementById('estimated_rate');
    const makingInput = document.getElementById('estimated_making_charges');
    const stoneChargesInput = document.getElementById('estimated_stone_charges');
    const otherInput = document.getElementById('estimated_other_charges');
    const totalInput = document.getElementById('estimated_total_amount');
    const advanceInput = document.getElementById('advance_amount');

    const rateBadge = document.getElementById('rate_fetch_badge');
    const rateStatusText = document.getElementById('rate_status_text');
    const fetchRateBtn = document.getElementById('fetch_metal_rate_btn');

    let manualTotalOverride = false;
    let stoneChargesManuallyEdited = false;

    function formatINR(num) {
        return '₹' + (num || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    // Smart Purity pairing when Metal Type changes
    function syncDefaultPurityForMetal() {
        if (!metalSelect || !puritySelect) return;
        const metal = metalSelect.value;
        const currentPurity = puritySelect.value;

        if (metal === 'Platinum') {
            if (!currentPurity || !currentPurity.toUpperCase().includes('PT')) {
                puritySelect.value = 'PT950';
            }
        } else if (metal === 'Silver') {
            if (!currentPurity || !currentPurity.toLowerCase().includes('silver')) {
                puritySelect.value = 'Silver 925';
            }
        } else {
            // Gold / Yellow Gold / Rose Gold / White Gold
            if (!currentPurity || currentPurity === 'PT950' || currentPurity === 'Silver 925') {
                puritySelect.value = '22K (916)';
            }
        }
    }

    // Automatic Metal Rate Fetch
    async function fetchAndApplyMetalRate(forceApply = false) {
        if (!metalSelect || !puritySelect || !rateInput) return;
        const metal = metalSelect.value;
        const purity = puritySelect.value;

        if (rateBadge) {
            rateBadge.className = 'badge bg-warning text-dark ms-1 fw-normal';
            rateBadge.innerText = 'Fetching...';
        }

        try {
            const url = `${metalRateUrl}?metal_type=${encodeURIComponent(metal)}&purity=${encodeURIComponent(purity)}`;
            const resp = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!resp.ok) throw new Error('HTTP ' + resp.status);
            const data = await resp.json();

            if (data.found && data.rate !== null) {
                const currentVal = parseFloat(rateInput.value) || 0;
                if (forceApply || currentVal === 0 || !isEditMode) {
                    rateInput.value = parseFloat(data.rate).toFixed(2);
                    manualTotalOverride = false;
                }
                if (rateBadge) {
                    rateBadge.className = 'badge bg-success text-white ms-1 fw-normal';
                    rateBadge.innerText = data.derived ? 'Auto (Calc)' : 'Auto';
                }
                if (rateStatusText) {
                    rateStatusText.innerText = `Applied: ${data.matched_label} (₹${parseFloat(data.rate).toFixed(2)}/g)`;
                }
            } else {
                if (forceApply) {
                    rateInput.value = '0.00';
                    manualTotalOverride = false;
                }
                if (rateBadge) {
                    rateBadge.className = 'badge bg-secondary text-white ms-1 fw-normal';
                    rateBadge.innerText = 'Manual';
                }
                if (rateStatusText) {
                    rateStatusText.innerText = `No saved rate for ${metal} ${purity || ''} — enter rate manually`;
                }
            }
        } catch (err) {
            if (rateBadge) {
                rateBadge.className = 'badge bg-light text-muted border ms-1 fw-normal';
                rateBadge.innerText = 'Manual';
            }
        }

        recalculateWastageFromPercent();
        calculateFinancials();
    }

    // Wastage calculations
    function recalculateWastageFromPercent() {
        const netWt = parseFloat(netInput.value) || 0;
        const pct = parseFloat(wastagePctInput.value) || 0;
        const rate = parseFloat(rateInput.value) || 0;

        const wWt = (netWt * pct) / 100;
        const wAmt = wWt * rate;

        wastageWtInput.value = wWt.toFixed(3);
        wastageAmtInput.value = wAmt.toFixed(2);
        if (chargeableWtDisplay) {
            chargeableWtDisplay.innerText = (netWt + wWt).toFixed(3) + ' g';
        }
    }

    function recalculateWastageFromWeight() {
        const netWt = parseFloat(netInput.value) || 0;
        const wWt = parseFloat(wastageWtInput.value) || 0;
        const rate = parseFloat(rateInput.value) || 0;

        const pct = netWt > 0 ? (wWt / netWt) * 100 : 0;
        const wAmt = wWt * rate;

        wastagePctInput.value = pct.toFixed(2);
        wastageAmtInput.value = wAmt.toFixed(2);
        if (chargeableWtDisplay) {
            chargeableWtDisplay.innerText = (netWt + wWt).toFixed(3) + ' g';
        }
    }

    // Financial calculations
    function calculateFinancials() {
        const netWt = parseFloat(netInput.value) || 0;
        const rate = parseFloat(rateInput.value) || 0;
        const wAmt = parseFloat(wastageAmtInput.value) || 0;
        const making = parseFloat(makingInput.value) || 0;
        const stone = parseFloat(stoneChargesInput.value) || 0;
        const other = parseFloat(otherInput.value) || 0;
        const advance = parseFloat(advanceInput.value) || 0;

        const metalVal = netWt * rate;
        let total = metalVal + wAmt + making + stone + other;

        if (manualTotalOverride) {
            total = parseFloat(totalInput.value) || 0;
        } else {
            totalInput.value = total.toFixed(2);
        }

        const breakdownEl = document.getElementById('cost_breakdown_display');
        if (breakdownEl) {
            breakdownEl.innerText =
                `Metal: ${formatINR(metalVal)} + Wastage: ${formatINR(wAmt)} + Making: ${formatINR(making)} + Stones: ${formatINR(stone)} + Other: ${formatINR(other)}`;
        }

        const balance = Math.max(0, total - advance);
        document.getElementById('balance_display').innerText = formatINR(balance);
    }

    // Stone Details dynamic table
    const stoneRowsBody = document.getElementById('stone_rows_body');
    const addStoneBtn = document.getElementById('add_stone_row_btn');
    let stoneIndexCounter = stoneRowsBody ? stoneRowsBody.querySelectorAll('.stone-row').length : 1;

    function createStoneRowHtml(idx) {
        return `
        <tr class="stone-row">
            <td>
                <input type="text" class="form-control form-control-sm stone-name" name="stones[${idx}][name]" list="stone_name_suggestions" placeholder="e.g. Diamond, Ruby, CZ">
            </td>
            <td>
                <input type="number" min="0" step="1" class="form-control form-control-sm stone-pieces" name="stones[${idx}][pieces]" placeholder="0">
            </td>
            <td>
                <input type="number" min="0" step="0.001" class="form-control form-control-sm stone-weight" name="stones[${idx}][weight]" placeholder="0.000">
            </td>
            <td>
                <select class="form-select form-select-sm stone-unit" name="stones[${idx}][unit]">
                    <option value="ct" selected>ct</option>
                    <option value="g">g</option>
                </select>
            </td>
            <td>
                <input type="number" min="0" step="0.01" class="form-control form-control-sm stone-rate" name="stones[${idx}][rate]" placeholder="0.00">
            </td>
            <td>
                <input type="number" min="0" step="0.01" class="form-control form-control-sm stone-amount" name="stones[${idx}][amount]" placeholder="0.00">
            </td>
            <td>
                <input type="text" class="form-control form-control-sm stone-remarks" name="stones[${idx}][remarks]" placeholder="Cut / Clarity / Color">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger remove-stone-row" title="Remove Stone">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        </tr>`;
    }

    function updateStoneRowAmount(row) {
        const weight = parseFloat(row.querySelector('.stone-weight').value) || 0;
        const pieces = parseFloat(row.querySelector('.stone-pieces').value) || 0;
        const rate = parseFloat(row.querySelector('.stone-rate').value) || 0;
        const amtInput = row.querySelector('.stone-amount');

        if (rate > 0 || weight > 0 || pieces > 0) {
            const qty = weight > 0 ? weight : pieces;
            amtInput.value = (qty * rate).toFixed(2);
        }
    }

    function recalculateStoneTotals(syncNetWeight = true) {
        let totalPcs = 0;
        let totalWtGrams = 0;
        let totalAmt = 0;

        document.querySelectorAll('#stone_rows_body .stone-row').forEach(row => {
            const pcs = parseInt(row.querySelector('.stone-pieces').value, 10) || 0;
            const wt = parseFloat(row.querySelector('.stone-weight').value) || 0;
            const unit = row.querySelector('.stone-unit').value;
            const amt = parseFloat(row.querySelector('.stone-amount').value) || 0;

            totalPcs += pcs;
            totalWtGrams += (unit === 'ct' ? wt * 0.2 : wt);
            totalAmt += amt;
        });

        document.getElementById('stone_pieces_total').value = totalPcs;
        document.getElementById('stone_weight_total').value = totalWtGrams.toFixed(3);
        document.getElementById('stone_total_pcs_badge').innerText = totalPcs;
        document.getElementById('stone_total_wt_badge').innerText = totalWtGrams.toFixed(3);
        document.getElementById('stone_total_amt_badge').innerText = formatINR(totalAmt);

        if (!stoneChargesManuallyEdited) {
            stoneChargesInput.value = totalAmt.toFixed(2);
        }

        if (syncNetWeight) {
            const grossVal = parseFloat(grossInput.value) || 0;
            if (grossVal > 0) {
                netInput.value = Math.max(0, grossVal - totalWtGrams).toFixed(3);
                recalculateWastageFromPercent();
            }
        }

        manualTotalOverride = false;
        calculateFinancials();
    }

    if (addStoneBtn && stoneRowsBody) {
        addStoneBtn.addEventListener('click', function() {
            stoneRowsBody.insertAdjacentHTML('beforeend', createStoneRowHtml(stoneIndexCounter++));
        });

        stoneRowsBody.addEventListener('click', function(e) {
            const btn = e.target.closest('.remove-stone-row');
            if (!btn) return;
            const rows = stoneRowsBody.querySelectorAll('.stone-row');
            if (rows.length > 1) {
                btn.closest('.stone-row').remove();
            } else {
                // Clear inputs if only one row remains
                btn.closest('.stone-row').querySelectorAll('input').forEach(inp => inp.value = '');
                btn.closest('.stone-row').querySelector('.stone-unit').value = 'ct';
            }
            stoneChargesManuallyEdited = false;
            recalculateStoneTotals(true);
        });

        stoneRowsBody.addEventListener('input', function(e) {
            const row = e.target.closest('.stone-row');
            if (!row) return;
            if (e.target.classList.contains('stone-amount')) {
                stoneChargesManuallyEdited = false;
                recalculateStoneTotals(false);
                return;
            }
            if (
                e.target.classList.contains('stone-weight') ||
                e.target.classList.contains('stone-pieces') ||
                e.target.classList.contains('stone-rate')
            ) {
                updateStoneRowAmount(row);
            }
            stoneChargesManuallyEdited = false;
            recalculateStoneTotals(true);
        });

        stoneRowsBody.addEventListener('change', function(e) {
            if (e.target.classList.contains('stone-unit')) {
                recalculateStoneTotals(true);
            }
        });
    }

    // Event bindings
    if (metalSelect) {
        metalSelect.addEventListener('change', function() {
            syncDefaultPurityForMetal();
            fetchAndApplyMetalRate(true);
        });
    }

    if (puritySelect) {
        puritySelect.addEventListener('change', function() {
            fetchAndApplyMetalRate(true);
        });
    }

    if (fetchRateBtn) {
        fetchRateBtn.addEventListener('click', function() {
            fetchAndApplyMetalRate(true);
        });
    }

    if (grossInput) {
        grossInput.addEventListener('input', function() {
            const grossVal = parseFloat(this.value) || 0;
            const stoneWtG = parseFloat(document.getElementById('stone_weight_total').value) || 0;
            if (grossVal > 0) {
                netInput.value = Math.max(0, grossVal - stoneWtG).toFixed(3);
                recalculateWastageFromPercent();
                manualTotalOverride = false;
                calculateFinancials();
            }
        });
    }

    if (netInput) {
        netInput.addEventListener('input', function() {
            recalculateWastageFromPercent();
            manualTotalOverride = false;
            calculateFinancials();
        });
    }

    if (wastagePctInput) {
        wastagePctInput.addEventListener('input', function() {
            recalculateWastageFromPercent();
            manualTotalOverride = false;
            calculateFinancials();
        });
    }

    if (wastageWtInput) {
        wastageWtInput.addEventListener('input', function() {
            recalculateWastageFromWeight();
            manualTotalOverride = false;
            calculateFinancials();
        });
    }

    if (stoneChargesInput) {
        stoneChargesInput.addEventListener('input', function() {
            stoneChargesManuallyEdited = true;
            manualTotalOverride = false;
            calculateFinancials();
        });
    }

    [rateInput, makingInput, otherInput].forEach(el => {
        if (!el) return;
        el.addEventListener('input', function() {
            if (el === rateInput) {
                recalculateWastageFromPercent();
            }
            manualTotalOverride = false;
            calculateFinancials();
        });
    });

    if (advanceInput) {
        advanceInput.addEventListener('input', calculateFinancials);
    }

    if (totalInput) {
        totalInput.addEventListener('input', function() {
            manualTotalOverride = true;
            calculateFinancials();
        });
    }

    // Initial state on load
    recalculateStoneTotals(false);
    if ((parseFloat(wastageWtInput.value) || 0) > 0 && (parseFloat(wastagePctInput.value) || 0) === 0) {
        recalculateWastageFromWeight();
    } else {
        recalculateWastageFromPercent();
    }

    if ((parseFloat(rateInput.value) || 0) === 0) {
        fetchAndApplyMetalRate(false);
    } else {
        calculateFinancials();
    }
});
</script>
