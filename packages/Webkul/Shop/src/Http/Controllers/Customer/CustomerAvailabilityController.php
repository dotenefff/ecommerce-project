<?php

namespace Webkul\Shop\Http\Controllers\Customer;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Cookie;
use Webkul\Customer\Repositories\CustomerRepository;

class CustomerAvailabilityController extends Controller
{
    public function __construct(protected CustomerRepository $customerRepository) {}

    public function check(Request $request)
    {
        $request->validate([
            'type'  => 'required|in:email,phone',
            'value' => 'required|string',
        ]);

        $value = trim($request->input('value'));

        $customer = $this->customerRepository->findOneByField(
            $request->input('type'),
            $value
        );

        return response()->json([
            'exists' => (bool) $customer,
        ]);
    }

    public function loginByPhone(Request $request)
    {
        $request->validate([
            'phone'    => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = [
            'phone'      => $request->input('phone'),
            'password'   => $request->input('password'),
            'channel_id' => core()->getCurrentChannel()->id,
        ];

        if (! auth()->guard('customer')->attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => trans('shop::app.customers.login-form.invalid-credentials'),
            ], 422);
        }

        $customer = auth()->guard('customer')->user();

        if (! $customer->status) {
            auth()->guard('customer')->logout();

            return response()->json([
                'success' => false,
                'message' => trans('shop::app.customers.login-form.not-activated'),
            ], 422);
        }

        if (! $customer->is_verified) {
            Cookie::queue(Cookie::make('enable-resend', 'true', 1));
            Cookie::queue(Cookie::make('email-for-resend', $customer->email, 1));

            auth()->guard('customer')->logout();

            return response()->json([
                'success' => false,
                'message' => trans('shop::app.customers.login-form.verify-first'),
            ], 422);
        }

        Event::dispatch('customer.after.login', $customer);

        $redirectRoute = core()->getConfigData('customer.settings.login_options.redirected_to_page') == 'account'
            ? 'shop.customers.account.profile.index'
            : 'shop.home.index';

        return response()->json([
            'success'  => true,
            'redirect' => route($redirectRoute),
        ]);
    }
}