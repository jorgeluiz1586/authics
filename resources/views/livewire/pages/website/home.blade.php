<x-guest-layout>
    <x-slot:styles>
        html { scroll-behavior: smooth; }
        body { background: #ffffff; }
        .gradient-text {
            background: linear-gradient(135deg, #98b5fb, #b9affa);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }
        .gradient-border {
            background: linear-gradient(135deg, #98b5fb, #b9affa);
        }
        .card-hover {
            transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }
        .card-hover:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 30px -12px rgba(0, 0, 0, 0.1), 0 0 0 1px rgba(152, 181, 251, 0.2);
        }
        @keyframes pulse-ring {
            0% { transform: scale(0.8); opacity: 0.5; }
            100% { transform: scale(1.2); opacity: 0; }
        }
        .timer-ring {
            animation: pulse-ring 1.2s infinite;
        }
        .code-digit {
            font-variant-numeric: tabular-nums;
            letter-spacing: 4px;
        }
    </x-slot:styles>

    <div x-data="authicsApp()" x-init="init()" class="min-h-screen flex flex-col">
        <livewire:components.ui.navbar />

        <main class="flex-1 max-w-7xl mx-auto w-full px-6 py-12 md:py-20">

            <div class="text-center max-w-3xl mx-auto mb-20">
                <div class="inline-flex items-center gap-2 bg-gray-50 rounded-full px-4 py-1.5 border border-gray-100 mb-6">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                    </span>
                    <span class="text-xs font-semibold text-gray-600">Proteção em tempo real</span>
                </div>
                <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight text-gray-900 leading-tight">
                    Autenticação que<br>
                    <span class="gradient-text">conecta segurança e agilidade</span>
                </h1>
                <p class="text-lg text-gray-500 mt-6 max-w-xl mx-auto">
                    Authics é a ferramenta definitiva para validar identidades com API robusta, app mobile e autenticação multifator. 
                    Proteja sistemas, apps e usuários com tecnologia de ponta.
                </p>
                <div class="flex flex-wrap gap-4 justify-center mt-8">
                    <a href="{{ route('register') }}" wire:navigate class="px-8 py-3 rounded-full text-white bg-gradient-to-r from-[#98b5fb] to-[#b9affa] shadow-md hover:shadow-xl transition flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        Iniciar agora
                    </a>
                    <a href="#features" class="px-8 py-3 rounded-full border border-gray-200 text-gray-700 hover:border-[#98b5fb] transition flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                        Documentação
                    </a>
                </div>
            </div>


            <div class="max-w-md mx-auto mb-28">
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 md:p-8 text-center transition-all duration-300 hover:shadow-2xl">
                    <div class="flex justify-center mb-4">
                        <div class="bg-gradient-to-r from-[#98b5fb]/10 to-[#b9affa]/10 p-3 rounded-full">
                            <svg class="w-8 h-8 text-[#98b5fb]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6-4h12a2 2 0 002-2v-4a2 2 0 00-2-2H6a2 2 0 00-2 2v4a2 2 0 002 2zm10-10V5a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"></path></svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800">Código de autenticação</h3>
                    <p class="text-gray-500 text-sm mt-1">Insira este código no seu aplicativo ou API</p>


                    <div class="my-6">
                        <div class="text-4xl md:text-5xl font-mono font-bold tracking-wider text-gray-800 code-digit" x-text="currentCode"></div>
                    </div>


                    <div class="relative flex justify-center items-center mb-5">
                        <div class="relative w-20 h-20">
                            <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                                <circle cx="50" cy="50" r="45" stroke="#E5E7EB" stroke-width="6" fill="none" />
                                <circle cx="50" cy="50" r="45" stroke="url(#timerGrad)" stroke-width="6" fill="none"
                                        stroke-dasharray="283" :stroke-dashoffset="timerOffset" stroke-linecap="round" />
                            </svg>
                            <div class="absolute inset-0 flex items-center justify-center text-xl font-semibold text-gray-700" x-text="timerSeconds"></div>
                        </div>
                        <defs>
                            <linearGradient id="timerGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#98b5fb" />
                                <stop offset="100%" stop-color="#b9affa" />
                            </linearGradient>
                        </defs>
                    </div>

                    <p class="text-xs text-gray-400 mb-4">O código é atualizado automaticamente a cada <span x-text="intervalSeconds"></span> segundos</p>

                    <button @click="refreshCode()" class="px-5 py-2 rounded-full text-sm font-medium text-[#98b5fb] border border-[#98b5fb]/30 hover:bg-[#98b5fb]/5 transition flex items-center gap-1 mx-auto">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        Gerar novo código
                    </button>
                </div>
                <p class="text-center text-xs text-gray-400 mt-4">Simula um autenticador TOTP com renovação automática</p>
            </div>


            <div id="features" x-data="featuresData()" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-28 scroll-mt-24">
                <template x-for="(feat, idx) in features" :key="idx">
                    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm card-hover transition-all">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-[#98b5fb]/10 to-[#b9affa]/10 flex items-center justify-center mb-5">
                            <svg class="w-6 h-6 text-[#98b5fb]" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-html="feat.icon"></svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800" x-text="feat.title"></h3>
                        <p class="text-gray-500 mt-2 text-sm leading-relaxed" x-text="feat.desc"></p>
                    </div>
                </template>
            </div>


            <div class="grid md:grid-cols-2 gap-8 mb-20">
                <div id="api" class="bg-white rounded-2xl border border-gray-100 p-6 md:p-8 shadow-sm card-hover scroll-mt-24">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="p-2 rounded-xl bg-gradient-to-r from-[#98b5fb]/10 to-[#b9affa]/10">
                            <svg class="w-7 h-7 text-[#98b5fb]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7v10c0 2 1.5 4 4 4h8c2.5 0 4-2 4-4V7c0-2-1.5-4-4-4H8c-2.5 0-4 2-4 4z"></path><path d="M8 3v4h8V3"></path><path d="M12 14v4m-3-2h6"></path></svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800">Integração API poderosa</h3>
                    </div>
                    <p class="text-gray-500 mb-4">Conecte Authics a qualquer sistema: ERPs, CRMs, gateways de pagamento, apps web e IoT.</p>
                    <ul class="space-y-2 mb-5">
                        <li class="flex items-center gap-2 text-gray-600"><svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Gerenciamento de usuários e perfis</li>
                        <li class="flex items-center gap-2 text-gray-600"><svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Autenticação 2FA, SSO e MFA adaptativa</li>
                        <li class="flex items-center gap-2 text-gray-600"><svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Logs de auditoria e analytics de segurança</li>
                    </ul>
                    <div class="bg-gray-50 rounded-xl p-3 text-xs font-mono text-gray-700 border border-gray-100">curl -X POST https://api.authics.com/v2/verify -H "Authorization: Bearer $KEY"</div>
                </div>

                <div id="mobile" class="bg-white rounded-2xl border border-gray-100 p-6 md:p-8 shadow-sm card-hover scroll-mt-24">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="p-2 rounded-xl bg-gradient-to-r from-[#98b5fb]/10 to-[#b9affa]/10">
                            <svg class="w-7 h-7 text-[#b9affa]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800">App Mobile nativo</h3>
                    </div>
                    <p class="text-gray-500 mb-4">Autentique-se com conforto e agilidade. Gere tokens OTP, login com biometria (FaceID/TouchID) e sincronize múltiplas contas.</p>
                    <div class="flex gap-4 mt-3 flex-wrap">
                        <div class="flex items-center gap-2 bg-gray-50 rounded-full px-4 py-2 border border-gray-100"><svg class="w-5 h-5 text-gray-700" viewBox="0 0 24 24" fill="currentColor"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.02.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/></svg><span>App Store</span></div>
                        <div class="flex items-center gap-2 bg-gray-50 rounded-full px-4 py-2 border border-gray-100"><svg class="w-5 h-5 text-gray-700" viewBox="0 0 24 24" fill="currentColor"><path d="M3.609 1.814L13.792 12 3.609 22.186c-.31-.31-.609-.781-.609-1.3V3.114c0-.519.299-.99.609-1.3zM14.5 12.707l4.293-4.293-7.5-4.5-1.5 1.5 4.707 4.707zM9.793 7.207L5.5 11.5l4.293 4.293 1.5-1.5-3.793-3.793 3.793-3.793z"/></svg><span>Google Play</span></div>
                    </div>
                </div>
            </div>


            <div id="trust" class="bg-gray-50 rounded-2xl p-8 text-center border border-gray-100 scroll-mt-24">
                <span class="text-sm font-semibold text-[#98b5fb] bg-white px-4 py-1 rounded-full">+10.000 empresas confiam</span>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-5 mt-8">
                    <div><div class="text-3xl font-bold text-gray-900">99,9%</div><p class="text-gray-500 text-sm">Uptime garantido</p></div>
                    <div><div class="text-3xl font-bold text-gray-900">5M+</div><p class="text-gray-500 text-sm">Autenticações/mês</p></div>
                    <div><div class="text-3xl font-bold text-gray-900">ISO 27K</div><p class="text-gray-500 text-sm">Certificação</p></div>
                    <div><div class="text-3xl font-bold text-gray-900">24/7</div><p class="text-gray-500 text-sm">Suporte especializado</p></div>
                </div>
            </div>
        </main>

        <livewire:components.ui.footer />
    </div>

    <x-slot:scripts>
        <script>
            function authicsApp() {
                return {
                    currentCode: '000000',
                    timerSeconds: 30,
                    intervalSeconds: 30,
                    timerOffset: 0,
                    timerInterval: null,
                    init() {
                        this.generateCode();
                        this.startTimer();
                    },
                    generateCode() {
                        const random = Math.floor(100000 + Math.random() * 900000);
                        this.currentCode = random.toString();
                    },
                    refreshCode() {
                        this.generateCode();
                        if (this.timerInterval) clearInterval(this.timerInterval);
                        this.timerSeconds = this.intervalSeconds;
                        this.updateTimerOffset();
                        this.startTimer();
                    },
                    startTimer() {
                        this.timerInterval = setInterval(() => {
                            if (this.timerSeconds > 0) {
                                this.timerSeconds--;
                                this.updateTimerOffset();
                            }
                            if (this.timerSeconds === 0) {
                                clearInterval(this.timerInterval);
                                this.generateCode();
                                this.timerSeconds = this.intervalSeconds;
                                this.updateTimerOffset();
                                this.startTimer();
                            }
                        }, 1000);
                    },
                    updateTimerOffset() {
                        const circumference = 2 * Math.PI * 45; // raio 45
                        const progress = this.timerSeconds / this.intervalSeconds;
                        this.timerOffset = circumference * (1 - progress);
                    }
                }
            }

            function featuresData() {
                return {
                    features: [
                        { icon: '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6-4h12a2 2 0 002-2v-4a2 2 0 00-2-2H6a2 2 0 00-2 2v4a2 2 0 002 2zm10-10V5a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"></path></svg>', title: 'Autenticação Multifator (MFA)', desc: 'Suporte a TOTP, biometria, push notifications — adicione camadas extras de proteção.' },
                        { icon: '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>', title: 'API-first & SDKs', desc: 'REST API poderosa com tokens JWT, OAuth2, webhooks. Integre em minutos com qualquer linguagem.' },
                        { icon: '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>', title: 'App Mobile nativo', desc: 'Disponível para iOS e Android com autenticação biométrica, geração de códigos offline e sincronização segura.' },
                        { icon: '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>', title: 'Criptografia end-to-end', desc: 'Dados sensíveis protegidos com AES-256 e chaves efêmeras. Seus segredos, só você decifra.' }
                    ]
                };
            }
        </script>
    </x-slot:scripts>
</x-guest-layout>
