<x-filament::page>
    <div class="space-y-8">
        <div class="bg-white dark:bg-gray-900 p-6 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 max-w-6xl mx-auto space-y-6">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                👤 Edit Profile
            </h2>

            <form wire:submit.prevent="submit" class="space-y-6">
                {{ $this->form }}

                <div class="pt-4 flex justify-end space-x-2">
                    <x-filament::button type="button" color="secondary" wire:click="$refresh">
                        Cancel
                    </x-filament::button>

                    <x-filament::button type="submit" color="primary" icon="heroicon-o-check-circle">
                        Save Changes
                    </x-filament::button>
                </div>
            </form>
        </div>
    </div>
</x-filament::page>
