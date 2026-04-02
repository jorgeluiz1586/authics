<x-app-layout>
    <x-slot:styles>
        .code-digit { font-variant-numeric: tabular-nums; letter-spacing: 2px; }
        .timer-ring { transition: stroke-dashoffset 0.2s linear; }
        .modal-backdrop { backdrop-filter: blur(4px); }
    </x-slot:styles>

    <livewire:components.ui.navbar />

    <main class="flex-1 max-w-7xl mx-auto w-full px-6 py-8 md:py-12" x-data="dashboardApp()" x-init="init()">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Meus códigos de autenticação</h1>
                <p class="text-gray-500 mt-1">Códigos temporários atualizados a cada 30 segundos</p>
            </div>
            <button @click="openAddModal" class="px-5 py-2.5 rounded-full text-white bg-gradient-to-r from-[#98b5fb] to-[#b9affa] shadow-md hover:shadow-lg transition flex items-center gap-2 text-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Adicionar conta
            </button>
        </div>


        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="(account, idx) in accounts" :key="account.id">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden card-hover transition-all duration-300">
                    <div class="p-5">
                        <div class="flex items-center gap-3 mb-4">
                            <div x-html="getLogo(account.logoType)" class="w-12 h-12 rounded-xl bg-gray-50 flex items-center justify-center"></div>
                            <div>
                                <h3 class="font-bold text-lg text-gray-800" x-text="account.name"></h3>
                                <span class="text-xs text-gray-400">Código TOTP</span>
                            </div>
                        </div>
                        <div class="text-center my-4">
                            <div class="text-3xl md:text-4xl font-mono font-bold tracking-wider text-gray-800 code-digit" x-text="account.currentCode"></div>
                        </div>
                        <div class="flex items-center justify-between mt-2">
                            <div class="relative w-12 h-12">
                                <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                                    <circle cx="50" cy="50" r="45" stroke="#E5E7EB" stroke-width="6" fill="none" />
                                    <circle cx="50" cy="50" r="45" stroke="url(#timerGrad)" stroke-width="6" fill="none"
                                            stroke-dasharray="283" :stroke-dashoffset="timerOffset" stroke-linecap="round" />
                                </svg>
                                <div class="absolute inset-0 flex items-center justify-center text-xs font-semibold text-gray-600" x-text="remainingSeconds"></div>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-400">Atualiza em <span x-text="remainingSeconds"></span>s</p>
                                <button @click="refreshAccountCode(account)" class="text-xs text-[#98b5fb] hover:underline mt-1">↻ gerar novo</button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
        
        <div x-show="accounts.length === 0" class="text-center py-16 bg-white rounded-2xl border border-gray-100 mt-6" style="display:none;">
            <p class="text-gray-500 mt-2">Nenhuma conta autenticadora adicionada.</p>
        </div>
        
        <svg style="width:0;height:0;position:absolute;">
            <defs>
                <linearGradient id="timerGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#98b5fb" />
                    <stop offset="100%" stop-color="#b9affa" />
                </linearGradient>
            </defs>
        </svg>


        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 modal-backdrop" style="background-color: rgba(0,0,0,0.5);" x-transition.opacity>
            <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl" @click.away="showModal = false">
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-4">Adicionar nova conta</h3>
                    <form @submit.prevent="addAccount">
                        <x-ui.input wire:ignore x-model="newAccountName" placeholder="Ex: GitHub..." required class="mb-4"/>
                        <div class="flex gap-3 mt-4">
                            <button type="button" @click="showModal = false" class="flex-1 py-2 rounded-full border border-gray-200">Cancelar</button>
                            <x-ui.button class="flex-1">Adicionar</x-ui.button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <livewire:components.ui.footer class="mt-12 bg-white" />

    <x-slot:scripts>
        <script data-navigate-once>
            window.dashboardApp = () => ({
                accounts: [],
                remainingSeconds: 30,
                intervalSeconds: 30,
                timerOffset: 0,
                timerInterval: null,
                showModal: false,
                newAccountName: '',
                newAccountLogo: 'generic',
                newAccountSecret: '',
                init() {
                    this.accounts = [
                        { id: 1, name: 'Stripe', logoType: 'stripe', secret: 'STRIPE_SECRET_KEY_001', currentCode: '000000' }
                    ];
                    this.refreshAllCodes();
                    this.startTimer();
                },
                destroy() {
                    if (this.timerInterval) clearInterval(this.timerInterval);
                },
                generateTOTP(secret, timeStep) {
                    return Math.floor(Math.random() * 900000 + 100000).toString().padStart(6, '0');
                },
                getCurrentTimeStep() { return Math.floor(Date.now() / 1000 / this.intervalSeconds); },
                updateAccountCode(account) { account.currentCode = this.generateTOTP(account.secret, this.getCurrentTimeStep()); },
                refreshAllCodes() { this.accounts.forEach(account => this.updateAccountCode(account)); },
                updateTimer() {
                    const now = Date.now() / 1000;
                    const elapsed = now % this.intervalSeconds;
                    this.remainingSeconds = Math.ceil(this.intervalSeconds - elapsed);
                    const progress = this.remainingSeconds / this.intervalSeconds;
                    this.timerOffset = 2 * Math.PI * 45 * (1 - progress);
                    if (this.remainingSeconds <= 0 || Math.abs(this.remainingSeconds - this.intervalSeconds) < 0.1) this.refreshAllCodes();
                },
                startTimer() {
                    if (this.timerInterval) clearInterval(this.timerInterval);
                    this.updateTimer();
                    this.timerInterval = setInterval(() => this.updateTimer(), 200);
                },
                refreshAccountCode(account) { this.updateAccountCode(account); },
                addAccount() {
                    this.accounts.push({ id: Date.now(), name: this.newAccountName, logoType: this.newAccountLogo, secret: 'SECRET', currentCode: '000000' });
                    this.refreshAllCodes();
                    this.showModal = false;
                    this.newAccountName = '';
                },
                openAddModal() { this.showModal = true; },
                getLogo(type) { return `<svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>`; }
            });
        </script>
    </x-slot:scripts>
</x-app-layout>
