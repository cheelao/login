<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:justify-between sm:items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Cart History') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Review archived items and restore them back into the active cart.
                </p>
            </div>
            <a href="{{ route('cart.items') }}"
                title="Back to Cart"
                aria-label="Back to Cart"
                class="inline-flex items-center justify-center rounded-md bg-gray-600 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700 transition">
                Back to Cart
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800 dark:bg-green-900 dark:text-green-200">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">Archived Items</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Restore entries that were archived previously.</p>
                        </div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total archived: {{ $cartItems->total() }}</p>
                    </div>

                    <div class="mt-6 grid gap-4 md:grid-cols-4">
                        <div>
                            <x-input-label for="search" :value="__('Search items')" />
                            <x-text-input id="search" name="search" type="search" value="{{ request('search') }}" class="mt-1 block w-full" form="history-filters" placeholder="Search by item name" aria-label="Search items" />
                        </div>
                        <div>
                            <x-input-label for="type" :value="__('Type')" />
                            <select id="type" name="type" form="history-filters" class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
                                <option value="">All types</option>
                                @foreach ($types as $type)
                                    <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="label" :value="__('Label')" />
                            <select id="label" name="label" form="history-filters" class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
                                <option value="">All labels</option>
                                @foreach ($labels as $label)
                                    <option value="{{ $label }}" {{ request('label') === $label ? 'selected' : '' }}>{{ ucfirst($label) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="category_id" :value="__('Category')" />
                            <select id="category_id" name="category_id" form="history-filters" class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
                                <option value="">All categories</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="priority" :value="__('Priority')" />
                            <select id="priority" name="priority" form="history-filters" class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
                                <option value="">All priorities</option>
                                @foreach ($priorities as $priority)
                                    <option value="{{ $priority }}" {{ request('priority') === $priority ? 'selected' : '' }}>{{ ucfirst($priority) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-center">
                            <input id="is_favorite" name="is_favorite" form="history-filters" type="checkbox" value="1" {{ request('is_favorite') ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900">
                            <x-input-label for="is_favorite" :value="__('Favorites only')" class="ml-2" />
                        </div>
                        <div class="flex items-center">
                            <input id="due_soon" name="due_soon" form="history-filters" type="checkbox" value="1" {{ request('due_soon') ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900">
                            <x-input-label for="due_soon" :value="__('Due soon (next 7 days)')" class="ml-2" />
                        </div>
                        <div class="flex items-end gap-2">
                            <form id="history-filters" method="GET" action="{{ route('cart.history') }}" class="flex w-full gap-2">
                                <button type="submit" 
                                    title="Apply filters"
                                    aria-label="Apply filters"
                                    class="inline-flex items-center justify-center w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition">Filter</button>
                            </form>
                        </div>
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
                                            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Archived {{ $item->archived_at?->diffForHumans() }}</p>
                                        </div>
                                        <div class="flex flex-col gap-2 ml-4">
                                            <form method="POST" action="{{ route('cart.restore', $item) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" 
                                                    title="Restore item"
                                                    aria-label="Restore item"
                                                    class="inline-flex items-center px-3 py-2 rounded-md bg-green-600 text-xs font-semibold text-white hover:bg-green-700">Restore</button>
                                            </form>
                                            <form method="POST" action="{{ route('cart.destroy', $item) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                    title="Delete item"
                                                    aria-label="Delete item"
                                                    onclick="return confirm('Delete this archived item permanently?')" 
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
                            <p class="text-lg text-gray-600 dark:text-gray-400">No archived items found.</p>
                            <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">Archive items from the active cart to build history.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
