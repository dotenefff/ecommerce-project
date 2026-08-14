<!-- SEO Meta Content -->
@push('meta')
    <meta
        name="description"
        content="@lang('shop::app.customers.signup-form.page-title')"
    />

    <meta
        name="keywords"
        content="@lang('shop::app.customers.signup-form.page-title')"
    />
@endPush

<!-- 
    ══════════════════════════════════════════════════════════════════
    KAWANSHOP-TSI — SIGN UP
    Theme: monochrome (black / zinc) base with a neon-green (#39FF14)
    accent. Header & footer are ENABLED (has-header / has-footer).

    FLOW
    ────
    Step 1: a single identifier field — Email (active) or WhatsApp
            Number (commented out below it, ready to uncomment) — plus
            a "Register with Gmail" button.
    Step 2: revealed via JS once the identifier is valid. Collects
            First Name, Last Name, the *complementary* contact field
            (Phone Number if Step 1 was Email — swap it for Email if
            you switch Step 1 to WhatsApp), Password, Confirm Password,
            a small Newsletter checkbox, then "Create Account".

    TO SWITCH STEP 1 FROM EMAIL TO WHATSAPP:
    1. Comment out the "OPTION A: Email" block below and uncomment
       "OPTION B: WhatsApp Number".
    2. In the <script> at the bottom, change IDENTIFIER_MODE to
       'whatsapp'.
    3. In Step 2, swap the "Phone Number" field block for the
       commented-out "Email" field block right below it.
    ══════════════════════════════════════════════════════════════════ -->


<x-shop::layouts
    :has-header="true"
    :has-feature="false"
    :has-footer="true"
>
    <!-- Page Title -->
    <x-slot:title>
        @lang('shop::app.customers.signup-form.page-title')
    </x-slot>

    @push('styles')
        <style>
            @keyframes suFadeSlide {
                from { opacity: 0; transform: translateX(16px); }
                to   { opacity: 1; transform: translateX(0); }
            }

            @keyframes suFadeSlideBack {
                from { opacity: 0; transform: translateX(-16px); }
                to   { opacity: 1; transform: translateX(0); }
            }

            .su-anim-in  { animation: suFadeSlide .3s ease both; }
            .su-anim-back { animation: suFadeSlideBack .3s ease both; }
        </style>
    @endpush

    <div class="container mx-auto mb-16 mt-10 max-1180:px-5 max-md:mt-6">

        {!! view_render_event('bagisto.shop.customers.sign-up.logo.before') !!}

        <div class="mx-auto grid w-full max-w-[1100px] grid-cols-2 overflow-hidden rounded-2xl border border-[#1c1c1c] bg-[#0b0b0b] shadow-[0_0_60px_-20px_rgba(57,255,20,0.18)] max-md:grid-cols-1">

            {{-- ══════════════════════════════════════
                 LEFT — Brand / hero image + tagline
            ══════════════════════════════════════ --}}
            <div class="relative flex flex-col items-center justify-center gap-8 overflow-hidden bg-gradient-to-b from-[#111111] to-[#050505] p-12 max-lg:p-8 max-md:hidden">
                <!-- Decorative glows -->
                <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-[#39FF14]/10 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-[#39FF14]/5 blur-3xl"></div>

                {{--
                    Hero image — replace the asset path below with a real
                    photo (tennis racket / player). Suggested size:
                    ~800x800px. If the file is missing, onerror just hides
                    the broken image and the glows/tagline still look fine.
                --}}
                <div class="relative z-10 w-full max-w-[300px]">
                    <img
                        src="{{ asset('images/f1.jpg') }}"
                        alt="Kawanshop-TSI"
                        class="aspect-square w-full rounded-3xl border border-[#39FF14]/20 object-cover shadow-[0_0_50px_-10px_rgba(57,255,20,0.35)]"
                        onerror="this.style.display='none'"
                    >
                </div>

                <div class="relative z-10 text-center">
                    <p class="text-2xl font-extrabold tracking-wide text-white">
                        Kawan<span class="text-[#39FF14]">shop</span>-TSI
                    </p>

                    <p class="mt-2 text-sm text-zinc-500">
                        Gear up. Play bold. Own the court.
                    </p>
                </div>
            </div>

            {{-- ══════════════════════════════════════
                 RIGHT — Register form (2-step)
            ══════════════════════════════════════ --}}
            <div class="flex flex-col justify-center p-10 max-md:p-6 max-sm:p-5">
                <div class="mx-auto w-full max-w-[420px]" id="su-app">

                    {{-- Step indicator --}}
                    <div class="mb-8 flex items-center gap-0">
                        <div
                            id="su-pip-1"
                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border-2 border-[#39FF14] bg-[#39FF14]/10 text-xs font-bold text-[#39FF14] transition-colors"
                        >1</div>

                        <div id="su-line-1" class="h-0.5 flex-1 bg-[#242424] transition-colors"></div>

                        <div
                            id="su-pip-2"
                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border-2 border-[#2a2a2a] text-xs font-bold text-zinc-600 transition-colors"
                        >2</div>
                    </div>

                    {{-- ════════════════════════════
                         STEP 1 — Identifier
                    ════════════════════════════ --}}
                    <div id="su-step-1">
                        <h1 class="font-dmserif text-3xl text-white max-sm:text-2xl">
                            @lang('shop::app.customers.signup-form.page-title')
                        </h1>

                        <p class="mt-3 text-sm text-zinc-500">
                            @lang('shop::app.customers.signup-form.form-signup-text')
                        </p>

                        <div class="mt-8">

                            {{-- OPTION A: Email (ACTIVE) --}}
                            <div>
                                <label class="mb-2 block text-sm font-medium text-zinc-300" for="su-identifier-input">
                                    @lang('shop::app.customers.signup-form.email') <span class="text-[#39FF14]">*</span>
                                </label>

                                <input
                                    type="email"
                                    id="su-identifier-input"
                                    class="w-full rounded-xl border border-[#2a2a2a] bg-[#141414] px-5 py-3.5 text-sm text-white outline-none transition placeholder:text-zinc-500 focus:border-[#39FF14] focus:ring-2 focus:ring-[#39FF14]/25"
                                    placeholder="email@example.com"
                                    autocomplete="email"
                                >

                                <span id="su-identifier-error" class="mt-2 hidden text-xs text-red-400">
                                    Please enter a valid email address.
                                </span>
                            </div>

                            {{-- OPTION B: WhatsApp Number (uncomment to use instead of Email —
                                 and remember to also flip IDENTIFIER_MODE in the script below)

                            <div>
                                <label class="mb-2 block text-sm font-medium text-zinc-300" for="su-identifier-input">
                                    WhatsApp Number <span class="text-[#39FF14]">*</span>
                                </label>

                                <input
                                    type="tel"
                                    id="su-identifier-input"
                                    class="w-full rounded-xl border border-[#2a2a2a] bg-[#141414] px-5 py-3.5 text-sm text-white outline-none transition placeholder:text-zinc-500 focus:border-[#39FF14] focus:ring-2 focus:ring-[#39FF14]/25"
                                    placeholder="+62 812-3456-7890"
                                    autocomplete="tel"
                                >

                                <span id="su-identifier-error" class="mt-2 hidden text-xs text-red-400">
                                    Please enter a valid WhatsApp number.
                                </span>
                            </div>
                            --}}

                            <button
                                type="button"
                                id="su-continue-btn"
                                class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-[#39FF14] px-6 py-3.5 text-sm font-bold text-black transition hover:bg-[#5dff3d] hover:shadow-[0_0_25px_-2px_rgba(57,255,20,0.55)] active:scale-[0.98]"
                            >
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                    <polyline points="22,6 12,12 2,6"/>
                                </svg>
                                <span id="su-continue-label">Register with Email</span>
                                {{-- If using WhatsApp instead, change the label above to "Register with Phone Number" --}}
                            </button>

                            <div class="my-6 flex items-center gap-4">
                                <span class="h-px flex-1 bg-[#242424]"></span>
                                <span class="text-xs font-semibold uppercase tracking-widest text-zinc-600">or</span>
                                <span class="h-px flex-1 bg-[#242424]"></span>
                            </div>

                            {{-- Register with Gmail --}}
                            @if (core()->getConfigData('customer.settings.social_login.enable_google'))
                                <a
                                    href="{{ route('customer.social-login.index', 'google') }}"
                                    class="flex w-full items-center justify-center gap-3 rounded-xl border border-[#2a2a2a] bg-[#141414] px-6 py-3.5 text-sm font-semibold text-white transition hover:border-[#39FF14]/60 hover:bg-[#181818]"
                                >
                                    <svg width="18" height="18" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                                    </svg>
                                    Register with Gmail
                                </a>
                            @endif
                        </div>

                        <p class="mt-8 text-center text-sm text-zinc-500">
                            @lang('shop::app.customers.signup-form.account-exists')

                            <a class="font-semibold text-[#39FF14] hover:underline" href="{{ route('shop.customer.session.index') }}">
                                @lang('shop::app.customers.signup-form.sign-in-button')
                            </a>
                        </p>
                    </div>

                    {{-- ════════════════════════════
                         STEP 2 — Full registration
                    ════════════════════════════ --}}
                    <div id="su-step-2" class="hidden">
                        <button
                            type="button"
                            id="su-back-btn"
                            class="mb-6 inline-flex items-center gap-1.5 text-sm font-semibold text-[#39FF14] transition hover:opacity-75"
                        >
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 12H5M12 5l-7 7 7 7"/>
                            </svg>
                            Back
                        </button>

                        <h1 class="font-dmserif text-3xl text-white max-sm:text-2xl">
                            Almost there
                        </h1>

                        <div class="mb-8 mt-3 inline-flex items-center gap-2 rounded-full border border-[#242424] bg-[#141414] px-4 py-1.5">
                            <span class="h-2 w-2 shrink-0 rounded-full bg-[#39FF14]"></span>
                            <span id="su-identifier-display" class="text-sm text-zinc-300"></span>
                        </div>

                        {!! view_render_event('bagisto.shop.customers.signup_form_controls.before') !!}

                        <x-shop::form :action="route('shop.customers.register.store')">

                            {{-- Carries the value captured in Step 1. If Step 1 is set to
                                 WhatsApp, change name="email" to name="whatsapp_number". --}}
                            <input type="hidden" name="email" id="su-identifier-hidden" />

                            <!-- Name row -->
                            <div class="grid grid-cols-2 gap-4 max-sm:grid-cols-1">
                                <x-shop::form.control-group>
                                    <x-shop::form.control-group.label class="required !text-zinc-300">
                                        @lang('shop::app.customers.signup-form.first-name')
                                    </x-shop::form.control-group.label>

                                    <x-shop::form.control-group.control
                                        type="text"
                                        class="!border-[#2a2a2a] !bg-[#141414] rounded-xl px-5 py-3.5 !text-white placeholder:!text-zinc-500 focus:!border-[#39FF14]"
                                        name="first_name"
                                        rules="required"
                                        :value="old('first_name')"
                                        :label="trans('shop::app.customers.signup-form.first-name')"
                                        :placeholder="trans('shop::app.customers.signup-form.first-name')"
                                        :aria-label="trans('shop::app.customers.signup-form.first-name')"
                                        aria-required="true"
                                    />

                                    <x-shop::form.control-group.error control-name="first_name" />
                                </x-shop::form.control-group>

                                <x-shop::form.control-group>
                                    <x-shop::form.control-group.label class="required !text-zinc-300">
                                        @lang('shop::app.customers.signup-form.last-name')
                                    </x-shop::form.control-group.label>

                                    <x-shop::form.control-group.control
                                        type="text"
                                        class="!border-[#2a2a2a] !bg-[#141414] rounded-xl px-5 py-3.5 !text-white placeholder:!text-zinc-500 focus:!border-[#39FF14]"
                                        name="last_name"
                                        rules="required"
                                        :value="old('last_name')"
                                        :label="trans('shop::app.customers.signup-form.last-name')"
                                        :placeholder="trans('shop::app.customers.signup-form.last-name')"
                                        :aria-label="trans('shop::app.customers.signup-form.last-name')"
                                        aria-required="true"
                                    />

                                    <x-shop::form.control-group.error control-name="last_name" />
                                </x-shop::form.control-group>
                            </div>

                            {!! view_render_event('bagisto.shop.customers.signup_form.first_name.after') !!}
                            {!! view_render_event('bagisto.shop.customers.signup_form.last_name.after') !!}

                            {{-- Complementary field — Phone Number, since Step 1 collects
                                 Email above. ACTIVE. --}}
                            <x-shop::form.control-group>
                                <x-shop::form.control-group.label class="!text-zinc-300">
                                    Phone Number
                                </x-shop::form.control-group.label>

                                <x-shop::form.control-group.control
                                    type="tel"
                                    class="!border-[#2a2a2a] !bg-[#141414] rounded-xl px-5 py-3.5 !text-white placeholder:!text-zinc-500 focus:!border-[#39FF14]"
                                    name="phone"
                                    :value="old('phone')"
                                    label="Phone Number"
                                    placeholder="+62 812-3456-7890"
                                    aria-label="Phone Number"
                                />

                                <x-shop::form.control-group.error control-name="phone" />
                            </x-shop::form.control-group>

                            {{-- If Step 1 is switched to WhatsApp Number, swap the block
                                 above for this one instead, so Step 2 asks for Email:

                            <x-shop::form.control-group>
                                <x-shop::form.control-group.label class="required !text-zinc-300">
                                    @lang('shop::app.customers.signup-form.email')
                                </x-shop::form.control-group.label>

                                <x-shop::form.control-group.control
                                    type="email"
                                    class="!border-[#2a2a2a] !bg-[#141414] rounded-xl px-5 py-3.5 !text-white placeholder:!text-zinc-500 focus:!border-[#39FF14]"
                                    name="email"
                                    rules="required|email"
                                    :value="old('email')"
                                    :label="trans('shop::app.customers.signup-form.email')"
                                    placeholder="email@example.com"
                                    :aria-label="trans('shop::app.customers.signup-form.email')"
                                    aria-required="true"
                                />

                                <x-shop::form.control-group.error control-name="email" />
                            </x-shop::form.control-group>
                            --}}

                            {!! view_render_event('bagisto.shop.customers.signup_form.email.after') !!}

                            <!-- Password -->
                            <x-shop::form.control-group>
                                <x-shop::form.control-group.label class="required !text-zinc-300">
                                    @lang('shop::app.customers.signup-form.password')
                                </x-shop::form.control-group.label>

                                <x-shop::form.control-group.control
                                    type="password"
                                    class="!border-[#2a2a2a] !bg-[#141414] rounded-xl px-5 py-3.5 !text-white placeholder:!text-zinc-500 focus:!border-[#39FF14]"
                                    name="password"
                                    rules="required|min:6"
                                    :value="old('password')"
                                    :label="trans('shop::app.customers.signup-form.password')"
                                    :placeholder="trans('shop::app.customers.signup-form.password')"
                                    ref="password"
                                    :aria-label="trans('shop::app.customers.signup-form.password')"
                                    aria-required="true"
                                />

                                <x-shop::form.control-group.error control-name="password" />
                            </x-shop::form.control-group>

                            {!! view_render_event('bagisto.shop.customers.signup_form.password.after') !!}

                            <!-- Confirm Password -->
                            <x-shop::form.control-group>
                                <x-shop::form.control-group.label class="!text-zinc-300">
                                    @lang('shop::app.customers.signup-form.confirm-pass')
                                </x-shop::form.control-group.label>

                                <x-shop::form.control-group.control
                                    type="password"
                                    class="!border-[#2a2a2a] !bg-[#141414] rounded-xl px-5 py-3.5 !text-white placeholder:!text-zinc-500 focus:!border-[#39FF14]"
                                    name="password_confirmation"
                                    rules="confirmed:@password"
                                    value=""
                                    :label="trans('shop::app.customers.signup-form.password')"
                                    :placeholder="trans('shop::app.customers.signup-form.confirm-pass')"
                                    :aria-label="trans('shop::app.customers.signup-form.confirm-pass')"
                                    aria-required="true"
                                />

                                <x-shop::form.control-group.error control-name="password_confirmation" />
                            </x-shop::form.control-group>

                            {!! view_render_event('bagisto.shop.customers.signup_form.password_confirmation.after') !!}

                            <!-- Captcha -->
                            @if (core()->getConfigData('customer.captcha.credentials.status'))
                                <x-shop::form.control-group>
                                    {!! \Webkul\Customer\Facades\Captcha::render() !!}

                                    <x-shop::form.control-group.error control-name="recaptcha_token" />
                                </x-shop::form.control-group>
                            @endif

                            <!-- Newsletter (small) -->
                            @if (core()->getConfigData('customer.settings.create_new_account_options.news_letter'))
                                <div class="mb-4 flex select-none items-center gap-2">
                                    <input
                                        type="checkbox"
                                        name="is_subscribed"
                                        id="is-subscribed"
                                        class="h-3.5 w-3.5 shrink-0 cursor-pointer accent-[#39FF14]"
                                    />

                                    <label
                                        class="cursor-pointer select-none text-xs text-zinc-500"
                                        for="is-subscribed"
                                    >
                                        @lang('shop::app.customers.signup-form.subscribe-to-newsletter')
                                    </label>
                                </div>
                            @endif

                            {!! view_render_event('bagisto.shop.customers.signup_form.newsletter_subscription.after') !!}

                            <!-- GDPR Agreement -->
                            @if(
                                core()->getConfigData('general.gdpr.settings.enabled')
                                && core()->getConfigData('general.gdpr.agreement.enabled')
                            )
                                <div class="mb-2 flex select-none items-center gap-2">
                                    <x-shop::form.control-group.control
                                        type="checkbox"
                                        name="agreement"
                                        id="agreement"
                                        value="0"
                                        rules="required"
                                        for="agreement"
                                        class="accent-[#39FF14]"
                                    />

                                    <label
                                        class="cursor-pointer select-none text-xs text-zinc-500"
                                        for="agreement"
                                        v-pre
                                    >
                                        {{ core()->getConfigData('general.gdpr.agreement.agreement_label') }}
                                    </label>

                                    @if (core()->getConfigData('general.gdpr.agreement.agreement_content'))
                                        <span
                                            class="cursor-pointer text-xs font-semibold text-[#39FF14]"
                                            @click="$refs.termsModal.open()"
                                        >
                                            @lang('shop::app.customers.signup-form.click-here')
                                        </span>
                                    @endif
                                </div>

                                <x-shop::form.control-group.error control-name="agreement" />
                            @endif

                            <button
                                type="submit"
                                class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl bg-[#39FF14] px-6 py-3.5 text-sm font-bold text-black transition hover:bg-[#5dff3d] hover:shadow-[0_0_25px_-2px_rgba(57,255,20,0.55)] active:scale-[0.98]"
                            >
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"/>
                                </svg>
                                @lang('shop::app.customers.signup-form.button-title')
                            </button>

                            {!! view_render_event('bagisto.shop.customers.signup_form_controls.after') !!}
                        </x-shop::form>
                    </div>

                </div>
            </div>
        </div>

        {!! view_render_event('bagisto.shop.customers.sign-up.logo.after') !!}

        <p class="mb-4 mt-8 text-center text-xs text-zinc-600">
            @lang('shop::app.customers.signup-form.footer', ['current_year'=> date('Y') ])
        </p>
    </div>

    @push('scripts')
        {!! \Webkul\Customer\Facades\Captcha::renderJS() !!}

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Must match whichever field is uncommented in Step 1 above.
                var IDENTIFIER_MODE = 'email'; // 'email' | 'whatsapp'

                var idInput   = document.getElementById('su-identifier-input');
                var idError   = document.getElementById('su-identifier-error');
                var contBtn   = document.getElementById('su-continue-btn');
                var backBtn   = document.getElementById('su-back-btn');
                var step1     = document.getElementById('su-step-1');
                var step2     = document.getElementById('su-step-2');
                var idHidden  = document.getElementById('su-identifier-hidden');
                var idDisplay = document.getElementById('su-identifier-display');
                var pip1      = document.getElementById('su-pip-1');
                var pip2      = document.getElementById('su-pip-2');
                var line1     = document.getElementById('su-line-1');

                function isValid(value) {
                    if (IDENTIFIER_MODE === 'whatsapp') {
                        return /^[0-9+\s-]{8,15}$/.test(value.trim());
                    }

                    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim());
                }

                function goToStep2() {
                    var val = idInput.value.trim();

                    if (! isValid(val)) {
                        idError.classList.remove('hidden');
                        idInput.classList.add('!border-red-500');
                        idInput.focus();
                        return;
                    }

                    idError.classList.add('hidden');
                    idInput.classList.remove('!border-red-500');

                    idHidden.value = val;
                    idDisplay.textContent = val;

                    step1.classList.add('hidden');
                    step2.classList.remove('hidden');
                    step2.classList.remove('su-anim-back');
                    step2.classList.add('su-anim-in');

                    pip1.classList.remove('border-[#39FF14]', 'bg-[#39FF14]/10', 'text-[#39FF14]');
                    pip1.classList.add('border-[#39FF14]', 'bg-[#39FF14]', 'text-black');
                    pip1.textContent = '✓';

                    line1.classList.remove('bg-[#242424]');
                    line1.classList.add('bg-[#39FF14]');

                    pip2.classList.remove('border-[#2a2a2a]', 'text-zinc-600');
                    pip2.classList.add('border-[#39FF14]', 'bg-[#39FF14]/10', 'text-[#39FF14]');
                }

                contBtn.addEventListener('click', goToStep2);

                idInput.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        goToStep2();
                    }
                });

                idInput.addEventListener('input', function () {
                    idError.classList.add('hidden');
                    idInput.classList.remove('!border-red-500');
                });

                backBtn.addEventListener('click', function () {
                    step2.classList.add('hidden');
                    step1.classList.remove('hidden');
                    step1.classList.add('su-anim-back');
                });

                // If validation failed server-side, jump straight to Step 2
                // with the previously entered value restored.
                @if(old('email'))
                    var oldVal = @json(old('email'));
                    idInput.value = oldVal;
                    idHidden.value = oldVal;
                    idDisplay.textContent = oldVal;
                    step1.classList.add('hidden');
                    step2.classList.remove('hidden');
                    pip1.classList.remove('border-[#39FF14]', 'bg-[#39FF14]/10', 'text-[#39FF14]');
                    pip1.classList.add('border-[#39FF14]', 'bg-[#39FF14]', 'text-black');
                    pip1.textContent = '✓';
                    line1.classList.remove('bg-[#242424]');
                    line1.classList.add('bg-[#39FF14]');
                    pip2.classList.remove('border-[#2a2a2a]', 'text-zinc-600');
                    pip2.classList.add('border-[#39FF14]', 'bg-[#39FF14]/10', 'text-[#39FF14]');
                @endif
            });
        </script>
    @endpush

    <!-- Terms & Conditions Modal -->
    <x-shop::modal ref="termsModal">
        <x-slot:toggle></x-slot>

        <x-slot:header class="!p-5">
            <p>@lang('shop::app.customers.signup-form.terms-conditions')</p>
        </x-slot>

        <x-slot:content class="!p-5">
            <div class="max-h-[500px] overflow-auto">
                {!! core()->getConfigData('general.gdpr.agreement.agreement_content') !!}
            </div>
        </x-slot>
    </x-shop::modal>
</x-shop::layouts>