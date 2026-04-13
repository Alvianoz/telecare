<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminMedicineController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Index — list all medicines
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $type = $request->input('type');

        $medicines = Medicine::query()
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($type, fn($q) => $q->where('type', $type))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => Medicine::count(),
            'in_stock' => Medicine::where('stock', '>', 10)->count(),
            'low_stock' => Medicine::where('stock', '>', 0)->where('stock', '<=', 10)->count(),
            'out_stock' => Medicine::where('stock', 0)->count(),
        ];

        return view('pages.admin-medicines', compact('medicines', 'stats'));
    }

    /*
    |--------------------------------------------------------------------------
    | Store — create a new medicine
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Prescription,OTC,Vitamin,Supplement',
            'description' => 'nullable|string',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'rating' => 'nullable|numeric|min:0|max:5',
            'sales_count' => 'nullable|integer|min:0',
            'requires_rx' => 'nullable|boolean',
            'tag' => 'nullable|string|max:50',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('medicines', 'public');
        }

        $data['requires_rx'] = $request->boolean('requires_rx');
        $data['rating'] = $data['rating'] ?? 0.00;
        $data['sales_count'] = $data['sales_count'] ?? 0;

        Medicine::create($data);

        return redirect()->route('admin.medicines.index')
            ->with('success', 'Medicine "' . $data['name'] . '" added successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Show — return single medicine as JSON (for edit modal)
    |--------------------------------------------------------------------------
    */
    public function show($id)
    {
        $medicine = Medicine::findOrFail($id);
        return response()->json($medicine);
    }

    /*
    |--------------------------------------------------------------------------
    | Update — edit a medicine
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $medicine = Medicine::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Prescription,OTC,Vitamin,Supplement',
            'description' => 'nullable|string',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'rating' => 'nullable|numeric|min:0|max:5',
            'sales_count' => 'nullable|integer|min:0',
            'requires_rx' => 'nullable|boolean',
            'tag' => 'nullable|string|max:50',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($medicine->image) {
                Storage::disk('public')->delete($medicine->image);
            }
            $data['image'] = $request->file('image')->store('medicines', 'public');
        }

        $data['requires_rx'] = $request->boolean('requires_rx');

        $medicine->update($data);

        return redirect()->route('admin.medicines.index')
            ->with('success', 'Medicine "' . $medicine->name . '" updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Destroy — soft delete a medicine
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $medicine = Medicine::findOrFail($id);
        $name = $medicine->name;
        $medicine->delete();

        return redirect()->route('admin.medicines.index')
            ->with('success', 'Medicine "' . $name . '" deleted successfully.');
    }
}
