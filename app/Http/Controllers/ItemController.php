<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;
use App\Exports\ItemsExport;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ItemController extends Controller
{

    public function index()
    {

        $items = Item::with('category')
            ->withSum([
                'lendings as lending_total' => function ($query) {
                    $query->whereDoesntHave('returnedItem');
                },
            ], 'total')
            ->latest()
            ->get();

        $items->each(function ($item) {
            $activeLending = (int) ($item->lending_total ?? 0);
            $item->available = max(0, (int) $item->total - (int) $item->repair - $activeLending);
        });

        return view('pages.items.index', compact('items'));
    }


    public function create()
    {

        $items = Item::with('category')->latest()->get();
        $categories = Category::latest()->get();
        $item = null;

        return view('pages.items.create', compact('items', 'item', 'categories'));
    }


    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'total' => 'required|integer|min:0',
            'repair' => 'nullable|integer|min:0',
            'lending' => 'nullable|integer|min:0',
        ]);

        Item::create($validatedData);

        return redirect()->route('items.index')->with('success', 'Item created successfully.');
    }


    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $item = Item::findOrFail($id);
        $items = Item::with('category')->latest()->get();
        $categories = Category::latest()->get();

        return view('pages.items.create', compact('items', 'item', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $item = Item::findOrFail($id);
        $validatedData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'total' => 'required|integer|min:0',
            'repair' => 'nullable|integer|min:0',
            'lending' => 'nullable|integer|min:0',
        ]);

        $item->update($validatedData);

        return redirect()->route('items.index')->with('success', 'Item updated successfully.');
    }

    public function destroy(string $id)
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403, 'You are not authorized to access this page.');
        }

        $item = Item::findOrFail($id);
        $item->delete();

        return redirect()->route('items.index')->with('success', 'Item deleted successfully.');
    }

    public function export()
    {
        return Excel::download(new ItemsExport, 'items.xlsx');
    }
}
