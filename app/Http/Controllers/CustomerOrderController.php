<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomerOrder;
use App\Models\Customer;
use App\Models\Karigar;
use App\Models\KarigarAssignment;
use App\Models\KarigarReceipt;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\PurityModel;
use App\Models\MetalRate;
use App\Models\Stone;
use App\Models\Firm;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class CustomerOrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index(Request $request)
    {
        $query = CustomerOrder::with(['customer', 'karigar', 'category', 'latestAssignment']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('karigar_id')) {
            $query->where('karigar_id', $request->karigar_id);
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('order_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('order_date', '<=', $request->to_date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_no', 'like', "%{$search}%")
                  ->orWhere('item_name', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  })
                  ->orWhereHas('karigar', function($kq) use ($search) {
                      $kq->where('name', 'like', "%{$search}%")
                         ->orWhere('code', 'like', "%{$search}%");
                  });
            });
        }

        $totalOrders     = CustomerOrder::count();
        $pendingOrders   = CustomerOrder::where('status', 'pending')->count();
        $assignedOrders  = CustomerOrder::whereIn('status', ['assigned', 'in_progress'])->count();
        $receivedOrders  = CustomerOrder::where('status', 'received')->count();
        $deliveredOrders = CustomerOrder::where('status', 'delivered')->count();

        $orders = $query->latest('id')->paginate(15)->withQueryString();
        $karigars = Karigar::where('status', 'active')->orderBy('name')->get();

        return view('orders.index', compact(
            'orders',
            'karigars',
            'totalOrders',
            'pendingOrders',
            'assignedOrders',
            'receivedOrders',
            'deliveredOrders'
        ));
    }

    /**
     * Show the form for creating a new order.
     */
    public function create()
    {
        // Suggest next order number
        $year = date('Y');
        $lastOrder = CustomerOrder::withTrashed()
            ->where('order_no', 'like', "ORD-{$year}-%")
            ->orderBy('id', 'desc')
            ->first();

        if ($lastOrder && preg_match("/ORD-{$year}-(\d+)/", $lastOrder->order_no, $matches)) {
            $nextSeq = intval($matches[1]) + 1;
        } else {
            $nextSeq = 1;
        }
        $suggestedOrderNo = 'ORD-' . $year . '-' . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);

        $customers = Customer::orderBy('name')->get();
        $categories = Category::with('subcategories')->get();
        $purities = PurityModel::all();
        $metalRates = $this->getAvailableMetalRates();
        $stones = Stone::orderBy('name')->get();
        $karigars = Karigar::where('status', 'active')->orderBy('name')->get();

        return view('orders.create', compact(
            'suggestedOrderNo',
            'customers',
            'categories',
            'purities',
            'metalRates',
            'stones',
            'karigars'
        ));
    }

    /**
     * Fetch matching metal rate automatically for a selected metal type & purity.
     */
    public function getMetalRate(Request $request)
    {
        $resolved = $this->resolveMetalRate(
            $request->query('metal_type'),
            $request->query('purity')
        );

        return response()->json($resolved);
    }

    /**
     * Store a newly created order in storage.
     */
    public function store(Request $request)
    {
        $this->validateOrderRequest($request, true);

        $attributes = $this->buildOrderAttributes($request);
        $attributes['admin_id'] = Auth::guard('admin')->id();
        $attributes['order_no'] = $request->order_no;
        $attributes['status']   = 'pending';

        $order = CustomerOrder::create($attributes);

        // If user wants to immediately assign to karigar
        if ($request->filled('assign_immediately') && $request->assign_immediately == '1') {
            return redirect()->route('orders.assign.create', $order->id)
                ->with('success', 'Order created successfully! Now assign material to Karigar.');
        }

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Order ' . $order->order_no . ' created successfully!');
    }

    /**
     * Display order details.
     */
    public function show($id)
    {
        $order = CustomerOrder::with([
            'customer',
            'karigar',
            'category',
            'subcategory',
            'assignments.karigar',
            'assignments.receipt',
            'receipts.karigar'
        ])->findOrFail($id);

        $activeAssignment = $order->assignments()
            ->whereIn('status', ['assigned', 'in_progress'])
            ->first();

        $activeReceipt = $order->receipts()->latest()->first();

        return view('orders.show', compact('order', 'activeAssignment', 'activeReceipt'));
    }

    /**
     * Show the form for editing an order.
     */
    public function edit($id)
    {
        $order = CustomerOrder::findOrFail($id);

        $customers = Customer::orderBy('name')->get();
        $categories = Category::with('subcategories')->get();
        $purities = PurityModel::all();
        $metalRates = $this->getAvailableMetalRates();
        $stones = Stone::orderBy('name')->get();

        return view('orders.edit', compact('order', 'customers', 'categories', 'purities', 'metalRates', 'stones'));
    }

    /**
     * Update the specified order.
     */
    public function update(Request $request, $id)
    {
        $order = CustomerOrder::findOrFail($id);

        $this->validateOrderRequest($request, false);

        $attributes = $this->buildOrderAttributes($request, $order->image);
        $order->update($attributes);

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Order ' . $order->order_no . ' updated successfully!');
    }

    /**
     * Validate order create/update payloads.
     */
    private function validateOrderRequest(Request $request, bool $requireOrderNo): void
    {
        $rules = [
            'order_date'               => 'required|date',
            'due_date'                 => 'nullable|date',
            'customer_id'              => 'required|exists:customers,id',
            'item_name'                => 'required|string|max:255',
            'category_id'              => 'nullable|exists:categories,category_id',
            'subcategory_id'           => 'nullable|exists:subcategories,subcategory_id',
            'metal_type'               => 'required|string|max:50',
            'purity'                   => 'nullable|string|max:50',
            'expected_gross_weight'    => 'nullable|numeric|min:0',
            'expected_net_weight'      => 'nullable|numeric|min:0',
            'wastage_percent'          => 'nullable|numeric|min:0|max:100',
            'wastage_weight'           => 'nullable|numeric|min:0',
            'wastage_amount'           => 'nullable|numeric|min:0',
            'stone_weight'             => 'nullable|numeric|min:0',
            'stone_pieces'             => 'nullable|integer|min:0',
            'stones'                   => 'nullable|array',
            'stones.*.name'            => 'nullable|string|max:150',
            'stones.*.pieces'          => 'nullable|integer|min:0',
            'stones.*.weight'          => 'nullable|numeric|min:0',
            'stones.*.unit'            => 'nullable|in:ct,g',
            'stones.*.rate'            => 'nullable|numeric|min:0',
            'stones.*.amount'          => 'nullable|numeric|min:0',
            'stones.*.remarks'         => 'nullable|string|max:255',
            'size'                     => 'nullable|string|max:100',
            'priority'                 => 'required|in:low,normal,high,urgent',
            'design_code'              => 'nullable|string|max:100',
            'image'                    => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'specifications'           => 'nullable|string',
            'estimated_rate'           => 'nullable|numeric|min:0',
            'estimated_making_charges' => 'nullable|numeric|min:0',
            'estimated_stone_charges'  => 'nullable|numeric|min:0',
            'estimated_other_charges'  => 'nullable|numeric|min:0',
            'estimated_total_amount'   => 'nullable|numeric|min:0',
            'advance_amount'           => 'nullable|numeric|min:0',
            'advance_metal_weight'     => 'nullable|numeric|min:0',
            'advance_payment_mode'     => 'nullable|string|max:50',
            'notes'                    => 'nullable|string',
        ];

        if ($requireOrderNo) {
            $rules['order_no'] = 'required|string|max:50';
        }

        $request->validate($rules);
    }

    /**
     * Build normalized attributes for creating/updating a CustomerOrder.
     */
    private function buildOrderAttributes(Request $request, ?string $existingImage = null): array
    {
        $imagePath = $existingImage;
        if ($request->hasFile('image')) {
            $dir = public_path('uploads/orders');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true, true);
            }
            $filename = time() . '_' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($dir, $filename);
            $imagePath = 'uploads/orders/' . $filename;
        }

        $stoneData = $this->processStoneDetails($request);

        $netWeight = (float) ($request->expected_net_weight ?? 0);
        $wastagePercent = (float) ($request->wastage_percent ?? 0);
        $wastageWeight = $request->filled('wastage_weight')
            ? (float) $request->wastage_weight
            : round($netWeight * ($wastagePercent / 100), 3);

        $estimatedRate = (float) ($request->estimated_rate ?? 0);
        $wastageAmount = $request->filled('wastage_amount')
            ? (float) $request->wastage_amount
            : round($wastageWeight * $estimatedRate, 2);

        return [
            'order_date'               => $request->order_date,
            'due_date'                 => $request->due_date,
            'customer_id'              => $request->customer_id,
            'item_name'                => $request->item_name,
            'category_id'              => $request->category_id,
            'subcategory_id'           => $request->subcategory_id,
            'metal_type'               => $request->metal_type,
            'purity'                   => $request->purity,
            'expected_gross_weight'    => $request->expected_gross_weight ?? 0,
            'expected_net_weight'      => $netWeight,
            'wastage_percent'          => $wastagePercent,
            'wastage_weight'           => $wastageWeight,
            'wastage_amount'           => $wastageAmount,
            'stone_weight'             => $stoneData['total_weight_grams'],
            'stone_pieces'             => $stoneData['total_pieces'],
            'size'                     => $request->size,
            'priority'                 => $request->priority ?? 'normal',
            'design_code'              => $request->design_code,
            'image'                    => $imagePath,
            'specifications'           => $request->specifications,
            'stone_details'            => $stoneData['rows'],
            'estimated_rate'           => $estimatedRate,
            'estimated_making_charges' => $request->estimated_making_charges ?? 0,
            'estimated_stone_charges'  => $stoneData['total_charges'],
            'estimated_other_charges'  => $request->estimated_other_charges ?? 0,
            'estimated_total_amount'   => $request->estimated_total_amount ?? 0,
            'advance_amount'           => $request->advance_amount ?? 0,
            'advance_metal_weight'     => $request->advance_metal_weight ?? 0,
            'advance_payment_mode'     => $request->advance_payment_mode,
            'notes'                    => $request->notes,
        ];
    }

    /**
     * Normalize submitted stone detail rows and compute weight/piece/charge totals.
     */
    private function processStoneDetails(Request $request): array
    {
        $rows = [];
        $totalWeightGrams = 0.0;
        $totalPieces = 0;
        $totalAmount = 0.0;

        foreach ((array) $request->input('stones', []) as $row) {
            $name = trim((string) ($row['name'] ?? ''));
            $pieces = (int) ($row['pieces'] ?? 0);
            $weight = (float) ($row['weight'] ?? 0);
            $unit = ($row['unit'] ?? 'ct') === 'g' ? 'g' : 'ct';
            $rate = (float) ($row['rate'] ?? 0);
            $remarks = trim((string) ($row['remarks'] ?? ''));

            $submittedAmount = isset($row['amount']) && $row['amount'] !== '' ? (float) $row['amount'] : null;
            $computedAmount = $weight > 0 ? ($weight * $rate) : ($pieces * $rate);
            $amount = $submittedAmount !== null ? $submittedAmount : round($computedAmount, 2);

            if ($name === '' && $pieces === 0 && $weight <= 0 && $amount <= 0 && $remarks === '') {
                continue;
            }

            $weightGrams = $unit === 'ct' ? round($weight * 0.2, 3) : round($weight, 3);

            $rows[] = [
                'name'         => $name ?: 'Stone',
                'pieces'       => $pieces,
                'weight'       => round($weight, 3),
                'unit'         => $unit,
                'weight_grams' => $weightGrams,
                'rate'         => round($rate, 2),
                'amount'       => round($amount, 2),
                'remarks'      => $remarks,
            ];

            $totalWeightGrams += $weightGrams;
            $totalPieces += $pieces;
            $totalAmount += $amount;
        }

        if (empty($rows)) {
            $totalWeightGrams = (float) ($request->stone_weight ?? 0);
            $totalPieces = (int) ($request->stone_pieces ?? 0);
            $totalAmount = (float) ($request->estimated_stone_charges ?? 0);
        } elseif ($request->filled('estimated_stone_charges') && (float) $request->estimated_stone_charges > 0 && $totalAmount == 0.0) {
            $totalAmount = (float) $request->estimated_stone_charges;
        }

        return [
            'rows'               => $rows,
            'total_weight_grams' => round($totalWeightGrams, 3),
            'total_pieces'       => $totalPieces,
            'total_charges'      => round($totalAmount, 2),
        ];
    }

    /**
     * Get metal rates scoped to current admin (with firm-wide fallback).
     */
    private function getAvailableMetalRates()
    {
        $adminId = Auth::guard('admin')->id();
        $rates = MetalRate::when($adminId, fn ($q) => $q->where('admin_id', $adminId))
            ->latest('id')
            ->get();

        if ($rates->isEmpty()) {
            $rates = MetalRate::latest('id')->get();
        }

        return $rates;
    }

    /**
     * Resolve the best matching MetalRate for a metal type and purity string.
     */
    private function resolveMetalRate(?string $metalType, ?string $purity): array
    {
        $rates = $this->getAvailableMetalRates();
        if ($rates->isEmpty() || !$metalType) {
            return ['found' => false, 'rate' => null, 'matched_label' => null, 'derived' => false];
        }

        $metalLower = strtolower(trim($metalType));
        $isGoldVariant = in_array($metalLower, ['gold', 'yellow gold', 'gold - yellow gold', 'gold – yellow gold', 'rose gold', 'white gold'], true)
            || str_contains($metalLower, 'gold');

        $candidateMetals = [$metalLower];
        if ($isGoldVariant && !in_array('gold', $candidateMetals, true)) {
            $candidateMetals[] = 'gold';
        }

        $tokens = $this->parsePurityTokens($purity);

        foreach ($candidateMetals as $candidateMetal) {
            $metalRows = $rates->filter(fn ($r) => strtolower(trim((string) $r->metal_type)) === $candidateMetal);
            if ($metalRows->isEmpty()) {
                continue;
            }

            // 1. Direct match on karat/fineness/percent value
            foreach ($metalRows as $row) {
                if ($this->rateMatchesPurity($row, $tokens)) {
                    $suffix = $row->purity_type === 'karat' ? 'K' : '%';
                    return [
                        'found'         => true,
                        'rate'          => round((float) $row->price_per_gram, 2),
                        'matched_label' => "{$row->metal_type} {$row->karat}{$suffix}",
                        'derived'       => false,
                    ];
                }
            }

            // 2. For Gold variants, derive proportionally from 24K rate if available
            if ($candidateMetal === 'gold' && $tokens['percent'] !== null) {
                $rate24k = $metalRows->first(function ($r) {
                    $k = strtolower(trim((string) $r->karat));
                    return ($r->purity_type === 'karat' && ((float) $k === 24.0 || $k === '24k'))
                        || ($r->purity_type === 'percent' && (float) $k >= 99.9);
                });

                if ($rate24k) {
                    $derivedRate = round(((float) $rate24k->price_per_gram * $tokens['percent']) / 100, 2);
                    return [
                        'found'         => true,
                        'rate'          => $derivedRate,
                        'matched_label' => "Derived from Gold 24K ({$tokens['percent']}%)",
                        'derived'       => true,
                    ];
                }
            }

            // 3. For Platinum / Silver, if only one rate exists or a 100%/24K base rate exists
            if (!$isGoldVariant) {
                $baseRate = $metalRows->first(function ($r) {
                    $k = (float) preg_replace('/[^0-9.]/', '', (string) $r->karat);
                    return ($r->purity_type === 'percent' && $k >= 99.9) || ($r->purity_type === 'karat' && $k == 24.0);
                });

                if ($baseRate && $tokens['percent'] !== null) {
                    $derivedRate = round(((float) $baseRate->price_per_gram * $tokens['percent']) / 100, 2);
                    return [
                        'found'         => true,
                        'rate'          => $derivedRate,
                        'matched_label' => "Derived from {$baseRate->metal_type} ({$tokens['percent']}%)",
                        'derived'       => true,
                    ];
                }

                if ($metalRows->count() === 1) {
                    $only = $metalRows->first();
                    return [
                        'found'         => true,
                        'rate'          => round((float) $only->price_per_gram, 2),
                        'matched_label' => "{$only->metal_type} ({$only->karat})",
                        'derived'       => false,
                    ];
                }
            }
        }

        return ['found' => false, 'rate' => null, 'matched_label' => null, 'derived' => false];
    }

    /**
     * Parse karat/percent/fineness tokens from a purity string (e.g. "22K (916)", "PT950", "18 karat").
     */
    private function parsePurityTokens(?string $purity): array
    {
        $raw = strtolower(trim((string) $purity));
        $karat = null;
        $percent = null;
        $fineness = null;

        $knownMap = [
            '24k (999)' => ['karat' => 24.0, 'percent' => 100.0, 'fineness' => 999.0],
            '22k (916)' => ['karat' => 22.0, 'percent' => 91.6,  'fineness' => 916.0],
            '18k (750)' => ['karat' => 18.0, 'percent' => 75.0,  'fineness' => 750.0],
            '14k (585)' => ['karat' => 14.0, 'percent' => 58.5,  'fineness' => 585.0],
            'pt950'     => ['karat' => null, 'percent' => 95.0,  'fineness' => 950.0],
            'silver 925'=> ['karat' => null, 'percent' => 92.5,  'fineness' => 925.0],
        ];

        if (isset($knownMap[$raw])) {
            return ['raw' => $raw] + $knownMap[$raw];
        }

        if (preg_match('/(\d+(?:\.\d+)?)\s*(?:k|kt|karat)/i', $raw, $m)) {
            $karat = (float) $m[1];
            $percent = match ((int) round($karat)) {
                24 => 100.0,
                22 => 91.6,
                20 => 83.3,
                18 => 75.0,
                14 => 58.5,
                9  => 37.5,
                default => round(($karat / 24) * 100, 2),
            };
        } elseif (preg_match('/(\d+(?:\.\d+)?)\s*(?:%|percent)/i', $raw, $m)) {
            $percent = (float) $m[1];
        } elseif (preg_match('/pt\s*(\d+)/i', $raw, $m)) {
            $fineness = (float) $m[1];
            $percent = $fineness > 100 ? $fineness / 10 : $fineness;
        } elseif (preg_match('/(\d+(?:\.\d+)?)/', $raw, $m)) {
            $num = (float) $m[1];
            if ($num > 100) {
                $fineness = $num;
                $percent = $num / 10;
            } elseif ($num > 24) {
                $percent = $num;
            } else {
                $karat = $num;
                $percent = round(($num / 24) * 100, 2);
            }
        }

        return [
            'raw'      => $raw,
            'karat'    => $karat,
            'percent'  => $percent,
            'fineness' => $fineness,
        ];
    }

    /**
     * Check whether a MetalRate record matches parsed purity tokens.
     */
    private function rateMatchesPurity(MetalRate $row, array $tokens): bool
    {
        $rowKaratStr = strtolower(trim((string) $row->karat));
        if ($rowKaratStr === '') {
            return false;
        }

        if ($tokens['raw'] !== '' && $rowKaratStr === $tokens['raw']) {
            return true;
        }

        $rowNum = (float) preg_replace('/[^0-9.]/', '', $rowKaratStr);

        if ($row->purity_type === 'karat' && $tokens['karat'] !== null && abs($rowNum - $tokens['karat']) < 0.01) {
            return true;
        }

        if ($row->purity_type === 'percent') {
            if ($tokens['percent'] !== null && abs($rowNum - $tokens['percent']) < 0.05) {
                return true;
            }
            if ($tokens['fineness'] !== null && abs($rowNum - $tokens['fineness']) < 0.05) {
                return true;
            }
        }

        if ($tokens['fineness'] !== null && abs($rowNum - $tokens['fineness']) < 0.05) {
            return true;
        }

        return false;
    }

    /**
     * Remove the specified order.
     */
    public function destroy($id)
    {
        $order = CustomerOrder::findOrFail($id);

        if (in_array($order->status, ['assigned', 'in_progress'])) {
            return redirect()->route('orders.index')
                ->with('error', 'Cannot delete an order that is actively assigned to a Karigar! Please cancel assignment or receive first.');
        }

        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Order deleted successfully.');
    }

    /**
     * Show the Assign to Karigar form.
     */
    public function assignForm($id)
    {
        $order = CustomerOrder::with(['customer', 'category', 'subcategory'])->findOrFail($id);

        if ($order->status === 'delivered') {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Cannot assign an already delivered order.');
        }

        // Suggest next assignment number
        $year = date('Y');
        $lastAsg = KarigarAssignment::where('assignment_no', 'like', "ASG-{$year}-%")
            ->orderBy('id', 'desc')->first();

        if ($lastAsg && preg_match("/ASG-{$year}-(\d+)/", $lastAsg->assignment_no, $matches)) {
            $nextSeq = intval($matches[1]) + 1;
        } else {
            $nextSeq = 1;
        }
        $suggestedAsgNo = 'ASG-' . $year . '-' . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);

        $karigars = Karigar::where('status', 'active')->orderBy('name')->get();
        $purities = PurityModel::all();

        return view('orders.assign', compact('order', 'suggestedAsgNo', 'karigars', 'purities'));
    }

    /**
     * Store Karigar Assignment.
     */
    public function assignStore(Request $request, $id)
    {
        $order = CustomerOrder::findOrFail($id);

        $request->validate([
            'karigar_id'                => 'required|exists:karigars,id',
            'assignment_no'             => 'required|string|max:50',
            'assigned_date'             => 'required|date',
            'expected_delivery_date'    => 'nullable|date',
            'metal_issued_type'         => 'required|string|max:100',
            'metal_issued_weight'       => 'required|numeric|min:0.001',
            'metal_issued_purity'       => 'nullable|string|max:50',
            'stones_issued_weight'      => 'nullable|numeric|min:0',
            'stones_issued_pieces'      => 'nullable|integer|min:0',
            'stones_issued_description' => 'nullable|string|max:255',
            'making_charge_type'        => 'required|in:per_gram,flat',
            'making_charge_rate'        => 'nullable|numeric|min:0',
            'allowed_wastage_percent'   => 'nullable|numeric|min:0|max:100',
            'instructions'              => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $issuedWeight = (float)$request->metal_issued_weight;
            $allowedPercent = (float)($request->allowed_wastage_percent ?? 0);
            $allowedWeight = $issuedWeight * ($allowedPercent / 100);

            $assignment = KarigarAssignment::create([
                'admin_id'                  => Auth::guard('admin')->id(),
                'customer_order_id'         => $order->id,
                'karigar_id'                => $request->karigar_id,
                'assignment_no'             => $request->assignment_no,
                'assigned_date'             => $request->assigned_date,
                'expected_delivery_date'    => $request->expected_delivery_date,
                'metal_issued_type'         => $request->metal_issued_type,
                'metal_issued_weight'       => $issuedWeight,
                'metal_issued_purity'       => $request->metal_issued_purity,
                'stones_issued_weight'      => $request->stones_issued_weight ?? 0,
                'stones_issued_pieces'      => $request->stones_issued_pieces ?? 0,
                'stones_issued_description' => $request->stones_issued_description,
                'making_charge_type'        => $request->making_charge_type,
                'making_charge_rate'        => $request->making_charge_rate ?? 0,
                'allowed_wastage_percent'   => $allowedPercent,
                'allowed_wastage_weight'    => $allowedWeight,
                'status'                    => 'assigned',
                'instructions'              => $request->instructions,
            ]);

            // Update Karigar metal balance (adding metal issued into karigar's custody)
            $karigar = Karigar::findOrFail($request->karigar_id);
            $karigar->increment('current_metal_balance', $issuedWeight);

            // Update Order status and assigned karigar
            $order->update([
                'karigar_id' => $karigar->id,
                'status'     => 'assigned',
            ]);

            DB::commit();

            return redirect()->route('orders.show', $order->id)
                ->with('success', "Order assigned to {$karigar->name} successfully! Issued: {$issuedWeight}g.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error assigning order: ' . $e->getMessage());
        }
    }

    /**
     * Show the Receive from Karigar form.
     */
    public function receiveForm($id)
    {
        $order = CustomerOrder::with(['customer', 'karigar'])->findOrFail($id);

        $assignment = $order->assignments()
            ->whereIn('status', ['assigned', 'in_progress'])
            ->latest()
            ->first();

        if (!$assignment) {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'No active assignment found for this order to receive!');
        }

        // Suggest next receipt number
        $year = date('Y');
        $lastRec = KarigarReceipt::where('receipt_no', 'like', "REC-{$year}-%")
            ->orderBy('id', 'desc')->first();

        if ($lastRec && preg_match("/REC-{$year}-(\d+)/", $lastRec->receipt_no, $matches)) {
            $nextSeq = intval($matches[1]) + 1;
        } else {
            $nextSeq = 1;
        }
        $suggestedRecNo = 'REC-' . $year . '-' . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);

        return view('orders.receive', compact('order', 'assignment', 'suggestedRecNo'));
    }

    /**
     * Store Karigar Receipt.
     */
    public function receiveStore(Request $request, $id)
    {
        $order = CustomerOrder::findOrFail($id);

        $request->validate([
            'karigar_assignment_id' => 'required|exists:karigar_assignments,id',
            'receipt_no'            => 'required|string|max:50',
            'received_date'         => 'required|date',
            'finished_gross_weight' => 'required|numeric|min:0.001',
            'finished_net_weight'   => 'required|numeric|min:0.001',
            'stones_weight'         => 'nullable|numeric|min:0',
            'stones_pieces'         => 'nullable|integer|min:0',
            'scrap_metal_returned'  => 'nullable|numeric|min:0',
            'scrap_purity'          => 'nullable|string|max:50',
            'making_charge_type'    => 'required|in:per_gram,flat',
            'making_charge_rate'    => 'nullable|numeric|min:0',
            'other_charges'         => 'nullable|numeric|min:0',
            'payment_status'        => 'required|in:unpaid,paid,adjusted',
            'payment_date'          => 'nullable|date',
            'payment_mode'          => 'nullable|string|max:50',
            'huid'                  => 'nullable|string|max:100',
            'qc_status'             => 'required|in:passed,failed,rework',
            'remarks'               => 'nullable|string',
        ]);

        $assignment = KarigarAssignment::findOrFail($request->karigar_assignment_id);
        $karigar = Karigar::findOrFail($assignment->karigar_id);

        DB::beginTransaction();
        try {
            $finishedNet   = (float)$request->finished_net_weight;
            $finishedGross = (float)$request->finished_gross_weight;
            $scrapReturned = (float)($request->scrap_metal_returned ?? 0);
            $issuedWeight  = (float)$assignment->metal_issued_weight;

            // Actual Wastage = Issued - (Finished Net + Scrap Returned)
            $actualWastage = $issuedWeight - ($finishedNet + $scrapReturned);
            $allowedWastage = (float)$assignment->allowed_wastage_weight;
            $wastageDiff   = $actualWastage - $allowedWastage; // positive = excess loss

            // Calculate Making charges
            $makingRate = (float)($request->making_charge_rate ?? $assignment->making_charge_rate);
            if ($request->making_charge_type === 'per_gram') {
                $finalMaking = $finishedNet * $makingRate;
            } else {
                $finalMaking = $makingRate;
            }
            $otherCharges = (float)($request->other_charges ?? 0);
            $totalMakingCharges = $finalMaking + $otherCharges;

            $receipt = KarigarReceipt::create([
                'admin_id'               => Auth::guard('admin')->id(),
                'customer_order_id'      => $order->id,
                'karigar_assignment_id'  => $assignment->id,
                'karigar_id'             => $karigar->id,
                'receipt_no'             => $request->receipt_no,
                'received_date'          => $request->received_date,
                'finished_gross_weight'  => $finishedGross,
                'finished_net_weight'    => $finishedNet,
                'stones_weight'          => $request->stones_weight ?? 0,
                'stones_pieces'          => $request->stones_pieces ?? 0,
                'scrap_metal_returned'   => $scrapReturned,
                'scrap_purity'           => $request->scrap_purity,
                'actual_wastage'         => $actualWastage,
                'wastage_difference'     => $wastageDiff,
                'final_making_charges'   => $finalMaking,
                'other_charges'          => $otherCharges,
                'total_making_charges'   => $totalMakingCharges,
                'payment_status'         => $request->payment_status,
                'payment_date'           => $request->payment_date,
                'payment_mode'           => $request->payment_mode,
                'huid'                   => $request->huid,
                'qc_status'              => $request->qc_status,
                'remarks'                => $request->remarks,
            ]);

            // Mark assignment as received
            $assignment->update(['status' => 'received']);

            // Deduct total returned / accounted metal from Karigar's balance
            // Accounted metal = finished net + scrap returned + actual wastage (which sums to issuedWeight)
            $karigar->decrement('current_metal_balance', $issuedWeight);

            // Update order status to received
            $order->update([
                'status' => 'received',
            ]);

            DB::commit();

            return redirect()->route('orders.show', $order->id)
                ->with('success', "Finished jewellery received from {$karigar->name} successfully! Net Weight: {$finishedNet}g.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error recording receipt: ' . $e->getMessage());
        }
    }

    /**
     * Update order status (e.g. deliver or cancel).
     */
    public function updateStatus(Request $request, $id)
    {
        $order = CustomerOrder::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,assigned,in_progress,received,delivered,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->route('orders.show', $order->id)
            ->with('success', "Order status updated to '" . ucfirst(str_replace('_', ' ', $request->status)) . "' successfully.");
    }

    /**
     * Printable Order Sheet / Customer Job Card.
     */
    public function printOrder($id)
    {
        $order = CustomerOrder::with(['customer', 'karigar', 'category', 'subcategory'])->findOrFail($id);
        $firm = Firm::find(session('selected_firm_id')) ?: Firm::first();

        return view('orders.print-order', compact('order', 'firm'));
    }

    /**
     * Printable Karigar Issue Challan / Job Card.
     */
    public function printAssignment($id)
    {
        $assignment = KarigarAssignment::with(['order.customer', 'karigar'])->findOrFail($id);
        $firm = Firm::find(session('selected_firm_id')) ?: Firm::first();

        return view('orders.print-assignment', compact('assignment', 'firm'));
    }

    /**
     * Printable Karigar Receipt Voucher.
     */
    public function printReceipt($id)
    {
        $receipt = KarigarReceipt::with(['order.customer', 'assignment', 'karigar'])->findOrFail($id);
        $firm = Firm::find(session('selected_firm_id')) ?: Firm::first();

        return view('orders.print-receipt', compact('receipt', 'firm'));
    }
}
