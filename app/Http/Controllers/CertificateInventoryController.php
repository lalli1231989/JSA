<?php

namespace App\Http\Controllers;

use App\Models\CertificateBatch;
use App\Models\InsuranceType;
use App\Services\CertificateInventoryService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use RuntimeException;

class CertificateInventoryController extends Controller
{
    public function __construct(private readonly CertificateInventoryService $inventoryService)
    {
    }

    public function index()
    {
        $types = InsuranceType::orderBy('name')->get();

        $batches = CertificateBatch::query()
            ->with('insuranceType')
            ->withCount([
                'numbers as available_count' => fn ($query) => $query->where('status', 'available'),
                'numbers as consumed_count' => fn ($query) => $query->where('status', 'consumed'),
            ])
            ->orderByDesc('year')
            ->latest()
            ->paginate(20);

        return view('certificate_inventory.index', compact('types', 'batches'));
    }

    public function storeBatch(Request $request)
    {
        $validated = $request->validate([
            'insurance_type_id' => 'required|exists:insurance_types,id',
            'year' => 'required|integer|min:2000|max:2100',
            'color_name' => 'nullable|string|max:60',
            'color_hex' => ['nullable', 'regex:/^#?[0-9A-Fa-f]{6}$/'],
            'start_number' => ['required', 'regex:/^[0-9]+$/', 'max:50'],
            'end_number' => ['required', 'regex:/^[0-9]+$/', 'max:50'],
            'low_stock_threshold' => 'nullable|integer|min:0|max:100000',
            'notes' => 'nullable|string',
        ]);

        if (!empty($validated['color_hex']) && $validated['color_hex'][0] !== '#') {
            $validated['color_hex'] = '#' . $validated['color_hex'];
        }

        $validated['created_by'] = auth()->id();

        try {
            $this->inventoryService->createBatch($validated);
        } catch (QueryException $exception) {
            return back()->withInput()->withErrors([
                'start_number' => __('هناك تضارب في الأرقام: بعض الشهادات موجودة مسبقًا في نفس السنة.'),
            ]);
        } catch (RuntimeException $exception) {
            return back()->withInput()->withErrors([
                'start_number' => $exception->getMessage(),
            ]);
        }

        return redirect()->route('certificate-inventory.index')->with('success', __('تمت إضافة مخزون الشهادات بنجاح.'));
    }
}
