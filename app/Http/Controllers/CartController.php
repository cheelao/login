<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Category;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Item type and label options
    private const TYPES = ['fragile', 'breakable', 'heavy', 'light', 'perishable', 'electronic', 'other'];
    private const LABELS = ['new', 'old', 'used', 'refurbished'];
    private const PRIORITIES = ['low', 'medium', 'high'];

    public function index()
    {
        return view('dashboard', [
            'user' => auth()->user(),
        ]);
    }

    public function showCart(Request $request)
    {
        $query = auth()->user()->cartItems()->with('category')->whereNull('archived_at');

        $query->when($request->search, fn ($query, $search) => $query->where('name', 'like', "%{$search}%"));
        $query->when($request->type, fn ($query, $type) => $query->where('type', $type));
        $query->when($request->label, fn ($query, $label) => $query->where('label', $label));
        $query->when($request->category_id, fn ($query, $category) => $query->where('category_id', $category));
        $query->when($request->is_favorite === '1', fn ($query) => $query->where('is_favorite', true));
        $query->when($request->priority, fn ($query, $priority) => $query->where('priority', $priority));
        $query->when($request->due_soon, fn ($query) => $query->where('due_date', '<=', now()->addDays(7)));
        $query->when($request->from_date, fn ($query, $from) => $query->whereDate('date', '>=', $from));
        $query->when($request->to_date, fn ($query, $to) => $query->whereDate('date', '<=', $to));

        $activeCount = auth()->user()->cartItems()->whereNull('archived_at')->count();
        $archivedCount = auth()->user()->cartItems()->whereNotNull('archived_at')->count();
        $typeCounts = auth()->user()->cartItems()->whereNull('archived_at')->selectRaw('type, count(*) as count')->groupBy('type')->pluck('count', 'type');
        $labelCounts = auth()->user()->cartItems()->whereNull('archived_at')->selectRaw('label, count(*) as count')->groupBy('label')->pluck('count', 'label');
        $categories = auth()->user()->categories()->orderBy('name')->get();

        return view('cart.items', [
            'cartItems' => $query->orderBy('created_at', 'desc')->paginate(8)->withQueryString(),
            'types' => self::TYPES,
            'labels' => self::LABELS,
            'priorities' => self::PRIORITIES,
            'categories' => $categories,
            'activeCount' => $activeCount,
            'archivedCount' => $archivedCount,
            'typeCounts' => $typeCounts,
            'labelCounts' => $labelCounts,
        ]);
    }

    public function history(Request $request)
    {
        // test
        $query = auth()->user()->cartItems()->with('category')->whereNotNull('archived_at');

        $query->when($request->search, fn ($query, $search) => $query->where('name', 'like', "%{$search}%"));
        $query->when($request->type, fn ($query, $type) => $query->where('type', $type));
        $query->when($request->label, fn ($query, $label) => $query->where('label', $label));
        $query->when($request->category_id, fn ($query, $category) => $query->where('category_id', $category));
        $query->when($request->is_favorite === '1', fn ($query) => $query->where('is_favorite', true));
        $query->when($request->priority, fn ($query, $priority) => $query->where('priority', $priority));
        $query->when($request->due_soon, fn ($query) => $query->where('due_date', '<=', now()->addDays(7)));
        $query->when($request->from_date, fn ($query, $from) => $query->whereDate('date', '>=', $from));
        $query->when($request->to_date, fn ($query, $to) => $query->whereDate('date', '<=', $to));

        return view('cart.history', [
            'cartItems' => $query->orderBy('archived_at', 'desc')->paginate(10)->withQueryString(),
            'types' => self::TYPES,
            'labels' => self::LABELS,
            'priorities' => self::PRIORITIES,
            'categories' => auth()->user()->categories()->orderBy('name')->get(),
        ]);
    }

    public function archive(CartItem $cartItem)
    {
        if ($cartItem->user_id !== auth()->id()) {
            abort(403);
        }

        $cartItem->update(['archived_at' => now()]);

        return redirect()->route('cart.items')->with('status', 'Item archived. View it in Cart History.');
    }

    public function restore(CartItem $cartItem)
    {
        if ($cartItem->user_id !== auth()->id()) {
            abort(403);
        }

        $cartItem->update(['archived_at' => null]);

        return redirect()->route('cart.history')->with('status', 'Item restored to the active cart.');
    }

    public function thankYou()
    {
        return view('cart.thankyou');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'type' => 'required|string|in:' . implode(',', self::TYPES),
            'label' => 'required|string|in:' . implode(',', self::LABELS),
            'category_id' => 'nullable|exists:categories,id',
            'is_favorite' => 'boolean',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:' . implode(',', self::PRIORITIES),
            'notes' => 'nullable|string|max:1000',
        ]);

        auth()->user()->cartItems()->create($validated);

        return redirect()->route('cart.items')->with('status', 'Item added to your cart successfully!');
    }

    public function destroy(CartItem $cartItem)
    {
        // Verify ownership
        if ($cartItem->user_id !== auth()->id()) {
            abort(403);
        }

        $cartItem->delete();

        return redirect()->route('cart.items')->with('status', 'Item removed from your cart.');
    }

    public function edit(CartItem $cartItem)
    {
        // Verify ownership
        if ($cartItem->user_id !== auth()->id()) {
            abort(403);
        }

        return view('cart.edit', [
            'cartItem' => $cartItem,
            'types' => self::TYPES,
            'labels' => self::LABELS,
            'priorities' => self::PRIORITIES,
            'categories' => auth()->user()->categories()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, CartItem $cartItem)
    {
        // Verify ownership
        if ($cartItem->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'type' => 'required|string|in:' . implode(',', self::TYPES),
            'label' => 'required|string|in:' . implode(',', self::LABELS),
            'category_id' => 'nullable|exists:categories,id',
            'is_favorite' => 'boolean',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:' . implode(',', self::PRIORITIES),
            'notes' => 'nullable|string|max:1000',
        ]);

        $cartItem->update($validated);

        return redirect()->route('cart.items')->with('status', 'Item updated successfully!');
    }
}
