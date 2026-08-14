<!-- SEO Meta Content -->
@push('meta')
    <meta name="description" content="@lang('shop::app.customers.forgot-password.title')"/>

    <meta name="keywords" content="@lang('shop::app.customers.forgot-password.title')"/>
@endPush

<x-shop::layouts
    :has-header="false"
    :has-feature="false"
    :has-footer="false"
>
    <!-- Page Title -->
    <x-slot:title>
        @lang('shop::app.customers.forgot-password.title')
    </x-slot>

    <div class="flex min-h-screen w-full flex-col items-center bg-white px-6 py-10">

        {!! view_render_event('bagisto.shop.customers.forget_password.logo.before') !!}

        <!-- Logo -->
        <a href="{{ route('shop.home.index') }}">
            <img
                src="{{ core()->getCurrentChannel()->logo_url ?? asset('images/logo.svg') }}"
                alt="{{ config('app.name') }}"
                width="131"
                height="29"
            >
        </a>

        {!! view_render_event('bagisto.shop.customers.forget_password.logo.after') !!}

        <!-- Vertically centered content -->
        <div class="flex w-full max-w-[400px] flex-1 flex-col justify-center">

            <h2 class="text-left text-2xl font-extrabold leading-tight text-zinc-900">
                @lang('shop::app.customers.forgot-password.title')
            </h2>

            <h4 class="mt-2 text-left text-xs font-medium text-zinc-500">
                @lang('shop::app.customers.forgot-password.forgot-password-text')
            </h4>

            {!! view_render_event('bagisto.shop.customers.forget_password.before') !!}

            <div class="mt-8">
                <x-shop::form :action="route('shop.customers.forgot_password.store')">
                    {!! view_render_event('bagisto.shop.customers.forget_password_form_controls.before') !!}

                    <!-- Email -->
                    <x-shop::form.control-group>
                        <x-shop::form.control-group.control
                            type="email"
                            class="w-full rounded-xl border-zinc-200 bg-white py-3.5 px-4 text-sm text-zinc-900 placeholder:text-zinc-400 focus:border-[#C2E057] focus:ring-2 focus:ring-[#C2E057]/30"
                            name="email"
                            rules="required|email"
                            value=""
                            :label="trans('shop::app.customers.login-form.email')"
                            placeholder="email@example.com"
                            :aria-label="trans('shop::app.customers.login-form.email')"
                            aria-required="true"
                        />

                        <x-shop::form.control-group.error control-name="email" />
                    </x-shop::form.control-group>

                    {!! view_render_event('bagisto.shop.customers.forget_password_form_controls.email.after') !!}

                    <!-- Captcha -->
                    @if (core()->getConfigData('customer.captcha.credentials.status'))
                        <x-shop::form.control-group class="mt-5">
                            {!! \Webkul\Customer\Facades\Captcha::render() !!}

                            <x-shop::form.control-group.error control-name="recaptcha_token" />
                        </x-shop::form.control-group>
                    @endif

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="mt-6 flex w-full items-center justify-center rounded-xl bg-[#C2E057] px-6 py-3.5 text-sm font-semibold text-black shadow-sm transition hover:bg-[#afc94f]"
                    >
                        @lang('shop::app.customers.forgot-password.submit')
                    </button>

                    <p class="mt-5 text-center text-xs text-zinc-500">
                        @lang('shop::app.customers.forgot-password.back')

                        <a
                            href="{{ route('shop.customer.session.index') }}"
                            class="font-semibold text-[#afc94f] hover:underline"
                        >
                            @lang('shop::app.customers.forgot-password.sign-in-button')
                        </a>
                    </p>

                    {!! view_render_event('bagisto.shop.customers.forget_password_form_controls.after') !!}

                </x-shop::form>
            </div>

            {!! view_render_event('bagisto.shop.customers.forget_password.after') !!}
        </div>

        <!-- Privacy Policy, pinned to the very bottom of the page -->
        <a href="#" class="mt-auto pt-10 text-xs font-medium text-zinc-400 transition hover:text-zinc-600 hover:underline">
            Privacy Policy
        </a>
    </div>

    {!! \Webkul\Customer\Facades\Captcha::renderJS() !!}
</x-shop::layouts>