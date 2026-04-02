<x-app-layout>
    <livewire:components.ui.navbar />

    <main class="flex-1 max-w-7xl mx-auto w-full px-6 py-8 md:py-12">
        <div class="mb-8">
            <a href="{{ route('dashboard') }}" wire:navigate class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-[#98b5fb] transition mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Voltar ao Dashboard
            </a>
            <h1 class="text-3xl font-bold text-gray-900">{{ __('Profile') }}</h1>
            <p class="text-gray-500 mt-1">Gerencie suas configurações de conta e preferências locais.</p>
        </div>

        <div class="space-y-8">
            <div class="p-6 sm:p-8 bg-white shadow-sm border border-gray-100 sm:rounded-2xl">
                <div class="max-w-xl">
                    <livewire:components.profile.update-profile-information-form />
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-white shadow-sm border border-gray-100 sm:rounded-2xl">
                <div class="max-w-xl">
                    <livewire:components.profile.update-password-form />
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-white shadow-sm border border-gray-100 sm:rounded-2xl">
                <div class="max-w-xl">
                    <livewire:components.profile.delete-user-form />
                </div>
            </div>
        </div>
    </main>
</x-app-layout>
