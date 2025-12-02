<div class="w-full">
    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow border border-gray-200 dark:border-gray-700 w-full">
        <div class="flex flex-col md:flex-row md:items-end gap-4 w-full">

            <!-- Start Date -->
            <div class="flex flex-col flex-1 min-w-[200px]">
                <label class="text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">Start Date</label>
                <input type="date" wire:model.defer="startDate"
                       class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-gray-800 dark:text-gray-100
                              focus:outline-none focus:ring-2 focus:ring-[#800000] focus:border-[#800000] bg-white dark:bg-gray-700">
            </div>

            <!-- End Date -->
            <div class="flex flex-col flex-1 min-w-[200px]">
                <label class="text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">End Date</label>
                <input type="date" wire:model.defer="endDate"
                       class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-gray-800 dark:text-gray-100
                              focus:outline-none focus:ring-2 focus:ring-[#800000] focus:border-[#800000] bg-white dark:bg-gray-700">
            </div>

            <!-- Apply Button -->
            <div class="flex flex-col md:flex-none justify-end">
                <button wire:click="applyFilter"
                        class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 text-gray-800 dark:text-gray-100
                              focus:outline-none focus:ring-2 focus:ring-[#800000] focus:border-[#800000] bg-white dark:bg-gray-700">
                    Filter
                </button>
            </div>
        </div>
    </div>
</div>
