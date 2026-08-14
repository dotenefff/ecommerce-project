<?php

namespace Webkul\Shop\Http\Controllers\Customer;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Webkul\Customer\Repositories\CustomerRepository;
use Webkul\Shop\Http\Controllers\Controller;
use Webkul\Shop\Http\Requests\Customer\LoginRequest;
use Webkul\Shop\Mail\Customer\EmailVerificationNotification;

class SessionController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(protected CustomerRepository $customerRepository) {}

    /**
     * Display the resource.
     *
     * @return RedirectResponse|View
     */
    public function index()
    {
        if (auth()->guard('customer')->check()) {
            return redirect()->route('shop.home.index');
        }

        return view('shop::customers.sign-in');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function store(LoginRequest $loginRequest)
    {
        $loginField = $loginRequest->filled('email') ? 'email' : 'phone';

        $credentials = [
            $loginField => $loginRequest->input($loginField),
            'password'  => $loginRequest->input('password'),
        ];

        $credentials['channel_id'] = core()->getCurrentChannel()->id;

        if (! auth()->guard('customer')->attempt($credentials)) {
            session()->flash('error', trans('shop::app.customers.login-form.invalid-credentials'));

            return redirect()->back();
        }

        if (! auth()->guard('customer')->user()->status) {
            auth()->guard('customer')->logout();

            session()->flash('warning', trans('shop::app.customers.login-form.not-activated'));

            return redirect()->back();
        }

        if (core()->getConfigData('customer.settings.email.verification')) {
            if (! auth()->guard('customer')->user()->is_verified) {
                $customer = auth()->guard('customer')->user();

                auth()->guard('customer')->logout();

                $customer = $this->customerRepository->update([
                    'token' => md5(uniqid(rand(), true)),
                ], $customer->id);

                try {
                    Mail::queue(new EmailVerificationNotification($customer));

                    Cookie::queue(Cookie::make('enable-resend', 'true', 1));

                    Cookie::queue(Cookie::make('email-for-resend', $customer->email, 1));

                    session()->flash('error', trans('shop::app.customers.login-form.error-verify'));
                } catch (\Exception $e) {
                    report($e);

                    session()->flash('error', trans('shop::app.customers.signup-form.verification-not-sent'));
                }

                return redirect()->route('shop.customer.session.index');
            }
        }

        /**
         * Event passed to prepare cart after login.
         */
        Event::dispatch('customer.after.login', auth()->guard('customer')->user());

        if (core()->getConfigData('customer.settings.login_options.redirected_to_page') == 'account') {
            return redirect()->route('shop.customers.account.profile.index');
        }

        return redirect()->route('shop.home.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return Response
     */
    public function destroy()
    {
        $id = auth()->guard('customer')->user()->id;

        auth()->guard('customer')->logout();

        Event::dispatch('customer.after.logout', $id);

        return redirect()->route('shop.home.index');
    }
}