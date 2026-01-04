<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Seller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // List all products (optionally filtered by seller via query ?seller_id=)
    public function index(Request $request)
    {
        $query = Product::with('seller');

        // 🔍 Search by name, description, or HSN/SAC
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('hsn_sac', 'like', '%' . $request->search . '%')
                ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // 🧾 Filter by Seller
        if ($request->filled('seller_id')) {
            $query->where('seller_id', $request->seller_id);
        }

        // 💰 Filter by rate range
        if ($request->filled('min_rate')) {
            $query->where('rate', '>=', $request->min_rate);
        }
        if ($request->filled('max_rate')) {
            $query->where('rate', '<=', $request->max_rate);
        }

        // ⚖️ Filter by unit
        if ($request->filled('unit')) {
            $query->where('unit', $request->unit);
        }

        // 📊 Sorting (default ascending by ID)
        $sortField = $request->get('sort', 'id');
        $sortOrder = $request->get('order', 'asc');
        $query->orderBy($sortField, $sortOrder);

        // 📦 Paginate results
        $products = $query->paginate(15)->appends($request->query());

        // 👤 Get all sellers for dropdown
        $sellers = Seller::orderBy('name', 'asc')->get();

        return view('products.index', compact('products', 'sellers'));
    }

    // List products for a specific seller (used by route('products.bySeller', $seller->id))
   public function bySeller(Seller $seller)
    {
        $products = Product::where('seller_id', $seller->id)->paginate(15);
        return view('products.by_seller', compact('products', 'seller'));
    }

    public function create(Request $request)
    {
        $sellers = Seller::all();
        $selectedSeller = null;
        if ($request->has('seller_id')) {
            $selectedSeller = Seller::find($request->seller_id);
        }

        return view('products.create', compact('sellers', 'selectedSeller'));
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'seller_id'   => 'required|exists:sellers,id',
            'name'        => 'required|string|max:150',
            'description' => 'nullable|string',
            'hsn_sac'     => 'nullable|string|max:50',
            'unit'        => 'required|string|max:20',
            'rate'        => 'required|numeric|min:0',
            'cgst_rate'   => 'required|numeric|min:0',
            'sgst_rate'   => 'required|numeric|min:0',
            'igst_rate'   => 'required|numeric|min:0',
        ]);

        Product::create($data);

        // Redirect back to seller’s product list if context exists
        if ($request->filled('redirect_to') && $request->redirect_to === 'bySeller') {
            return redirect()
                ->route('products.bySeller', $data['seller_id'])
                ->with('success', 'Product created successfully');
        }

        return redirect()->route('products.bySeller', $request->input('seller_id'))
    ->with('success', 'Product created successfully');
    }

    public function show(Product $product)
    {
        $product->load('seller');
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $sellers = Seller::orderBy('name')->get();
        return view('products.edit', compact('product', 'sellers'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'seller_id'   => 'required|exists:sellers,id',
            'name'        => 'required|string|max:150',
            'description' => 'nullable|string',
            'hsn_sac'     => 'nullable|string|max:50',
            'unit'        => 'required|string|max:20',
            'rate'        => 'required|numeric|min:0',
            'cgst_rate'   => 'required|numeric|min:0',
            'sgst_rate'   => 'required|numeric|min:0',
            'igst_rate'   => 'required|numeric|min:0',
        ]);

        $product->update($data);

        // Redirect back to seller’s product list if context exists
        if ($request->filled('redirect_to') && $request->redirect_to === 'bySeller') {
            return redirect()
                ->route('products.bySeller', $data['seller_id'])
                ->with('success', 'Product updated successfully');
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully');
    }

    public function destroy(Request $request, Product $product)
    {
        $sellerId = $product->seller_id;
        $product->delete();

        // Redirect back to seller’s product list if context exists
        if ($request->filled('redirect_to') && $request->redirect_to === 'bySeller') {
            return redirect()
                ->route('products.bySeller', $sellerId)
                ->with('success', 'Product deleted successfully');
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully');
    }
}
