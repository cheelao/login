<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-2xl font-bold mb-6">User Information</h3>
                    
                    <div class="space-y-4 mb-8">
                        <div class="border-b border-gray-200 dark:border-gray-700 pb-4">
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Name</label>
                            <p class="text-lg font-semibold">{{ auth()->user()->name }}</p>
                        </div>
                        
                        <div class="border-b border-gray-200 dark:border-gray-700 pb-4">
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Email</label>
                            <p class="text-lg">{{ auth()->user()->email }}</p>
                        </div>
                        
                        <div class="border-b border-gray-200 dark:border-gray-700 pb-4">
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Address</label>
                            <p class="text-lg">{{ auth()->user()->address ?? 'Not provided' }}</p>
                        </div>
                        
                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Age</label>
                            <p class="text-lg">{{ auth()->user()->age ?? 'Not provided' }}</p>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('cart.items') }}"
                            class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                            Click here for Cart Page
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
