<!-- SEO Meta Content -->
@push('meta')
    <meta name="description" content="@lang('shop::app.customers.login-form.page-title')"/>

    <meta name="keywords" content="@lang('shop::app.customers.login-form.page-title')"/>
@endPush

<x-shop::layouts
    :has-header="false"
    :has-feature="false"
    :has-footer="false"
>
    <!-- Page Title -->
    <x-slot:title>
        @lang('shop::app.customers.login-form.page-title')
    </x-slot>

    <div class="flex min-h-screen w-full flex-col items-center bg-white px-6 py-10">

        {!! view_render_event('bagisto.shop.customers.login.logo.before') !!}

        <!-- Logo -->
        <a href="">
            <img
                src="{{ core()->getCurrentChannel()->logo_url ?? asset('images/logo.svg') }}"
                alt="{{ config('app.name') }}"
                width="131"
                height="29"
            >
        </a>


        {!! view_render_event('bagisto.shop.customers.login.logo.after') !!}

        <!-- Vertically centered content -->
        <div class="flex w-full max-w-[400px] flex-1 flex-col justify-center">
            <div id="si-step-identifier">

                <h2 class="text-left text-2xl font-extrabold leading-tight text-zinc-900">
                    @lang('shop::app.customers.login-form.page-title')
                </h2>

                <h4 class="mt-2 text-left text-xs font-medium text-zinc-500">
                    Sign in or create an account
                </h4>

                {!! view_render_event('bagisto.shop.customers.login.before') !!}

                {!! view_render_event('bagisto.shop.customers.login_form_controls.before') !!}

                <!-- Login with Gmail -->
                @if (core()->getConfigData('customer.settings.social_login.enable_google'))
                    <a
                        href="{{ route('customer.social-login.index', 'google') }}"
                        class="mt-8 flex w-full items-center justify-center gap-3 rounded-xl border border-zinc-200 bg-white px-6 py-3.5 text-sm font-semibold text-zinc-800 shadow-sm transition hover:border-zinc-300 hover:bg-zinc-50"
                    >
                        <svg width="18" height="18" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                        </svg>
                        Login with Gmail
                    </a>
                @endif

                <div class="my-6 flex items-center gap-4">
                    <span class="h-px flex-1 bg-zinc-200"></span>
                    <span class="text-xs font-semibold uppercase tracking-widest text-zinc-400">or</span>
                    <span class="h-px flex-1 bg-zinc-200"></span>
                </div>

                <!-- Identifier type toggle -->
                <div class="mb-5 grid grid-cols-2 gap-1 rounded-xl bg-zinc-100 p-1">
                    <button type="button" id="si-tab-email" class="rounded-lg py-2 text-sm font-semibold transition">
                        Email
                    </button>

                    <button type="button" id="si-tab-whatsapp" class="rounded-lg py-2 text-sm font-semibold transition">
                        WhatsApp Number
                    </button>
                </div>

                <!-- Email field -->
                <div id="si-field-email">
                    <div class="relative">
                        <input
                            type="email"
                            id="si-email-input"
                            class="w-full rounded-xl border border-zinc-200 bg-white py-3.5 pl-4 pr-12 text-sm text-zinc-900 outline-none transition placeholder:text-zinc-400 focus:border-[#C2E057] focus:ring-2 focus:ring-[#C2E057]/30"
                            placeholder="email@example.com"
                            autocomplete="email"
                        >

                        <button
                            type="button"
                            id="si-email-submit"
                            aria-label="Continue"
                            class="absolute right-2 top-1/2 z-10 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-lg bg-[#C2E057] text-black transition hover:bg-[#afc94f]"
                        >
                            <svg class="pointer-events-none" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M13 6l6 6-6 6"/>
                            </svg>
                        </button>
                    </div>

                    <span id="si-email-error" class="mt-2 hidden text-xs text-red-500">
                        Please enter a valid email address.
                    </span>
                </div>

                <!-- WhatsApp field -->
                <div id="si-field-whatsapp" class="hidden">
                    <div class="flex gap-2">
                        <select
                            id="si-whatsapp-country"
                            class="w-[96px] shrink-0 rounded-xl border border-zinc-200 bg-white px-2 text-sm text-zinc-900 outline-none focus:border-[#C2E057] focus:ring-2 focus:ring-[#C2E057]/30"
                        >
                            <option value="+62">🇮🇩 +62</option>
                            <option value="+1">🇺🇸 +1</option>
                            <option value="+44">🇬🇧 +44</option>
                            <option value="+65">🇸🇬 +65</option>
                            <option value="+91">🇮🇳 +91</option>
                        </select>

                        <div class="relative flex-1">
                            <input
                                type="tel"
                                id="si-whatsapp-input"
                                class="w-full rounded-xl border border-zinc-200 bg-white py-3.5 pl-4 pr-12 text-sm text-zinc-900 outline-none transition placeholder:text-zinc-400 focus:border-[#C2E057] focus:ring-2 focus:ring-[#C2E057]/30"
                                placeholder="812-3456-7890"
                                autocomplete="tel"
                            >

                            <button
                                type="button"
                                id="si-whatsapp-submit"
                                aria-label="Continue"
                                class="absolute right-2 top-1/2 z-10 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-lg bg-[#C2E057] text-black transition hover:bg-[#afc94f]"
                            >
                                <svg class="pointer-events-none" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14M13 6l6 6-6 6"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <span id="si-whatsapp-error" class="mt-2 hidden text-xs text-red-500">
                        Please enter a valid WhatsApp number.
                    </span>
                </div>

                <!-- Captcha (optional — only if enabled in admin) -->
                @if (core()->getConfigData('customer.captcha.credentials.status'))
                    <div class="mt-5">
                        {!! \Webkul\Customer\Facades\Captcha::render() !!}
                    </div>

                    {{-- NOTE: this widget's token currently isn't wired into
                         the details submission below — captcha needs a small
                         amount of backend-specific glue once the real
                         registration endpoint is confirmed. --}}
                @endif

                <!-- Terms -->
                <p class="mt-4 text-center text-[11px] leading-relaxed text-zinc-400">
                    By continuing you agree to our
                    <a href="#" class="font-medium text-zinc-600 underline hover:text-zinc-900">Terms of Service</a>.
                </p>

                {!! view_render_event('bagisto.shop.customers.login.after') !!}
            </div>

            <div id="si-step-details" class="hidden">

                <h2 class="text-left text-2xl font-extrabold leading-tight text-zinc-900">
                    Complete Your Details
                </h2>

                <p class="mt-3 flex items-center gap-2 text-sm text-zinc-500">
                    <span>Using <span id="si-details-destination" class="font-medium text-zinc-800"></span></span>

                    <button type="button" id="si-details-change" class="font-semibold text-[#afc94f] hover:underline">
                        Change
                    </button>
                </p>

                <!-- First / Last name -->
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <div>
                        <input
                            type="text"
                            id="si-first-name"
                            class="w-full rounded-xl border border-zinc-200 bg-white py-3.5 px-4 text-sm text-zinc-900 outline-none transition placeholder:text-zinc-400 focus:border-[#C2E057] focus:ring-2 focus:ring-[#C2E057]/30"
                            placeholder="First name"
                            autocomplete="given-name"
                        >
                        <span id="si-first-name-error" class="mt-1.5 hidden text-xs text-red-500">
                            Required.
                        </span>
                    </div>

                    <div>
                        <input
                            type="text"
                            id="si-last-name"
                            class="w-full rounded-xl border border-zinc-200 bg-white py-3.5 px-4 text-sm text-zinc-900 outline-none transition placeholder:text-zinc-400 focus:border-[#C2E057] focus:ring-2 focus:ring-[#C2E057]/30"
                            placeholder="Last name"
                            autocomplete="family-name"
                        >
                        <span id="si-last-name-error" class="mt-1.5 hidden text-xs text-red-500">
                            Required.
                        </span>
                    </div>
                </div>

                <!-- Gender / Date of birth -->
                <div class="mt-3 grid grid-cols-2 gap-3">
                    <div>
                        <label for="si-gender" class="mb-1 block text-xs font-medium text-zinc-500">
                            Gender
                        </label>
                        <div class="relative">
                            <select
                                id="si-gender"
                                class="w-full appearance-none rounded-lg border border-zinc-200 bg-white py-3 pl-5 pr-10 text-base text-gray-600 transition-all hover:border-gray-400 focus:border-[#C2E057] focus:outline-none focus:ring-2 focus:ring-[#C2E057]/30 max-md:py-2 max-sm:px-4 max-sm:text-sm"
                            >
                                <option value="" disabled selected>Select gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>

                            <svg class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-gray-400" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 9l6 6 6-6"/>
                            </svg>
                        </div>
                        <span id="si-gender-error" class="mt-1.5 hidden text-xs text-red-500">
                            Please select a gender.
                        </span>
                    </div>

                    <div>
                        <label for="si-dob" class="mb-1 block text-xs font-medium text-zinc-500">
                            Date of birth
                        </label>
                        <span class="relative block">
                            <input
                                type="text"
                                id="si-dob"
                                name="date_of_birth_display"
                                autocomplete="off"
                                readonly
                                placeholder="YYYY-MM-DD"
                                class="w-full cursor-pointer rounded-lg border border-zinc-200 bg-white py-3 pl-5 pr-10 text-base text-gray-600 transition-all hover:border-gray-400 focus:border-[#C2E057] focus:outline-none focus:ring-2 focus:ring-[#C2E057]/30 max-md:py-2 max-sm:px-4 max-sm:text-sm"
                            >

                            <i class="icon-calendar pointer-events-none absolute top-1/2 -translate-y-1/2 text-2xl text-gray-400 ltr:right-2 rtl:left-2"></i>
                        </span>
                    </div>
                </div>

                <div id="si-secondary-email-field" class="mt-3 hidden">
                    <input
                        type="email"
                        id="si-secondary-email"
                        class="w-full rounded-xl border border-zinc-200 bg-white py-3.5 px-4 text-sm text-zinc-900 outline-none transition placeholder:text-zinc-400 focus:border-[#C2E057] focus:ring-2 focus:ring-[#C2E057]/30"
                        placeholder="email@example.com"
                        autocomplete="email"
                    >
                    <span id="si-secondary-email-error" class="mt-1.5 hidden text-xs text-red-500">
                        Please enter a valid email address.
                    </span>
                </div>

                <div id="si-secondary-phone-field" class="mt-3 hidden">
                    <div class="flex gap-2">
                        <select
                            id="si-secondary-phone-country"
                            class="w-[96px] shrink-0 rounded-xl border border-zinc-200 bg-white px-2 text-sm text-zinc-900 outline-none focus:border-[#C2E057] focus:ring-2 focus:ring-[#C2E057]/30"
                        >
                            <option value="+62">🇮🇩 +62</option>
                            <option value="+1">🇺🇸 +1</option>
                            <option value="+44">🇬🇧 +44</option>
                            <option value="+65">🇸🇬 +65</option>
                            <option value="+91">🇮🇳 +91</option>
                        </select>

                        <input
                            type="tel"
                            id="si-secondary-phone"
                            class="w-full flex-1 rounded-xl border border-zinc-200 bg-white py-3.5 px-4 text-sm text-zinc-900 outline-none transition placeholder:text-zinc-400 focus:border-[#C2E057] focus:ring-2 focus:ring-[#C2E057]/30"
                            placeholder="812-3456-7890"
                            autocomplete="tel"
                        >
                    </div>
                    <span id="si-secondary-phone-error" class="mt-1.5 hidden text-xs text-red-500">
                        Please enter a valid WhatsApp number.
                    </span>
                </div>

                <!-- Password -->
                <div class="mt-3">
                    <div class="relative">
                        <input
                            type="password"
                            id="si-password"
                            class="w-full rounded-xl border border-zinc-200 bg-white py-3.5 pl-4 pr-12 text-sm text-zinc-900 outline-none transition placeholder:text-zinc-400 focus:border-[#C2E057] focus:ring-2 focus:ring-[#C2E057]/30"
                            placeholder="Password"
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            id="si-password-toggle"
                            aria-label="Show password"
                            class="absolute right-3 top-1/2 z-10 flex h-6 w-6 -translate-y-1/2 items-center justify-center text-zinc-400 transition hover:text-zinc-600"
                        >
                            <svg class="pointer-events-none" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    <span id="si-password-error" class="mt-1.5 hidden text-xs text-red-500">
                        Password must be at least 8 characters.
                    </span>
                </div>

                <!-- Confirm password -->
                <div class="mt-3">
                    <div class="relative">
                        <input
                            type="password"
                            id="si-password-confirmation"
                            class="w-full rounded-xl border border-zinc-200 bg-white py-3.5 pl-4 pr-12 text-sm text-zinc-900 outline-none transition placeholder:text-zinc-400 focus:border-[#C2E057] focus:ring-2 focus:ring-[#C2E057]/30"
                            placeholder="Confirm password"
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            id="si-password-confirmation-toggle"
                            aria-label="Show password"
                            class="absolute right-3 top-1/2 z-10 flex h-6 w-6 -translate-y-1/2 items-center justify-center text-zinc-400 transition hover:text-zinc-600"
                        >
                            <svg class="pointer-events-none" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    <span id="si-password-confirmation-error" class="mt-1.5 hidden text-xs text-red-500">
                        Passwords do not match.
                    </span>
                </div>

                <!-- Newsletter -->
                <label class="mt-5 flex cursor-pointer select-none items-center gap-2 text-xs text-zinc-500">
                    <input type="checkbox" id="si-newsletter" class="h-3.5 w-3.5 shrink-0 accent-[#C2E057]">
                    Email me with news and offers
                </label>

                <button
                    type="button"
                    id="si-details-submit"
                    class="mt-4 flex w-full items-center justify-center rounded-xl bg-[#C2E057] px-6 py-3.5 text-sm font-semibold text-black shadow-sm transition hover:bg-[#afc94f]"
                >
                    Create Account
                </button>
            </div>

            <!-- Login Case - Input Password Form -->
            <div id="si-step-password" class="hidden">
                <h2 class="text-left text-2xl font-extrabold leading-tight text-zinc-900">
                    Welcome back
                </h2>

                <p class="mt-3 flex items-center gap-2 text-sm text-zinc-500">
                    <span>Using <span id="si-password-destination" class="font-medium text-zinc-800"></span></span>

                    <button type="button" id="si-password-change" class="font-semibold text-[#afc94f] hover:underline">
                        Change
                    </button>
                </p>

                <div class="mt-6">
                    <div class="relative">
                        <input
                            type="password"
                            id="si-login-password"
                            class="w-full rounded-xl border border-zinc-200 bg-white py-3.5 pl-4 pr-12 text-sm text-zinc-900 outline-none transition placeholder:text-zinc-400 focus:border-[#C2E057] focus:ring-2 focus:ring-[#C2E057]/30"
                            placeholder="Password"
                            autocomplete="current-password"
                        >
                        <button
                            type="button"
                            id="si-login-password-toggle"
                            aria-label="Show password"
                            class="absolute right-3 top-1/2 z-10 flex h-6 w-6 -translate-y-1/2 items-center justify-center text-zinc-400 transition hover:text-zinc-600"
                        >
                            <svg class="pointer-events-none" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    <span id="si-login-password-error" class="mt-1.5 hidden text-xs text-red-500">
                        Incorrect password.
                    </span>
                </div>

                <a href="{{ route('shop.customers.forgot_password.create') }}" class="mt-3 inline-block text-sm text-zinc-500 hover:underline">
                    Forgot password?
                </a>

                <button
                    type="button"
                    id="si-login-submit"
                    class="mt-6 flex w-full items-center justify-center rounded-xl bg-[#C2E057] px-6 py-3.5 text-sm font-semibold text-black shadow-sm transition hover:bg-[#afc94f]"
                >
                    Log In
                </button>
            </div>

        </div>

        <form method="POST" action="{{ route('shop.customer.session.create') }}" id="si-login-form" class="hidden">
            @csrf
            <input type="hidden" name="email" id="si-login-hidden-email">
            <input type="hidden" name="phone" id="si-login-hidden-phone">
            <input type="hidden" name="password" id="si-login-hidden-password">
        </form>

        <!-- Hidden real submission form — wire this to your registration route -->
        <form method="POST" action="{{ route('shop.customers.register.store') }}" id="si-real-form" class="hidden">
            @csrf
            <input type="hidden" name="first_name" id="si-hidden-first-name">
            <input type="hidden" name="last_name" id="si-hidden-last-name">
            <input type="hidden" name="email" id="si-hidden-email">
            <input type="hidden" name="phone" id="si-hidden-phone">
            <input type="hidden" name="password" id="si-hidden-password">
            <input type="hidden" name="password_confirmation" id="si-hidden-password-confirmation">
            <input type="hidden" name="gender" id="si-hidden-gender">
            <input type="hidden" name="date_of_birth" id="si-hidden-date-of-birth">
            <input type="hidden" name="is_subscribed" id="si-hidden-subscribed" value="0">
        </form>

        <!-- Privacy Policy, pinned to the very bottom of the page -->
        <a href="#" class="mt-auto pt-10 text-xs font-medium text-zinc-400 transition hover:text-zinc-600 hover:underline">
            Privacy Policy
        </a>
    </div>

    {!! \Webkul\Customer\Facades\Captcha::renderJS() !!}

    <script>
    (function () {
        // Set to false once everything works, to silence the console.
        var SI_DEBUG = true;

        function log() {
            if (SI_DEBUG && window.console && console.log) {
                console.log.apply(console, ['[sign-in]'].concat(Array.prototype.slice.call(arguments)));
            }
        }

        // Tiny helper -- always hits the live DOM, never a cached reference.
        function $(id) {
            return document.getElementById(id);
        }

        log('script tag parsed. document.readyState =', document.readyState);

        // Cache of what the user actually typed. The live input node can
        // get swapped out by framework hydration (see file header note),
        // wiping its value — this is the real source of truth we restore
        // from afterward, since the DOM node itself isn't reliable.
        var lastEmailValue = '';
        var lastWhatsappValue = '';

        // What the user picked in step 1, carried into step 2.
        var currentIdentifierType  = 'email'; // 'email' | 'whatsapp'
        var currentIdentifierValue = '';

        function restoreValues() {
            var emailInput = $('si-email-input');
            var waInput    = $('si-whatsapp-input');
            if (emailInput && emailInput.value !== lastEmailValue) emailInput.value = lastEmailValue;
            if (waInput && waInput.value !== lastWhatsappValue) waInput.value = lastWhatsappValue;
        }

        // -- Tabs (step 1) --------------------------------------------
        function setMode(next) {
            var tabEmail      = $('si-tab-email');
            var tabWhatsapp   = $('si-tab-whatsapp');
            var fieldEmail    = $('si-field-email');
            var fieldWhatsapp = $('si-field-whatsapp');

            if (!tabEmail || !tabWhatsapp || !fieldEmail || !fieldWhatsapp) {
                console.error('[sign-in] setMode(): one or more tab/field elements missing from the DOM right now.', {
                    tabEmail: !!tabEmail, tabWhatsapp: !!tabWhatsapp,
                    fieldEmail: !!fieldEmail, fieldWhatsapp: !!fieldWhatsapp
                });
                return;
            }

            var active   = 'bg-white text-zinc-900 shadow-sm';
            var inactive = 'text-zinc-500';

            if (next === 'email') {
                tabEmail.className    = 'rounded-lg py-2 text-sm font-semibold transition ' + active;
                tabWhatsapp.className = 'rounded-lg py-2 text-sm font-semibold transition ' + inactive;
                fieldEmail.classList.remove('hidden');
                fieldWhatsapp.classList.add('hidden');
            } else {
                tabWhatsapp.className = 'rounded-lg py-2 text-sm font-semibold transition ' + active;
                tabEmail.className    = 'rounded-lg py-2 text-sm font-semibold transition ' + inactive;
                fieldWhatsapp.classList.remove('hidden');
                fieldEmail.classList.add('hidden');
            }

            restoreValues();

            log('setMode(' + next + ') applied to live nodes', tabEmail, tabWhatsapp);
        }

        // -- Validation -------------------------------------------------
        function isValidEmail(v) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim());
        }

        function isValidPhone(v) {
            return /^[0-9\s-]{6,15}$/.test(v.trim());
        }

        function normalizePhone(rawValue) {
            var digits = rawValue.replace(/\D/g, '');
            digits = digits.replace(/^0+/, '');
            return '0' + digits;
        }

        // -- Step 1 -> Step 2 --------------------------------------------
        // Instead of sending an OTP, we now go straight to the details
        // form and ask for whichever contact method wasn't used yet.
        function goToDetails(identifier, type, displayText) {
            log('goToDetails() called with', identifier, type);

            var stepIdentifier = $('si-step-identifier');
            var stepDetails     = $('si-step-details');
            var destination     = $('si-details-destination');
            var emailField      = $('si-secondary-email-field');
            var phoneField       = $('si-secondary-phone-field');
            var firstName        = $('si-first-name');

            if (!stepIdentifier || !stepDetails || !destination || !emailField || !phoneField) {
                console.error('[sign-in] goToDetails(): required elements missing from the DOM right now.');
                return;
            }

            currentIdentifierType  = type;
            currentIdentifierValue = identifier;

            destination.textContent = displayText;

            if (type === 'email') {
                // They already gave us an email -- now ask for WhatsApp.
                emailField.classList.add('hidden');
                phoneField.classList.remove('hidden');
            } else {
                // They already gave us a WhatsApp number -- now ask for email.
                phoneField.classList.add('hidden');
                emailField.classList.remove('hidden');
            }

            stepIdentifier.classList.add('hidden');
            stepDetails.classList.remove('hidden');

            initDobPicker();

            if (firstName) firstName.focus();
        }

        async function checkIdentifierExists(type, value) {
            try {
                const res = await fetch('{{ route("shop.customer.check-exists") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                            || document.querySelector('input[name="_token"]')?.value,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ type: type, value: value })
                });
                if (!res.ok) throw new Error('check-exists request failed: ' + res.status);
                const data = await res.json();
                return !!data.exists;
            } catch (e) {
                console.error('[sign-in] checkIdentifierExists() failed', e);
                // Fail open into registration rather than blocking the user entirely
                return false;
            }
        }

        function goToPassword(identifier, type, displayText) {
            var stepIdentifier = $('si-step-identifier');
            var stepPassword    = $('si-step-password');
            var destination      = $('si-password-destination');
            var loginPassword    = $('si-login-password');

            currentIdentifierType  = type;
            currentIdentifierValue = identifier;

            destination.textContent = displayText;

            stepIdentifier.classList.add('hidden');
            stepPassword.classList.remove('hidden');

            if (loginPassword) loginPassword.focus();
        }

        async function handleEmailSubmit() {
            var emailInput = $('si-email-input');
            var emailError = $('si-email-error');
            if (!emailInput || !emailError) return;

            var val = emailInput.value.trim();
            if (! isValidEmail(val)) {
                emailError.classList.remove('hidden');
                emailInput.classList.add('border-red-400');
                emailInput.focus();
                return;
            }
            emailError.classList.add('hidden');
            emailInput.classList.remove('border-red-400');

            var submitBtn = $('si-email-submit');
            if (submitBtn) submitBtn.disabled = true;

            var exists = await checkIdentifierExists('email', val);

            if (submitBtn) submitBtn.disabled = false;

            if (exists) {
                goToPassword(val, 'email', val);
            } else {
                goToDetails(val, 'email', val);
            }
        }

        async function handleWaSubmit() {
            var waInput   = $('si-whatsapp-input');
            var waError   = $('si-whatsapp-error');
            var waCountry = $('si-whatsapp-country');
            if (!waInput || !waError || !waCountry) return;

            var val = waInput.value.trim();
            if (! isValidPhone(val)) {
                waError.classList.remove('hidden');
                waInput.classList.add('border-red-400');
                waInput.focus();
                return;
            }
            waError.classList.add('hidden');
            waInput.classList.remove('border-red-400');

            var normalized = normalizePhone(val);
            var display     = waCountry.value + ' ' + val;

            var submitBtn = $('si-whatsapp-submit');
            if (submitBtn) submitBtn.disabled = true;

            var exists = await checkIdentifierExists('phone', normalized);

            if (submitBtn) submitBtn.disabled = false;

            if (exists) {
                goToPassword(normalized, 'whatsapp', display);
            } else {
                goToDetails(normalized, 'whatsapp', display);
            }
        }
        // -- Step 2 submit -----------------------------------------------
        async function handleLoginSubmit() {
            var loginPassword = $('si-login-password');
            var loginPasswordError = $('si-login-password-error');
            var hiddenEmail = $('si-login-hidden-email');
            var hiddenPhone = $('si-login-hidden-phone');
            var hiddenPassword = $('si-login-hidden-password');
            var loginForm = $('si-login-form');
            var submitBtn = $('si-login-submit');

            if (!loginPassword || !hiddenEmail || !hiddenPhone || !hiddenPassword || !loginForm) return;

            if (! loginPassword.value) {
                if (loginPasswordError) loginPasswordError.classList.remove('hidden');
                loginPassword.classList.add('border-red-400');
                return;
            }

            if (loginPasswordError) loginPasswordError.classList.add('hidden');
            loginPassword.classList.remove('border-red-400');

            hiddenEmail.value = '';
            hiddenPhone.value = '';

            if (currentIdentifierType === 'email') {
                hiddenEmail.value = currentIdentifierValue;
            } else {
                hiddenPhone.value = currentIdentifierValue;
            }

            hiddenPassword.value = loginPassword.value;

            if (submitBtn) submitBtn.disabled = true;

            loginForm.submit();
        }

        function handleDetailsSubmit() {
            log('handleDetailsSubmit() called, identifier =', currentIdentifierValue, currentIdentifierType);

            var firstName      = $('si-first-name');
            var lastName       = $('si-last-name');
            var firstNameError = $('si-first-name-error');
            var lastNameError  = $('si-last-name-error');

            var secondaryEmail       = $('si-secondary-email');
            var secondaryEmailError  = $('si-secondary-email-error');
            var secondaryPhone       = $('si-secondary-phone');
            var secondaryPhoneCountry = $('si-secondary-phone-country');
            var secondaryPhoneError  = $('si-secondary-phone-error');

            var password             = $('si-password');
            var passwordError        = $('si-password-error');
            var passwordConfirmation = $('si-password-confirmation');
            var passwordConfirmationError = $('si-password-confirmation-error');

            var gender      = $('si-gender');
            var genderError = $('si-gender-error');
            var dob         = $('si-dob');
            var newsletter  = $('si-newsletter');

            var hiddenFirstName  = $('si-hidden-first-name');
            var hiddenLastName   = $('si-hidden-last-name');
            var hiddenEmail       = $('si-hidden-email');
            var hiddenPhone       = $('si-hidden-phone');
            var hiddenPassword    = $('si-hidden-password');
            var hiddenPasswordConfirmation = $('si-hidden-password-confirmation');
            var hiddenGender      = $('si-hidden-gender');
            var hiddenDob         = $('si-hidden-date-of-birth');
            var hiddenSubscribed  = $('si-hidden-subscribed');
            var realForm          = $('si-real-form');

            if (!firstName || !lastName || !password || !passwordConfirmation || !realForm
                || !hiddenFirstName || !hiddenLastName || !hiddenEmail || !hiddenPhone
                || !hiddenPassword || !hiddenPasswordConfirmation || !gender
                || !hiddenGender || !hiddenDob || !hiddenSubscribed) {
                console.error('[sign-in] handleDetailsSubmit(): required elements missing from the DOM right now.');
                return;
            }

            var ok = true;

            // First / last name
            if (! firstName.value.trim()) {
                if (firstNameError) firstNameError.classList.remove('hidden');
                firstName.classList.add('border-red-400');
                ok = false;
            } else if (firstNameError) {
                firstNameError.classList.add('hidden');
                firstName.classList.remove('border-red-400');
            }

            if (! lastName.value.trim()) {
                if (lastNameError) lastNameError.classList.remove('hidden');
                lastName.classList.add('border-red-400');
                ok = false;
            } else if (lastNameError) {
                lastNameError.classList.add('hidden');
                lastName.classList.remove('border-red-400');
            }

            // Whichever contact method is being collected here
            var resolvedEmail = '';
            var resolvedPhone = '';

            if (currentIdentifierType === 'email') {
                resolvedEmail = currentIdentifierValue;

                if (!secondaryPhone || !isValidPhone(secondaryPhone.value)) {
                    if (secondaryPhoneError) secondaryPhoneError.classList.remove('hidden');
                    if (secondaryPhone) secondaryPhone.classList.add('border-red-400');
                    ok = false;
                } else {
                    if (secondaryPhoneError) secondaryPhoneError.classList.add('hidden');
                    secondaryPhone.classList.remove('border-red-400');
                    resolvedPhone = normalizePhone(secondaryPhone.value);
                }
            } else {
                resolvedPhone = currentIdentifierValue;

                if (!secondaryEmail || !isValidEmail(secondaryEmail.value)) {
                    if (secondaryEmailError) secondaryEmailError.classList.remove('hidden');
                    if (secondaryEmail) secondaryEmail.classList.add('border-red-400');
                    ok = false;
                } else {
                    if (secondaryEmailError) secondaryEmailError.classList.add('hidden');
                    secondaryEmail.classList.remove('border-red-400');
                    resolvedEmail = secondaryEmail.value.trim();
                }
            }

            // Password
            if (password.value.length < 8) {
                if (passwordError) passwordError.classList.remove('hidden');
                password.classList.add('border-red-400');
                ok = false;
            } else if (passwordError) {
                passwordError.classList.add('hidden');
                password.classList.remove('border-red-400');
            }

            if (passwordConfirmation.value !== password.value || ! passwordConfirmation.value) {
                if (passwordConfirmationError) passwordConfirmationError.classList.remove('hidden');
                passwordConfirmation.classList.add('border-red-400');
                ok = false;
            } else if (passwordConfirmationError) {
                passwordConfirmationError.classList.add('hidden');
                passwordConfirmation.classList.remove('border-red-400');
            }

            // Gender (required, matches the profile edit form's rules)
            if (! gender.value) {
                if (genderError) genderError.classList.remove('hidden');
                gender.classList.add('border-red-400');
                ok = false;
            } else if (genderError) {
                genderError.classList.add('hidden');
                gender.classList.remove('border-red-400');
            }

            if (! ok) {
                log('handleDetailsSubmit() failed validation');
                return;
            }

            hiddenFirstName.value = firstName.value.trim();
            hiddenLastName.value  = lastName.value.trim();
            hiddenEmail.value     = resolvedEmail;
            hiddenPhone.value     = resolvedPhone;
            hiddenPassword.value  = password.value;
            hiddenPasswordConfirmation.value = passwordConfirmation.value;
            hiddenGender.value    = gender.value;
            // hiddenDob is kept current by Flatpickr's onChange handler
            // above -- #si-dob is now just a readonly display field.
            hiddenSubscribed.value = (newsletter && newsletter.checked) ? '1' : '0';

            realForm.submit();
        }

        function togglePasswordVisibility(inputId) {
            var input = $(inputId);
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
        }

        // -- Global click delegation ---------------------------------
        // Delegated at `document` so it works regardless of when/whether
        // the buttons themselves get replaced by later re-renders.
        document.addEventListener('click', function (e) {
            if (e.target.closest('#si-tab-email')) {
                e.preventDefault();
                log('tabEmail clicked');
                setMode('email');
            } else if (e.target.closest('#si-tab-whatsapp')) {
                e.preventDefault();
                log('tabWhatsapp clicked');
                setMode('whatsapp');
            } else if (e.target.closest('#si-email-submit')) {
                e.preventDefault();
                handleEmailSubmit();
            } else if (e.target.closest('#si-whatsapp-submit')) {
                e.preventDefault();
                handleWaSubmit();
            } else if (e.target.closest('#si-details-submit')) {
                e.preventDefault();
                handleDetailsSubmit();
            } else if (e.target.closest('#si-password-toggle')) {
                e.preventDefault();
                togglePasswordVisibility('si-password');
            } else if (e.target.closest('#si-password-confirmation-toggle')) {
                e.preventDefault();
                togglePasswordVisibility('si-password-confirmation');
            } else if (e.target.closest('#si-details-change')) {
                e.preventDefault();
                log('detailsChange clicked');
                var stepDetails     = $('si-step-details');
                var stepIdentifier  = $('si-step-identifier');
                if (stepDetails) stepDetails.classList.add('hidden');
                if (stepIdentifier) stepIdentifier.classList.remove('hidden');
            } else if (e.target.closest('#si-login-submit')) {
                e.preventDefault();
                handleLoginSubmit();
            } else if (e.target.closest('#si-login-password-toggle')) {
                e.preventDefault();
                togglePasswordVisibility('si-login-password');
            } else if (e.target.closest('#si-password-change')) {
                e.preventDefault();
                var stepPassword   = $('si-step-password');
                var stepIdentifier = $('si-step-identifier');
                if (stepPassword) stepPassword.classList.add('hidden');
                if (stepIdentifier) stepIdentifier.classList.remove('hidden');
            }
        });

        // -- Global keydown delegation --------------------------------
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && e.target && e.target.id === 'si-email-input') {
                e.preventDefault();
                handleEmailSubmit();
            } else if (e.key === 'Enter' && e.target && e.target.id === 'si-whatsapp-input') {
                e.preventDefault();
                handleWaSubmit();
            } else if (e.key === 'Enter' && e.target && e.target.closest && e.target.closest('#si-step-details')) {
                e.preventDefault();
                handleDetailsSubmit();
            }
        });

        // -- Global input delegation -----------------------------------
        document.addEventListener('input', function (e) {
            if (!e.target) return;

            if (e.target.id === 'si-email-input') {
                var emailError = $('si-email-error');
                if (emailError) emailError.classList.add('hidden');
                e.target.classList.remove('border-red-400');
                lastEmailValue = e.target.value;
                return;
            }

            if (e.target.id === 'si-whatsapp-input') {
                var waError = $('si-whatsapp-error');
                if (waError) waError.classList.add('hidden');
                e.target.classList.remove('border-red-400');
                lastWhatsappValue = e.target.value;
                return;
            }

            // Clear the matching inline error the moment a details-step
            // field is edited again, so stale red states don't linger.
            var fieldToError = {
                'si-first-name': 'si-first-name-error',
                'si-last-name': 'si-last-name-error',
                'si-secondary-email': 'si-secondary-email-error',
                'si-secondary-phone': 'si-secondary-phone-error',
                'si-password': 'si-password-error',
                'si-password-confirmation': 'si-password-confirmation-error',
                'si-gender': 'si-gender-error'
            };

            if (fieldToError.hasOwnProperty(e.target.id)) {
                var err = $(fieldToError[e.target.id]);
                if (err) err.classList.add('hidden');
                e.target.classList.remove('border-red-400');
            }
        });

        // -- Flatpickr (Date of Birth) ----------------------------------
        // Initialized lazily from goToDetails(), not here at page load,
        // because #si-dob lives inside the "Complete Your Details" step,
        // which is hidden until the user gets there.
        function initDobPicker() {
            var dobEl = $('si-dob');

            if (! dobEl) {
                log('initDobPicker(): #si-dob not in the DOM yet.');
                return;
            }

            if (typeof Flatpickr === 'undefined') {
                log('initDobPicker(): window.Flatpickr is not defined yet.');
                return;
            }

            if (dobEl._flatpickr) {
                return; // already initialized
            }

            new Flatpickr(dobEl, {
                allowInput: false,
                altFormat: 'Y-m-d',
                dateFormat: 'Y-m-d',
                weekNumbers: true,
                maxDate: 'today',
                onChange: function (selectedDates, dateStr) {
                    var hiddenDob = $('si-hidden-date-of-birth');
                    if (hiddenDob) hiddenDob.value = dateStr;
                }
            });

            log('initDobPicker(): Flatpickr attached to #si-dob.');
        }

        // -- Initial paint --------------------------------------------
        function initialPaint() {
            log('initialPaint() running, readyState =', document.readyState);
            setMode('email');
            log('initial paint done -- all interaction is delegated, so no further init is needed.');
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initialPaint);
        } else {
            initialPaint();
        }

        // Re-apply the correct active-tab highlight if the identifier
        // step's DOM subtree gets replaced after page load (e.g. by
        // Vue/Alpine hydration), which is what was breaking setMode()
        // when element references were cached instead of re-queried.
        var identifierStep = $('si-step-identifier');
        if (identifierStep && window.MutationObserver) {
            var lastMode = 'email';

            document.addEventListener('click', function (e) {
                if (e.target.closest('#si-tab-whatsapp')) lastMode = 'whatsapp';
                if (e.target.closest('#si-tab-email')) lastMode = 'email';
            });

            var mo = new MutationObserver(function (mutations) {
                var replaced = mutations.some(function (m) { return m.addedNodes.length > 0; });
                if (replaced) {
                    log('si-step-identifier subtree changed -- re-applying mode:', lastMode);
                    setMode(lastMode);
                }
            });
            mo.observe(identifierStep, { childList: true, subtree: true });
        }
    })();
    </script>
</x-shop::layouts>