<x-filament::page>
    <div class="flex flex-col gap-8 px-2 py-4">
        <!-- Admin Uploaded Report Section -->
        <div class="bg-white dark:bg-gray-900 p-6 rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 flex items-center gap-2">
                📊 Latest Admin Report
            </h2>

            @if($latestReport && $latestReport->admin_file_path)
                <div class="flex justify-between items-center border-t border-gray-300 dark:border-gray-700 pt-4">
                    <div>
                        <p class="font-medium text-gray-800 dark:text-gray-100">{{ $latestReport->title }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Uploaded: {{ $latestReport->created_at->format('F j, Y, g:i a') }}
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <x-filament::button 
                            wire:click="downloadAdminReport"
                            color="success"
                            icon="heroicon-o-arrow-down-tray"
                        >
                            Download Report
                        </x-filament::button>
                    </div>
                </div>
            @else
                <p class="text-gray-500 dark:text-gray-400 italic">No admin reports yet.</p>
            @endif
        </div>

        <!-- Business Owner Upload Section -->
        <div class="bg-white dark:bg-gray-900 p-6 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 mt-6">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 flex items-center gap-2">
                📤 Upload Your Completed Report
            </h2>

            <form wire:submit.prevent="submit" class="space-y-6">
                {{ $this->form }}
                <div class="pt-4 flex justify-end">
                    <x-filament::button type="submit" color="primary" icon="heroicon-o-arrow-up-tray">
                        Upload Report
                    </x-filament::button>
                </div>
            </form>
        </div>
    </div>
</x-filament::page>
