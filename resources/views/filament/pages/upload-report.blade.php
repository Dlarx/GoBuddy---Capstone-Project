<x-filament::page>
    <div class="flex flex-col gap-8 px-2 py-4">
        <!-- Upload Form -->
        <div class="bg-white dark:bg-gray-900 p-6 rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 flex items-center gap-2">
                📤 Upload Excel Report
            </h2>

            <form wire:submit.prevent="submit" class="space-y-6">
                {{ $this->form }}

                <div class="pt-4 flex justify-end">
                    <x-filament::button type="submit" color="warning" icon="heroicon-o-arrow-up-tray">
                        Upload Report
                    </x-filament::button>
                </div>
            </form>
        </div>

        <!-- Uploaded Reports List (owner submissions) -->
        <div class="bg-white dark:bg-gray-900 p-6 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 mt-6">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 flex items-center gap-2">
                📁 Business Reports Uploaded (by owners)
            </h2>

            @if(count($businessReports) > 0)
                <ul class="space-y-3">
                    @foreach($businessReports as $report)
                        <li class="flex justify-between items-center bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 transition rounded-lg p-4">
                            <div>
                                <span class="text-gray-800 dark:text-gray-100 font-medium">{{ $report->title }}</span>
                                <span class="block text-xs text-gray-500 dark:text-gray-400">
                                    Uploaded {{ $report->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <x-filament::button 
                                wire:click="downloadReport('{{ $report->owner_file_path }}')" 
                                color="secondary" 
                                size="sm"
                                icon="heroicon-o-arrow-down-tray"
                            >
                                Download
                            </x-filament::button>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500 dark:text-gray-400 italic">No business reports uploaded yet.</p>
            @endif
        </div>
    </div>
</x-filament::page>
