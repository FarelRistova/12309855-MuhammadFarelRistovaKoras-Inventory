<?php

namespace App\Http\Controllers;

use App\Exports\LendingsExport;
use App\Models\ReturnedItem;
use App\Models\Lending;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class LendingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lendings = Lending::with(['item', 'returnedItem'])->latest()->get();

        return view('pages.lendings.index', compact('lendings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $items = Item::latest()->get();

        return view('pages.lendings.create', compact('items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'item_id' => 'required|array|min:1',
            'item_id.*' => 'required|exists:items,id',
            'total' => 'required|array|min:1',
            'total.*' => 'required|integer|min:1',
            'description' => 'nullable|string|max:255',
        ]);

        if (count($validatedData['item_id']) !== count($validatedData['total'])) {
            return back()
                ->withErrors(['total' => 'Jumlah item dan total tidak sesuai.'])
                ->withInput();
        }

        // Gabungkan total pinjam per item agar valid saat item sama dipilih lebih dari sekali.
        $requestedByItem = [];
        foreach ($validatedData['item_id'] as $index => $itemId) {
            $requestedByItem[$itemId] = ($requestedByItem[$itemId] ?? 0) + (int) $validatedData['total'][$index];
        }

        $items = Item::query()
            ->whereIn('id', array_keys($requestedByItem))
            ->withSum([
                'lendings as active_lending_total' => function ($query) {
                    $query->whereDoesntHave('returnedItem');
                },
            ], 'total')
            ->get()
            ->keyBy('id');

        $stockErrors = [];
        foreach ($requestedByItem as $itemId => $requestedTotal) {
            $item = $items->get($itemId);

            if (!$item) {
                continue;
            }

            $activeLending = (int) ($item->active_lending_total ?? 0);
            $available = max(0, (int) $item->total - (int) $item->repair - $activeLending);

            if ($requestedTotal > $available) {
                $stockErrors[] = "Stok item '{$item->name}' tidak cukup. Tersedia {$available}, diminta {$requestedTotal}.";
            }
        }

        if (!empty($stockErrors)) {
            return back()
                ->withErrors(['item_id' => implode(' ', $stockErrors)])
                ->withInput();
        }

        foreach ($validatedData['item_id'] as $index => $itemId) {
            Lending::create([
                'name' => $validatedData['name'],
                'item_id' => $itemId,
                'total' => $validatedData['total'][$index],
                'description' => $validatedData['description'] ?? null,
                'edited_by' => Auth::user()?->name,
            ]);
        }

        return redirect()->route('lendings.index')
            ->with('success', 'Data lending berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function detail(string $id)
    {
        $item = Item::with([
            'category',
            'lendings.returnedItem',
        ])->findOrFail($id);

        $lendings = Lending::with('returnedItem')
            ->where('item_id', $item->id)
            ->latest()
            ->get();

        return view('pages.lendings.detail', compact('item', 'lendings'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lending $lending)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lending $lending)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lending = Lending::findOrFail($id);

        $lending->delete();

        return redirect()->route('lendings.index')
            ->with('success', 'Data lending berhasil dihapus.');
    }

    public function returned(Request $request, string $id)
    {
        $lending = Lending::findOrFail($id);

        if ($lending->returnedItem()->exists()) {
            return redirect()->route('lendings.index')
                ->with('success', 'Data pengembalian sudah tersimpan.');
        }

        $validator = Validator::make($request->all(), [
            'description' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('open_return_modal', $lending->id);
        }

        $validatedData = $validator->validated();

        ReturnedItem::create([
            'lending_id' => $lending->id,
            'description' => $validatedData['description'] ?? null,
            'edited_by' => Auth::user()?->name,
            'return_date' => now(),
        ]);

        return redirect()->route('lendings.index')
            ->with('success', 'Status returned berhasil diupdate.');
    }

    public function export()
    {
        return Excel::download(new LendingsExport, 'lendings.xlsx');
    }
}
