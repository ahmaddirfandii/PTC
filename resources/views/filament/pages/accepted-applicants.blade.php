<x-filament::page>
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold tracking-tight">Daftar Pelamar Diterima</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Kelola daftar pelamar yang telah diterima untuk lowongan kerja
                </p>
            </div>
            @if(method_exists($this, 'getTableFilters') && count($this->getTableFilters()) > 0)
                <button 
                    type="button"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
                    onclick="document.getElementById('table-filters').showModal()"
                >
                    <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-.293.707L12 11.414V15a1 1 0 01-.293.707l-2 2A1 1 0 018 17v-5.586L3.293 7.707A1 1 0 013 6V3z" clip-rule="evenodd" />
                    </svg>
                    Filter
                </button>
            @endif
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow">
            <div class="p-6">
                {{ $this->table }}
                
                @if(method_exists($this, 'getTableRecords') && $this->getTableRecords()->hasPages())
                    <div class="mt-4">
                        {{ $this->tableRecordsPaginator->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if(method_exists($this, 'getTableFilters') && count($this->getTableFilters()) > 0)
        <div 
            x-data="{ open: false }"
            x-show="open"
            x-on:keydown.escape.window="open = false"
            x-on:open-filters.window="open = true"
            x-on:close-filters.window="open = false"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 overflow-y-auto"
            style="display: none;"
        >
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="open" 
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 transition-opacity" 
                     @click="open = false"
                     aria-hidden="true">
                    <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                </div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                
                <div x-show="open"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                                Filter Data
                            </h3>
                            <button @click="open = false" type="button" class="text-gray-400 hover:text-gray-500">
                                <span class="sr-only">Tutup</span>
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <form wire:submit.prevent="$refresh" class="p-6 space-y-6">
                        <div class="space-y-6">
                            @foreach($this->getTableFilters() as $filter)
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        {{ $filter->getLabel() }}
                                    </label>
                                    
                                    <div class="mt-1">
                                        @if($filter instanceof \Filament\Tables\Filters\SelectFilter)
                                            <select 
                                                wire:model.live="tableFilters.{{ $filter->getName() }}"
                                                class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm"
                                            >
                                                <option value="">Semua {{ $filter->getLabel() }}</option>
                                                @foreach($filter->getOptions() as $value => $label)
                                                    <option value="{{ $value }}">{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        @else
                                            <input 
                                                type="text" 
                                                wire:model.live="tableFilters.{{ $filter->getName() }}"
                                                placeholder="Cari {{ strtolower($filter->getLabel()) }}"
                                                class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm"
                                            >
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </form>

                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 flex justify-between border-t border-gray-200 dark:border-gray-600">
                        <button 
                            type="button" 
                            wire:click="resetTableFilters"
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                        >
                            <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                            Reset Filter
                        </button>
                        
                        <button 
                            type="button" 
                            @click="open = false"
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
                        >
                            <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            Terapkan Filter
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('livewire:initialized', () => {
                // Open modal when filter button is clicked
                document.querySelector('[onclick*="table-filters"]').addEventListener('click', function(e) {
                    e.preventDefault();
                    const modal = document.querySelector('[x-data]');
                    modal._x_dataStack[0].open = true;
                });
                
                // Close modal when clicking outside
                document.addEventListener('click', function(e) {
                    const modal = document.querySelector('[x-data]');
                    if (modal && !modal.contains(e.target) && e.target.closest('[onclick*="table-filters"]') === null) {
                        modal._x_dataStack[0].open = false;
                    }
                });
            });
        </script>
    @endif
</x-filament::page>
