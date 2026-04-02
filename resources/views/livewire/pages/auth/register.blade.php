<?php

use App\Models\User;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public bool $terms = false;

    public function updatedEmail(): void
    {
        $this->validateOnly('email', [
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
        ], [
            'email.unique' => 'Este e-mail já está cadastrado. Faça login ou use outro.',
        ]);
    }

    public function register(\App\Services\RegistrationService $registrationService): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
            'terms' => ['accepted'],
        ], [
            'terms.accepted' => 'Você deve concordar com os Termos de Serviço.',
        ]);

        $registrationService->registerUser($validated);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <livewire:components.ui.navbar />
    <div class="flex-1 flex items-center justify-center max-w-7xl mx-auto w-full px-6 py-12 md:py-20">
        <div class="w-full max-w-md">

            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden card-hover transition-all duration-300">
                <div class="p-6 md:p-8">

                    <div class="text-center mb-6">
                        <div class="flex justify-center mb-3">
                            <div class="bg-gradient-to-r from-[#98b5fb]/10 to-[#b9affa]/10 p-3 rounded-full">
                                <svg class="w-8 h-8 text-[#98b5fb]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.243-2.844.736-4.158"></path></svg>
                            </div>
                        </div>
                        <h2 class="text-3xl font-extrabold text-gray-900">
                            Criar <span class="gradient-text">conta</span>
                        </h2>
                        <p class="text-gray-500 mt-2 text-sm">Comece gratuitamente e explore o ecossistema Authics</p>
                    </div>


                    <form wire:submit="register" class="space-y-5">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nome completo</label>
                            <x-ui.input wire:model="name" type="text" placeholder="Seu nome" required autofocus>
                                <x-slot:icon>
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </x-slot:icon>
                            </x-ui.input>
                            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500 text-xs" />
                        </div>


                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
                            <x-ui.input wire:model.blur="email" type="email" placeholder="seu@email.com" required>
                                <x-slot:icon>
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </x-slot:icon>
                            </x-ui.input>
                            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-xs" />
                        </div>


                        <div x-data="{ showPassword: false }">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Senha</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6-4h12a2 2 0 002-2v-4a2 2 0 00-2-2H6a2 2 0 00-2 2v4a2 2 0 002 2zm10-10V5a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z" />
                                    </svg>
                                </div>
                                <input :type="showPassword ? 'text' : 'password'" wire:model="password" 
                                    class="block w-full pl-10 pr-10 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#98b5fb]/50 focus:border-transparent transition bg-gray-50/50"
                                    placeholder="••••••••" required>
                                <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                    <svg x-cloak x-show="!showPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    <svg x-cloak x-show="showPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-xs" />
                        </div>


                        <div x-data="{ showPassword: false }">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Confirmar senha</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6-4h12a2 2 0 002-2v-4a2 2 0 00-2-2H6a2 2 0 00-2 2v4a2 2 0 002 2zm10-10V5a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z" />
                                    </svg>
                                </div>
                                <input :type="showPassword ? 'text' : 'password'" wire:model="password_confirmation" 
                                    class="block w-full pl-10 pr-10 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#98b5fb]/50 focus:border-transparent transition bg-gray-50/50"
                                    placeholder="••••••••" required>
                                <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                    <svg x-cloak x-show="!showPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    <svg x-cloak x-show="showPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-500 text-xs" />
                        </div>


                        <div class="flex items-start gap-2">
                            <div class="flex items-center h-5">
                                <input id="terms" type="checkbox" wire:model="terms" class="h-4 w-4 text-[#98b5fb] border-gray-300 rounded focus:ring-[#98b5fb]" required>
                            </div>
                            <label for="terms" class="text-sm text-gray-600">
                                Concordo com os <a href="#" class="text-[#98b5fb] hover:underline">Termos de Serviço</a> e a <a href="#" class="text-[#98b5fb] hover:underline">Política de Privacidade</a>.
                            </label>
                        </div>
                        <x-input-error :messages="$errors->get('terms')" class="mt-2 text-red-500 text-xs" />


                        <x-ui.button>
                            Criar conta gratuita
                        </x-ui.button>


                        <div class="text-center pt-2">
                            <p class="text-sm text-gray-500">
                                Já tem uma conta? 
                                <a href="{{ route('login') }}" class="font-medium text-[#98b5fb] hover:text-[#b9affa] transition" wire:navigate>Fazer login</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>


            <div class="mt-6 text-center flex justify-center gap-6 text-xs text-gray-400">
                <div class="flex items-center gap-1"><svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg> 256-bit AES</div>
                <div class="flex items-center gap-1"><svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.243-2.844.736-4.158"></path></svg> MFA Ready</div>
            </div>
        </div>
    </div>
    <livewire:components.ui.footer />
</div>
