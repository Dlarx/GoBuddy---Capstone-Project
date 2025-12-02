<div class="p-4 bg-white dark:bg-gray-900 rounded-lg shadow-sm">
    <div class="flex flex-col md:flex-row md:items-end gap-4 mb-4">
        <!-- Business Dropdown -->
        <div class="flex-1">
            <label class="block text-sm text-gray-700 dark:text-gray-300 mb-1">Select Business</label>
            <select wire:model="businessId"
                class="w-full rounded border px-3 py-2 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 border-gray-300 dark:border-gray-700">
                <option value="">— Select business —</option>
                @foreach($businesses as $b)
                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Action Dropdown -->
        <div class="w-40">
            <label class="block text-sm text-gray-700 dark:text-gray-300 mb-1">Action</label>
            <select wire:model="action"
                class="w-full rounded border px-3 py-2 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 border-gray-300 dark:border-gray-700">
                <option value="favorites">Favorites</option>
                <option value="visited">Visited</option>
            </select>
        </div>

        <!-- Refresh Button -->
        <div class="w-28">
            <label class="block text-sm text-gray-600 dark:text-gray-400 mb-1 invisible">apply</label>
            <button wire:click="refreshCharts"
                class="w-full bg-[#800000] hover:bg-[#a00000] text-white py-2 rounded border border-transparent dark:border-gray-700">
                Refresh
            </button>
        </div>
    </div>

    <!-- Text-Based Data Output -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Age Distribution -->
        <div class="bg-gray-50 dark:bg-gray-800 p-4 border border-gray-200 dark:border-gray-700 rounded">
            <h4 class="text-base font-bold mb-3 text-gray-900 dark:text-white">Age Distribution</h4>
            <ul class="text-sm space-y-2">
                @foreach($ageLabels as $i => $label)
                    <li class="flex justify-between items-center">
                        <span class="text-gray-900 dark:text-white font-semibold">{{ $label }}</span>
                        <span class="text-gray-900 dark:text-white font-bold tracking-wide">{{ $ageData[$i] }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-3 text-sm text-gray-800 dark:text-gray-300 font-semibold">
                Total: {{ array_sum($ageData) }}
            </div>
        </div>

        <!-- Gender Distribution -->
        <div class="bg-gray-50 dark:bg-gray-800 p-4 border border-gray-200 dark:border-gray-700 rounded">
            <h4 class="text-base font-bold mb-3 text-gray-900 dark:text-white">Gender Distribution</h4>
            <ul class="text-sm space-y-2">
                @foreach($genderLabels as $i => $label)
                    <li class="flex justify-between items-center">
                        <span class="text-gray-900 dark:text-white font-semibold">{{ $label }}</span>
                        <span class="text-gray-900 dark:text-white font-bold tracking-wide">{{ $genderData[$i] }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-3 text-sm text-gray-800 dark:text-gray-300 font-semibold">
                Total: {{ array_sum($genderData) }}
            </div>
        </div>
        </div>
    </div>
</div>
