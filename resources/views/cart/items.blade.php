<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:justify-between sm:items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Cart Items') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Manage active items, search and filter the cart, and keep the list organized.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('cart.history') }}"
                    title="View Cart History"
                    aria-label="View Cart History"
                    class="inline-flex items-center justify-center rounded-md bg-slate-600 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700 transition border border-gray-500">
                    View Cart History
                </a>
                <a href="{{ route('dashboard') }}"
                    title="Back to Dashboard"
                    aria-label="Back to Dashboard"
                    class="inline-flex items-center justify-center rounded-md bg-gray-600 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700 transition border border-gray-500">
                    Back to Dashboard
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800 dark:bg-green-900 dark:text-green-200">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-[320px_1fr]">
                <aside class="space-y-6">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <h3 class="text-lg font-semibold mb-4">Quick Summary</h3>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="rounded-2xl bg-indigo-50 dark:bg-indigo-950 p-4">
                                    <p class="text-sm text-indigo-700 dark:text-indigo-300">Active Items</p>
                                    <p class="text-3xl font-bold">{{ $activeCount ?? 0 }}</p>
                                </div>
                                <div class="rounded-2xl bg-slate-50 dark:bg-slate-900 p-4">
                                    <p class="text-sm text-slate-700 dark:text-slate-300">Archived Items</p>
                                    <p class="text-3xl font-bold">{{ $archivedCount ?? 0 }}</p>
                                </div>
                            </div>

                            <div class="mt-6 space-y-4">
                                <div>
                                    <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">Type breakdown</p>
                                    <div class="mt-3 space-y-2">
                                        @forelse($typeCounts as $type => $count)
                                            <div class="flex items-center justify-between text-sm text-gray-600 dark:text-gray-400">
                                                <span>{{ ucfirst($type) }}</span>
                                                <span class="font-semibold">{{ $count }}</span>
                                            </div>
                                        @empty
                                            <p class="text-sm text-gray-500 dark:text-gray-500">No items yet.</p>
                                        @endforelse
                                    </div>
                                </div>

                                <div>
                                    <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">Label breakdown</p>
                                    <div class="mt-3 space-y-2">
                                        @forelse($labelCounts as $label => $count)
                                            <div class="flex items-center justify-between text-sm text-gray-600 dark:text-gray-400">
                                                <span>{{ ucfirst($label) }}</span>
                                                <span class="font-semibold">{{ $count }}</span>
                                            </div>
                                        @empty
                                            <p class="text-sm text-gray-500 dark:text-gray-500">No labels in use.</p>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold">Search & Filter</h3>
                                <a href="{{ route('cart.items') }}" 
                                    title="Reset filters"
                                    aria-label="Reset filters"
                                    class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">Reset</a>
                            </div>
                            <form method="GET" action="{{ route('cart.items') }}" class="space-y-4">
                                <div>
                                    <x-input-label for="search" :value="__('Search items')" />
                                    <x-text-input id="search" name="search" type="search" value="{{ request('search') }}" class="mt-1 block w-full" placeholder="Search by item name" />
                                </div>
                                <div>
                                    <x-input-label for="type" :value="__('Type')" />
                                    <select id="type" name="type" class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
                                        <option value="">All types</option>
                                        @foreach ($types as $type)
                                            <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <x-input-label for="label" :value="__('Label')" />
                                    <select id="label" name="label" class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
                                        <option value="">All labels</option>
                                        @foreach ($labels as $label)
                                            <option value="{{ $label }}" {{ request('label') === $label ? 'selected' : '' }}>{{ ucfirst($label) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <x-input-label for="category_id" :value="__('Category')" />
                                    <select id="category_id" name="category_id" class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
                                        <option value="">All categories</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <x-input-label for="priority" :value="__('Priority')" />
                                    <select id="priority" name="priority" class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
                                        <option value="">All priorities</option>
                                        @foreach ($priorities as $priority)
                                            <option value="{{ $priority }}" {{ request('priority') === $priority ? 'selected' : '' }}>{{ ucfirst($priority) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="flex items-center">
                                    <input id="is_favorite" name="is_favorite" type="checkbox" value="1" {{ request('is_favorite') ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900">
                                    <x-input-label for="is_favorite" :value="__('Favorites only')" class="ml-2" />
                                </div>
                                <div class="flex items-center">
                                    <input id="due_soon" name="due_soon" type="checkbox" value="1" {{ request('due_soon') ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900">
                                    <x-input-label for="due_soon" :value="__('Due soon (next 7 days)')" class="ml-2" />
                                </div>
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <x-input-label for="from_date" :value="__('From date')" />
                                        <x-text-input id="from_date" name="from_date" type="date" value="{{ request('from_date') }}" class="mt-1 block w-full" />
                                    </div>
                                    <div>
                                        <x-input-label for="to_date" :value="__('To date')" />
                                        <x-text-input id="to_date" name="to_date" type="date" value="{{ request('to_date') }}" class="mt-1 block w-full" />
                                    </div>
                                </div>
                                <button type="submit" 
                                    title="Apply filters"
                                    aria-label="Apply filters"
                                    class="inline-flex items-center justify-center rounded-md bg-gray-600 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700 transition border border-gray-500">Apply filters</button>
                            </form>
                        </div>
                    </div>
                </aside>

                <main class="space-y-6">
                    <div class="inline-flex items-center justify-center rounded-md bg-gray-600 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700 transition border border-black-500">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <h3 class="inline-flex items-center justify-center rounded-md bg-gray-600 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700 transition border border-black-500">Add New Item</h3>
                            <form method="POST" action="{{ route('cart.store') }}" class="space-y-6">
                                @csrf

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <x-input-label for="name" :value="__('Item Name')" />
                                        <x-text-input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="255" class="mt-1 block w-full" placeholder="e.g., Laptop, Chair" />
                                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                    </div>

                                    <div>
                                        <x-input-label for="date" :value="__('Date')" />
                                        <x-text-input id="date" name="date" type="date" value="{{ old('date', today()->toDateString()) }}" required class="mt-1 block w-full" />
                                        <x-input-error :messages="$errors->get('date')" class="mt-2" />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <x-input-label for="time" :value="__('Time')" />
                                        <x-text-input id="time" name="time" type="time" value="{{ old('time', now()->format('H:i')) }}" required class="mt-1 block w-full" />
                                        <x-input-error :messages="$errors->get('time')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="type" :value="__('Type')" />
                                        <select id="type" name="type" required class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
                                            <option value="">-- Select Type --</option>
                                            @foreach ($types as $type)
                                                <option value="{{ $type }}" {{ old('type') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                                            @endforeach
                                        </select>
                                        <x-input-error :messages="$errors->get('type')" class="mt-2" />
                                    </div>
                                </div>

                                <div>
                                    <x-input-label for="label" :value="__('Label')" />
                                    <select id="label" name="label" required class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
                                        <option value="">-- Select Label --</option>
                                        @foreach ($labels as $label)
                                            <option value="{{ $label }}" {{ old('label') === $label ? 'selected' : '' }}>{{ ucfirst($label) }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('label')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="category_id" :value="__('Category (optional)')" />
                                    <select id="category_id" name="category_id" class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
                                        <option value="">-- Select Category --</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <x-input-label for="priority" :value="__('Priority')" />
                                        <select id="priority" name="priority" required class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
                                            @foreach ($priorities as $priority)
                                                <option value="{{ $priority }}" {{ old('priority', 'medium') === $priority ? 'selected' : '' }}>{{ ucfirst($priority) }}</option>
                                            @endforeach
                                        </select>
                                        <x-input-error :messages="$errors->get('priority')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="due_date" :value="__('Due Date (optional)')" />
                                        <x-text-input id="due_date" name="due_date" type="datetime-local" value="{{ old('due_date') }}" class="mt-1 block w-full" />
                                        <x-input-error :messages="$errors->get('due_date')" class="mt-2" />
                                    </div>
                                </div>

                                <div class="flex items-center">
                                    <input id="is_favorite" name="is_favorite" type="checkbox" value="1" {{ old('is_favorite') ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900">
                                    <x-input-label for="is_favorite" :value="__('Mark as favorite')" class="ml-2" />
                                </div>

                                <div>
                                    <x-input-label for="notes" :value="__('Notes (optional)')" />
                                    <textarea id="notes" name="notes" rows="3" maxlength="1000" class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100" placeholder="Add any additional notes...">{{ old('notes') }}</textarea>
                                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                                </div>

                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Save the new item or continue to the next page.</p>
                                    <div class="grid w-full gap-3 sm:grid-cols-2 sm:w-auto">
                                        <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition">Submit</button>
                                        <a href="{{ route('cart.thankyou') }}" class="inline-flex items-center justify-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700 transition">Next Page</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold">Active Items</h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Showing the latest active cart entries.</p>
                                </div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Total: {{ $cartItems->total() }}</p>
                            </div>

                            @if ($cartItems->count() > 0)
                                <div class="mt-6 space-y-4">
                                    @foreach ($cartItems as $item)
                                        <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-4">
                                            <div class="flex items-start justify-between">
                                                <div class="flex-1">
                                                    <div class="flex items-center gap-2 mb-2">
                                                        <h4 class="text-lg font-semibold">{{ $item->name }}</h4>
                                                        @if($item->is_favorite)
                                                            <span title="Favorite" aria-label="Favorite" class="text-yellow-500">★</span>
                                                        @endif
                                                        <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold 
                                                            @if($item->priority === 'high') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                                            @elseif($item->priority === 'medium') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                                            @else bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 @endif">
                                                            {{ ucfirst($item->priority) }}
                                                        </span>
                                                    </div>
                                                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">
                                                        {{ $item->date->format('M d, Y') }} at {{ $item->time }} • 
                                                        {{ ucfirst($item->label) }} • {{ ucfirst($item->type) }}
                                                        @if($item->category)
                                                            • Category: {{ $item->category->name }}
                                                        @endif
                                                    </p>
                                                    @if($item->due_date)
                                                        <p class="text-sm text-orange-600 dark:text-orange-400 mb-2">
                                                            Due: {{ $item->due_date->format('M d, Y H:i') }}
                                                        </p>
                                                    @endif
                                                    @if($item->notes)
                                                        <p class="text-sm text-gray-600 dark:text-gray-400 italic">{{ Str::limit($item->notes, 100) }}</p>
                                                    @endif
                                                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Added {{ $item->created_at->diffForHumans() }}</p>
                                                </div>
                                                <div class="flex flex-col gap-2 ml-4">
                                                    <a href="{{ route('cart.edit', $item) }}" 
                                                        title="Edit item"
                                                        aria-label="Edit item"
                                                        class="inline-flex items-center px-3 py-2 rounded-md bg-blue-600 text-xs font-semibold text-white hover:bg-blue-700">Edit</a>
                                                    <form method="POST" action="{{ route('cart.archive', $item) }}" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" 
                                                            title="Archive item"
                                                            aria-label="Archive item"
                                                            class="inline-flex items-center px-3 py-2 rounded-md bg-slate-600 text-xs font-semibold text-white hover:bg-slate-700">Archive</button>
                                                    </form>
                                                    <form method="POST" action="{{ route('cart.destroy', $item) }}" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                            title="Delete item"
                                                            aria-label="Delete item"
                                                            onclick="return confirm('Delete this item permanently?')" 
                                                            class="inline-flex items-center px-3 py-2 rounded-md bg-red-600 text-xs font-semibold text-white hover:bg-red-700">Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mt-6">
                                    {{ $cartItems->links() }}
                                </div>
                            @else
                                <div class="text-center py-12">
                                    <p class="text-lg text-gray-600 dark:text-gray-400">No active cart items found.</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">Use the filters above or add a new item.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
