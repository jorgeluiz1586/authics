<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    public bool $transparent = false;

    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<nav class="w-full py-5 px-6 md:px-12 flex justify-between items-center border-b {{ $transparent ? 'backdrop-blur-md bg-white/30 border-white/40 shadow-sm relative z-20' : 'border-gray-100 bg-white/80 backdrop-blur-sm sticky top-0 z-50' }}">
    <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-2">
        <svg class="w-5 h-5 text-[#98b5fb]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.243-2.844.736-4.158"></path></svg>
        <span class="font-semibold text-gray-600">Authics</span>
    </a>
    <div class="hidden md:flex gap-8 {{ $transparent ? 'text-gray-700' : 'text-gray-600' }} font-medium">
        @auth
            <!---->
        @else
            <a href="{{ route('home') }}#features" class="hover:text-[#98b5fb] transition">Recursos</a>
            <a href="{{ route('home') }}#api" class="hover:text-[#98b5fb] transition">API</a>
            <a href="{{ route('home') }}#mobile" class="hover:text-[#98b5fb] transition">Mobile</a>
            <a href="{{ route('home') }}#trust" class="hover:text-[#98b5fb] transition">Segurança</a>
        @endauth
    </div>
    <div class="flex gap-3">
        @auth
            <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                <button @click="open = !open" type="button" class="flex items-center gap-2 hover:opacity-80 transition focus:outline-none">
                    <span class="text-sm text-gray-600 hidden md:block">Olá, {{ Auth::user()->name }}</span>
                    @if (Auth::user()->avatar)
                        <img src="{{ Storage::url(Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="w-8 h-8 rounded-full object-cover border border-gray-200 shadow-sm">
                    @else
                        <div class="w-8 h-8 rounded-full bg-gradient-to-r from-[#98b5fb] to-[#b9affa] flex items-center justify-center text-white text-sm font-medium shadow-sm">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    @endif
                    <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                
                <div x-cloak x-show="open" x-transition.opacity.duration.200ms class="absolute right-0 mt-3 w-48 bg-white border border-gray-100 rounded-xl shadow-lg py-2 z-50">
                    <a href="{{ route('profile') }}" wire:navigate class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-[#98b5fb] transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Meu Perfil
                    </a>
                    <hr class="my-1 border-gray-50">
                    <button wire:click="logout" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition text-left">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Sair (Logout)
                    </button>
                </div>
            </div>
        @else
            <a href="{{ route('login') }}" wire:navigate class="px-5 py-2 rounded-full {{ $transparent ? 'text-gray-700 border border-gray-300 backdrop-blur-sm hover:bg-white/50' : 'text-gray-700 border border-gray-200 hover:border-[#98b5fb]' }} transition">Entrar</a>
            <a href="{{ route('register') }}" wire:navigate class="px-5 py-2 rounded-full text-white {{ $transparent ? 'btn-gradient shadow-md' : 'bg-gradient-to-r from-[#98b5fb] to-[#b9affa] shadow-md hover:shadow-lg' }} transition">Começar grátis</a>
        @endauth
    </div>
</nav>
