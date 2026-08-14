<!-- SEO Meta Content -->
@push('meta')
    <meta
        name="description"
        content="@lang('shop::app.customers.reset-password.title')"
    />

    <meta
        name="keywords"
        content="@lang('shop::app.customers.reset-password.title')"
    />
@endPush

<x-shop::layouts
    :has-header="false"
    :has-feature="false"
    :has-footer="false"
>
    <!-- Page Title -->
    <x-slot:title>
        @lang('shop::app.customers.reset-password.title')
    </x-slot>

    <div class="flex min-h-screen w-full flex-col items-center bg-white px-6 py-10">

        {!! view_render_event('bagisto.shop.customers.reset_password.logo.before') !!}

        <!-- Logo -->
        <a href="{{ route('shop.home.index') }}">
            <img
                src="{{ core()->getCurrentChannel()->logo_url ?? asset('images/logo.svg') }}"
                alt="{{ config('app.name') }}"
                width="131"
                height="29"
            >
        </a>

        {!! view_render_event('bagisto.shop.customers.reset_password.logo.after') !!}

        <!-- Vertically centered content -->
        <div class="flex w-full max-w-[400px] flex-1 flex-col justify-center">

            <h2 class="text-left text-2xl font-extrabold leading-tight text-zinc-900">
                @lang('shop::app.customers.reset-password.title')
            </h2>

            <h4 class="mt-2 text-left text-xs font-medium text-zinc-500">
                Choose a new password for your account
            </h4>

            {!! view_render_event('bagisto.shop.customers.reset_password.before') !!}

            <div class="mt-8">
                <x-shop::form :action="route('shop.customers.reset_password.store')">
                    <x-shop::form.control-group.control
                        type="hidden"
                        name="token"
                        :value="$token"
                    />

                    {!! view_render_event('bagisto.shop.customers.reset_password_form_controls.before') !!}

                    <!-- Email (locked -- this reset link was issued for a
                         specific address; the customer shouldn't be able
                         to redirect their password reset to a different
                         account by editing this field) -->
                    <x-shop::form.control-group>
                        <x-shop::form.control-group.control
                            type="email"
                            class="w-full cursor-not-allowed rounded-xl border-zinc-200 bg-zinc-50 py-3.5 px-4 text-sm text-zinc-500"
                            id="email"
                            name="email"
                            rules="required|email"
                            :value="$email ?? old('email')"
                            readonly
                            :label="trans('shop::app.customers.reset-password.email')"
                            placeholder="email@example.com"
                            :aria-label="trans('shop::app.customers.reset-password.email')"
                            aria-required="true"
                        />

                        <x-shop::form.control-group.error control-name="email" />
                    </x-shop::form.control-group>

                    <!-- Password -->
                    <x-shop::form.control-group class="mt-3">
                        <x-shop::form.control-group.control
                            type="password"
                            class="w-full rounded-xl border-zinc-200 bg-white py-3.5 px-4 text-sm text-zinc-900 placeholder:text-zinc-400 focus:border-[#C2E057] focus:ring-2 focus:ring-[#C2E057]/30"
                            name="password"
                            rules="required|min:6"
                            value=""
                            autocomplete="new-password"
                            :label="trans('shop::app.customers.reset-password.password')"
                            :placeholder="trans('shop::app.customers.reset-password.password')"
                            ref="password"
                            :aria-label="trans('shop::app.customers.reset-password.password')"
                            aria-required="true"
                        />

                        <x-shop::form.control-group.error control-name="password" />
                    </x-shop::form.control-group>

                    <!-- Confirm Password -->
                    <x-shop::form.control-group class="mt-3">
                        <x-shop::form.control-group.control
                            type="password"
                            class="w-full rounded-xl border-zinc-200 bg-white py-3.5 px-4 text-sm text-zinc-900 placeholder:text-zinc-400 focus:border-[#C2E057] focus:ring-2 focus:ring-[#C2E057]/30"
                            name="password_confirmation"
                            rules="confirmed:@password"
                            value=""
                            autocomplete="new-password"
                            :label="trans('shop::app.customers.reset-password.confirm-password')"
                            :placeholder="trans('shop::app.customers.reset-password.confirm-password')"
                            :aria-label="trans('shop::app.customers.reset-password.confirm-password')"
                            aria-required="true"
                        />

                        <x-shop::form.control-group.error control-name="password" />
                    </x-shop::form.control-group>

                    {!! view_render_event('bagisto.shop.customers.reset_password_form_controls.after') !!}

                    {!! view_render_event('bagisto.shop.customers.reset_password.submit_button.before') !!}

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="mt-6 flex w-full items-center justify-center rounded-xl bg-[#C2E057] px-6 py-3.5 text-sm font-semibold text-black shadow-sm transition hover:bg-[#afc94f]"
                    >
                        @lang('shop::app.customers.reset-password.submit-btn-title')
                    </button>

                    {!! view_render_event('bagisto.shop.customers.reset_password.submit_button.after') !!}
                </x-shop::form>
            </div>

            {!! view_render_event('bagisto.shop.customers.reset_password.after') !!}
        </div>

        <!-- Privacy Policy, pinned to the very bottom of the page -->
        <a href="#" class="mt-auto pt-10 text-xs font-medium text-zinc-400 transition hover:text-zinc-600 hover:underline">
            Privacy Policy
        </a>
    </div>
</x-shop::layouts>