@php
    $forgotPasswordUrl = \Illuminate\Support\Facades\Route::has('password.request')
        ? route('password.request')
        : null;
    $registrationUrl = \Illuminate\Support\Facades\Route::has('registration.index')
        ? route('registration.index')
        : null;
@endphp

<style>
    .agma-ai-scene {
        perspective: 900px;
    }

    .agma-ai-rig {
        transform-style: preserve-3d;
        transition: transform 0.14s ease-out;
        will-change: transform;
    }

    @keyframes agma-float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-7px); }
    }

    @keyframes agma-shadow {
        0%, 100% { transform: scale(1); opacity: 0.22; }
        50% { transform: scale(0.84); opacity: 0.12; }
    }

    @keyframes agma-wave {
        0%, 100% { transform: rotate(0deg) translateZ(10px); }
        25% { transform: rotate(-28deg) translateZ(12px); }
        50% { transform: rotate(12deg) translateZ(10px); }
        75% { transform: rotate(-24deg) translateZ(12px); }
    }

    @keyframes agma-bounce {
        0%, 100% { transform: scale(1) translateY(0); }
        35% { transform: scale(1.06, 0.94) translateY(4px); }
        65% { transform: scale(0.96, 1.05) translateY(-10px); }
    }

    @keyframes agma-spin-ring {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .agma-float {
        animation: agma-float 3.4s ease-in-out infinite;
    }

    .agma-shadow-pulse {
        animation: agma-shadow 3.4s ease-in-out infinite;
    }

    .agma-waving {
        transform-origin: bottom center;
        animation: agma-wave 0.9s ease-in-out 2;
    }

    .agma-bounce {
        animation: agma-bounce 0.55s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .agma-ring-spin {
        animation: agma-spin-ring 1.1s linear infinite;
    }

    .agma-body-3d {
        background: radial-gradient(circle at 30% 24%, #FFFFFF 0%, #F1F5FF 48%, #D7E3FC 100%);
        box-shadow:
            inset -6px -10px 18px rgba(26, 115, 232, 0.16),
            inset 6px 6px 14px rgba(255, 255, 255, 0.95),
            0 12px 24px rgba(26, 115, 232, 0.18),
            0 3px 6px rgba(32, 33, 36, 0.10);
    }

    .agma-visor-3d {
        background: radial-gradient(circle at 35% 28%, #2F3E56 0%, #172030 62%, #0D1420 100%);
        box-shadow:
            inset 0 2px 6px rgba(255, 255, 255, 0.18),
            inset 0 -4px 8px rgba(0, 0, 0, 0.55),
            0 4px 10px rgba(26, 115, 232, 0.22);
    }

    .agma-torso-3d {
        background: linear-gradient(155deg, #FFFFFF 0%, #E8F0FE 58%, #C9DCFC 100%);
        box-shadow:
            inset -4px -6px 12px rgba(26, 115, 232, 0.18),
            inset 4px 4px 10px rgba(255, 255, 255, 0.9),
            0 10px 20px rgba(26, 115, 232, 0.14);
    }

    .agma-arm-3d {
        background: linear-gradient(145deg, #FFFFFF 0%, #D2E3FC 100%);
        box-shadow:
            inset -2px -3px 6px rgba(26, 115, 232, 0.2),
            0 4px 8px rgba(32, 33, 36, 0.12);
    }

    .agma-eye-glow {
        box-shadow: 0 0 8px rgba(138, 180, 248, 0.95), 0 0 14px rgba(66, 133, 244, 0.65);
    }
</style>

<div
    x-data="{
        open: false,
        showBubble: true,
        waving: false,
        bouncing: false,
        blinking: false,
        thinking: false,
        passwordFocused: false,
        tiltX: 0,
        tiltY: 0,
        eyeX: 0,
        eyeY: 0,
        input: '',
        forgotUrl: @js($forgotPasswordUrl),
        registrationUrl: @js($registrationUrl),
        messages: [
            {
                from: 'bot',
                text: 'Hi! I\'m AGMA Assist. Need help signing in, resetting your password, or registering an account?',
                link: null
            }
        ],
        quickPrompts: [
            'Can\'t sign in?',
            'Forgot password?',
            'Account disabled?',
            'Member registration'
        ],
        init() {
            // Natural blinking loop
            setInterval(() => {
                if (!this.passwordFocused && Math.random() > 0.35) {
                    this.blinking = true;
                    setTimeout(() => { this.blinking = false; }, 160);
                }
            }, 3400);

            // Friendly initial wave shortly after load
            setTimeout(() => {
                this.triggerWave();
            }, 900);

            // Hide eyes shyly when user focuses password field
            const pw = document.getElementById('password');
            if (pw) {
                pw.addEventListener('focus', () => { this.passwordFocused = true; });
                pw.addEventListener('blur', () => { this.passwordFocused = false; });
            }

            const email = document.getElementById('email');
            if (email) {
                email.addEventListener('input', () => {
                    this.tiltY = 6;
                    this.eyeX = 3;
                });
            }
        },
        handleMove(event) {
            const rig = this.$refs.botStage;
            if (!rig) return;
            const rect = rig.getBoundingClientRect();
            const cx = rect.left + rect.width / 2;
            const cy = rect.top + rect.height / 2;
            const dx = (event.clientX - cx) / Math.max(window.innerWidth / 2, 1);
            const dy = (event.clientY - cy) / Math.max(window.innerHeight / 2, 1);
            const clamp = (v, min, max) => Math.max(min, Math.min(max, v));
            this.tiltY = clamp(dx * 24, -18, 18);
            this.tiltX = clamp(-dy * 18, -14, 14);
            this.eyeX = clamp(dx * 8, -4.5, 4.5);
            this.eyeY = clamp(dy * 6, -3.5, 3.5);
        },
        triggerWave() {
            this.waving = false;
            requestAnimationFrame(() => {
                this.waving = true;
                setTimeout(() => { this.waving = false; }, 1900);
            });
        },
        triggerBounce() {
            this.bouncing = false;
            requestAnimationFrame(() => {
                this.bouncing = true;
                setTimeout(() => { this.bouncing = false; }, 600);
            });
        },
        toggleChat() {
            this.open = !this.open;
            this.showBubble = false;
            this.triggerBounce();
            if (this.open) {
                this.triggerWave();
                this.$nextTick(() => this.scrollBottom());
            }
        },
        scrollBottom() {
            const list = this.$refs.chatList;
            if (list) list.scrollTop = list.scrollHeight;
        },
        sendPrompt(text) {
            this.input = text;
            this.sendMessage();
        },
        sendMessage() {
            const clean = this.input.trim();
            if (!clean || this.thinking) return;

            this.messages.push({ from: 'user', text: clean, link: null });
            this.input = '';
            this.thinking = true;
            this.triggerBounce();
            this.$nextTick(() => this.scrollBottom());

            const reply = this.buildReply(clean);
            setTimeout(() => {
                this.thinking = false;
                this.messages.push({ from: 'bot', text: reply.text, link: reply.link });
                this.triggerWave();
                this.$nextTick(() => this.scrollBottom());
            }, 520);
        },
        buildReply(query) {
            const q = query.toLowerCase();

            if (q.includes('forgot') || q.includes('reset') || q.includes('password')) {
                return {
                    text: 'You can submit a password change request directly to the administrators. Once approved, they will update your password for you.',
                    link: this.forgotUrl ? { label: 'Request password reset', url: this.forgotUrl } : null
                };
            }

            if (q.includes('disable') || q.includes('remove') || q.includes('block') || q.includes('restrict')) {
                return {
                    text: 'Only active accounts can sign in. If your account is disabled or removed, please contact your AGMA One administrator to restore access.',
                    link: null
                };
            }

            if (q.includes('register') || q.includes('member') || q.includes('qr') || q.includes('pass')) {
                return {
                    text: 'Member-consumers can register online for the Annual General Meeting and download their QR member pass on the registration portal.',
                    link: this.registrationUrl ? { label: 'Open Member Registration', url: this.registrationUrl } : null
                };
            }

            if (q.includes('access') || q.includes('permission') || q.includes('403') || q.includes('page')) {
                return {
                    text: 'Page access is assigned by your administrator. Only Admin accounts can access all pages. Contact an admin if you need access to a specific module.',
                    link: null
                };
            }

            if (q.includes('scanner') || q.includes('phone') || q.includes('app')) {
                return {
                    text: 'Scanner staff accounts are managed separately inside the Scanner Users page using a username and password — this login screen is for email-based console accounts.',
                    link: null
                };
            }

            if (q.includes('sign in') || q.includes('login') || q.includes('can\'t') || q.includes('error') || q.includes('email')) {
                return {
                    text: 'Make sure you\'re entering your registered email address and password, and that your account status is Active. If you forgot your password, submit a reset request below.',
                    link: this.forgotUrl ? { label: 'Forgot password?', url: this.forgotUrl } : null
                };
            }

            if (q.includes('hi') || q.includes('hello') || q.includes('hey')) {
                return {
                    text: 'Hello! I\'m here to help you sign in, request a password reset, or find the member registration portal. What can I help you with?',
                    link: null
                };
            }

            return {
                text: 'I can help with signing in, password reset requests, disabled accounts, page permissions, or online member registration. Try one of the quick options below or ask your administrator for account-specific help.',
                link: this.forgotUrl ? { label: 'Request password reset', url: this.forgotUrl } : null
            };
        }
    }"
    @mousemove.window="handleMove($event)"
    class="pointer-events-none fixed bottom-3 right-4 z-40 flex flex-col items-end sm:bottom-4 sm:right-6"
>

    {{-- INTERACTIVE CHAT PANEL --}}
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-3 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-3 scale-95"
        class="pointer-events-auto mb-2 flex w-[320px] max-w-[calc(100vw-2rem)] flex-col overflow-hidden rounded-3xl border border-[#DADCE0] bg-white shadow-xl sm:w-[340px]"
        role="dialog"
        aria-label="AGMA Assist AI Support"
    >
        {{-- CHAT HEADER --}}
        <div class="flex items-center justify-between border-b border-[#E8EAED] bg-[#F8F9FA] px-4 py-3">
            <div class="flex items-center gap-2.5">
                <div class="relative flex h-8 w-8 items-center justify-center rounded-full bg-[#E8F0FE]">
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" aria-hidden="true">
                        <rect x="3" y="3" width="8" height="8" rx="2.5" fill="#4285F4"/>
                        <rect x="13" y="3" width="8" height="8" rx="2.5" fill="#34A853"/>
                        <rect x="3" y="13" width="8" height="8" rx="2.5" fill="#FBBC04"/>
                        <rect x="13" y="13" width="8" height="8" rx="2.5" fill="#EA4335"/>
                    </svg>
                    <span class="absolute -bottom-0.5 -right-0.5 h-2.5 w-2.5 rounded-full border-2 border-white bg-[#1E8E3E]"></span>
                </div>
                <div>
                    <p class="text-sm font-medium leading-tight text-[#202124]">AGMA Assist</p>
                    <p class="text-[11px] text-[#5F6368]" x-text="thinking ? 'Thinking...' : 'AI sign-in support'"></p>
                </div>
            </div>

            <button
                type="button"
                @click="open = false"
                aria-label="Close support chat"
                class="flex h-8 w-8 items-center justify-center rounded-full text-[#5F6368] transition hover:bg-[#E8EAED]"
            >
                <x-lucide-x class="h-4 w-4" />
            </button>
        </div>

        {{-- MESSAGES --}}
        <div
            x-ref="chatList"
            class="flex max-h-[260px] flex-col gap-2.5 overflow-y-auto bg-white p-4 text-xs leading-relaxed"
        >
            <template x-for="(msg, index) in messages" :key="index">
                <div :class="msg.from === 'user' ? 'flex justify-end' : 'flex justify-start'">
                    <div
                        :class="msg.from === 'user'
                            ? 'max-w-[85%] rounded-2xl rounded-br-sm bg-[#1A73E8] px-3.5 py-2 text-white'
                            : 'max-w-[88%] rounded-2xl rounded-bl-sm bg-[#F1F3F4] px-3.5 py-2 text-[#202124]'"
                    >
                        <p x-text="msg.text"></p>
                        <template x-if="msg.link">
                            <a
                                :href="msg.link.url"
                                class="mt-2 inline-flex items-center gap-1 rounded-full bg-white px-3 py-1 text-[11px] font-medium text-[#1A73E8] shadow-sm transition hover:bg-[#E8F0FE]"
                            >
                                <span x-text="msg.link.label"></span>
                                <x-lucide-arrow-right class="h-3 w-3" />
                            </a>
                        </template>
                    </div>
                </div>
            </template>

            <div x-show="thinking" x-cloak class="flex justify-start">
                <div class="inline-flex items-center gap-1 rounded-2xl rounded-bl-sm bg-[#F1F3F4] px-3.5 py-2.5">
                    <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-[#4285F4]" style="animation-delay: 0ms"></span>
                    <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-[#EA4335]" style="animation-delay: 120ms"></span>
                    <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-[#34A853]" style="animation-delay: 240ms"></span>
                </div>
            </div>
        </div>

        {{-- QUICK PROMPTS --}}
        <div class="flex flex-wrap gap-1.5 border-t border-[#E8EAED] bg-[#F8F9FA] px-3.5 py-2.5">
            <template x-for="prompt in quickPrompts" :key="prompt">
                <button
                    type="button"
                    @click="sendPrompt(prompt)"
                    class="rounded-full border border-[#DADCE0] bg-white px-2.5 py-1 text-[11px] font-medium text-[#3C4043] transition hover:border-[#1A73E8] hover:bg-[#E8F0FE] hover:text-[#1967D2]"
                    x-text="prompt"
                ></button>
            </template>
        </div>

        {{-- INPUT --}}
        <form @submit.prevent="sendMessage()" class="flex items-center gap-2 border-t border-[#E8EAED] bg-white p-2.5">
            <input
                type="text"
                x-model="input"
                placeholder="Ask a question..."
                class="h-9 flex-1 rounded-full border border-[#DADCE0] bg-[#F8F9FA] px-3.5 text-xs text-[#202124] outline-none transition placeholder:text-[#80868B] focus:border-[#1A73E8] focus:bg-white focus:ring-2 focus:ring-[#1A73E8]/20"
            >
            <button
                type="submit"
                aria-label="Send message"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#1A73E8] text-white transition hover:bg-[#1557B0]"
            >
                <x-lucide-send class="h-3.5 w-3.5" />
            </button>
        </form>
    </div>

    {{-- SPEECH BUBBLE PROMPT --}}
    <button
        type="button"
        x-show="showBubble && !open"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2 scale-90"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        @click="toggleChat()"
        class="pointer-events-auto relative mb-1 mr-4 rounded-2xl border border-[#DADCE0] bg-white px-3 py-1.5 text-xs font-medium text-[#202124] shadow-md transition hover:border-[#1A73E8] hover:text-[#1A73E8]"
    >
        <span x-text="passwordFocused ? 'I won\'t peek! 🙈' : 'Need help signing in?'"></span>
        <span class="absolute -bottom-1.5 right-6 h-3 w-3 rotate-45 border-b border-r border-[#DADCE0] bg-white"></span>
    </button>

    {{-- 3D INTERACTIVE AI BOT (~2 INCHES / 192px TALL) --}}
    <button
        type="button"
        x-ref="botStage"
        @click="toggleChat()"
        @mouseenter="triggerWave(); showBubble = !open"
        :aria-label="open ? 'Minimize AGMA Assist' : 'Open AGMA Assist AI support'"
        class="agma-ai-scene pointer-events-auto group relative flex h-[192px] w-[164px] cursor-pointer items-center justify-center rounded-full focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A73E8]/40"
        title="Click to chat with AGMA Assist"
    >
        {{-- Floor Shadow --}}
        <div class="agma-shadow-pulse pointer-events-none absolute bottom-2 h-4 w-24 rounded-full bg-[#1A73E8] blur-md"></div>

        {{-- Floating wrapper --}}
        <div :class="{ 'agma-bounce': bouncing }" class="agma-float relative flex h-[176px] w-[144px] items-center justify-center">
            {{-- 3D Rig tracking mouse --}}
            <div
                class="agma-ai-rig relative flex h-full w-full flex-col items-center justify-center"
                :style="`transform: rotateX(${tiltX}deg) rotateY(${tiltY}deg);`"
            >
                {{-- ANTENNA --}}
                <div class="relative z-10 flex flex-col items-center" style="transform: translateZ(14px);">
                    <div
                        :class="thinking ? 'agma-ring-spin' : ''"
                        class="flex h-4 w-4 items-center justify-center rounded-full shadow-md"
                        style="background: conic-gradient(#4285F4, #34A853, #FBBC04, #EA4335, #4285F4);"
                    >
                        <div class="h-1.5 w-1.5 rounded-full bg-white"></div>
                    </div>
                    <div class="h-3 w-1 rounded-full bg-gradient-to-b from-[#9AA0A6] to-[#D2E3FC]"></div>
                </div>

                {{-- 3D HEAD --}}
                <div class="agma-body-3d relative z-20 flex h-[78px] w-[108px] items-center justify-center rounded-[34px] border border-white/80" style="transform: translateZ(20px);">
                    {{-- Left & Right 3D Ear Pods --}}
                    <div class="absolute -left-2.5 h-8 w-4 rounded-l-full bg-gradient-to-b from-[#4285F4] to-[#1967D2] shadow-md" style="transform: translateZ(-4px);"></div>
                    <div class="absolute -right-2.5 h-8 w-4 rounded-r-full bg-gradient-to-b from-[#34A853] to-[#188038] shadow-md" style="transform: translateZ(-4px);"></div>

                    {{-- Glass visor face --}}
                    <div class="agma-visor-3d relative flex h-[48px] w-[82px] flex-col items-center justify-center overflow-hidden rounded-[22px] border border-white/15">
                        {{-- Glossy visor highlight --}}
                        <div class="pointer-events-none absolute left-2 right-2 top-1 h-2.5 rounded-full bg-gradient-to-b from-white/25 to-transparent"></div>

                        {{-- Eyes --}}
                        <div
                            class="flex items-center gap-5 transition-transform duration-75"
                            :style="`transform: translate(${eyeX}px, ${eyeY}px);`"
                        >
                            {{-- Left Eye --}}
                            <div
                                class="agma-eye-glow rounded-full bg-[#8AB4F8] transition-all duration-150"
                                :class="(blinking || passwordFocused) ? 'h-1 w-4 bg-[#FBBC04]' : 'h-4 w-3.5'"
                            ></div>
                            {{-- Right Eye --}}
                            <div
                                class="agma-eye-glow rounded-full bg-[#8AB4F8] transition-all duration-150"
                                :class="(blinking || passwordFocused) ? 'h-1 w-4 bg-[#FBBC04]' : 'h-4 w-3.5'"
                            ></div>
                        </div>

                        {{-- Cute glowing mouth --}}
                        <div
                            class="mt-1.5 rounded-b-full border-b-2 transition-all duration-150"
                            :class="thinking
                                ? 'h-1 w-4 border-[#FBBC04]'
                                : (passwordFocused ? 'h-1 w-3 border-[#EA4335]' : 'h-1.5 w-5 border-[#8AB4F8]')"
                        ></div>
                    </div>

                    {{-- Top specular reflection --}}
                    <div class="pointer-events-none absolute left-5 top-2 h-2.5 w-12 rounded-full bg-white/75 blur-[1px]"></div>
                </div>

                {{-- NECK RING --}}
                <div class="relative z-10 -mt-1 h-2.5 w-12 rounded-full bg-gradient-to-r from-[#4285F4] via-[#34A853] to-[#FBBC04] opacity-90 shadow-inner" style="transform: translateZ(8px);"></div>

                {{-- 3D TORSO + ARMS --}}
                <div class="relative z-10 -mt-1 flex items-start justify-center" style="transform: translateZ(10px);">
                    {{-- Left Arm --}}
                    <div
                        class="agma-arm-3d -mr-1.5 mt-2 h-11 w-4 rounded-full border border-white/80"
                        :style="passwordFocused ? 'transform: translate(18px, -28px) rotate(-135deg) translateZ(26px); transition: transform 0.25s ease;' : 'transform: rotate(16deg); transition: transform 0.25s ease;'"
                    ></div>

                    {{-- Body --}}
                    <div class="agma-torso-3d relative flex h-[54px] w-[72px] flex-col items-center justify-center rounded-b-[32px] rounded-t-[20px] border border-white/80">
                        {{-- Chest Core Emblem (4-color Google ring) --}}
                        <div
                            :class="thinking ? 'agma-ring-spin' : ''"
                            class="flex h-7 w-7 items-center justify-center rounded-full shadow-inner"
                            style="background: conic-gradient(#4285F4 0 90deg, #34A853 90deg 180deg, #FBBC04 180deg 270deg, #EA4335 270deg 360deg);"
                        >
                            <div class="flex h-4 w-4 items-center justify-center rounded-full bg-white text-[8px] font-bold text-[#1A73E8]">
                                A
                            </div>
                        </div>

                        <div class="mt-1.5 flex items-center gap-1">
                            <span class="h-1 w-1 rounded-full bg-[#4285F4]"></span>
                            <span class="h-1 w-1 rounded-full bg-[#EA4335]"></span>
                            <span class="h-1 w-1 rounded-full bg-[#FBBC04]"></span>
                            <span class="h-1 w-1 rounded-full bg-[#34A853]"></span>
                        </div>
                    </div>

                    {{-- Right Arm (Waves!) --}}
                    <div
                        class="agma-arm-3d -ml-1.5 mt-2 h-11 w-4 rounded-full border border-white/80"
                        :class="waving && !passwordFocused ? 'agma-waving' : ''"
                        :style="passwordFocused ? 'transform: translate(-18px, -28px) rotate(135deg) translateZ(26px); transition: transform 0.25s ease;' : 'transform: rotate(-16deg); transition: transform 0.25s ease;'"
                    ></div>
                </div>
            </div>
        </div>
    </button>

</div>
