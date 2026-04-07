<?php

namespace Modules\BasicPayment\app\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Modules\Currency\app\Models\MultiCurrency;
use Modules\BasicPayment\app\Models\BasicPayment;
use Modules\BasicPayment\app\Models\PaymentGateway;

class BasicPaymentController extends Controller
{
    public function basicpayment()
    {
        checkAdminHasPermissionAndThrowException('basic.payment.view');
        
        // Default values for basic_payment
        $basic_payment_defaults = [
            'stripe_key' => '',
            'stripe_secret' => '',
            'stripe_charge' => '',
            'stripe_status' => 'inactive',
            'stripe_image' => '',
            'paypal_client_id' => '',
            'paypal_secret_key' => '',
            'paypal_charge' => '',
            'paypal_status' => 'inactive',
            'paypal_account_mode' => 'sandbox',
            'paypal_image' => '',
            'bank_information' => '',
            'bank_charge' => '',
            'bank_status' => 'inactive',
            'bank_image' => '',
        ];
        
        try {
        $payment_info = BasicPayment::get();
        $basic_payment = [];
        foreach ($payment_info as $payment_item) {
            $basic_payment[$payment_item->key] = $payment_item->value;
        }
            $basic_payment = array_merge($basic_payment_defaults, $basic_payment);
        $basic_payment = (object) $basic_payment;
        } catch (\Exception $e) {
            $basic_payment = (object) $basic_payment_defaults;
        }

        // Default values for payment_setting
        $payment_setting_defaults = [
            'razorpay_key' => '',
            'razorpay_secret' => '',
            'razorpay_charge' => '',
            'razorpay_status' => 'inactive',
            'razorpay_name' => '',
            'razorpay_description' => '',
            'razorpay_theme_color' => '',
            'razorpay_image' => '',
            'flutterwave_public_key' => '',
            'flutterwave_secret_key' => '',
            'flutterwave_charge' => '',
            'flutterwave_status' => 'inactive',
            'flutterwave_app_name' => '',
            'flutterwave_image' => '',
            'paystack_public_key' => '',
            'paystack_secret_key' => '',
            'paystack_charge' => '',
            'paystack_status' => 'inactive',
            'paystack_image' => '',
            'mollie_key' => '',
            'mollie_charge' => '',
            'mollie_status' => 'inactive',
            'mollie_image' => '',
            'instamojo_account_mode' => 'Sandbox',
            'instamojo_api_key' => '',
            'instamojo_auth_token' => '',
            'instamojo_charge' => '',
            'instamojo_status' => 'inactive',
            'instamojo_image' => '',
        ];

        try {
        $payment_info = PaymentGateway::get();
        $payment_setting = [];
        foreach ($payment_info as $payment_item) {
            $payment_setting[$payment_item->key] = $payment_item->value;
        }
            $payment_setting = array_merge($payment_setting_defaults, $payment_setting);
        $payment_setting = (object) $payment_setting;
        } catch (\Exception $e) {
            $payment_setting = (object) $payment_setting_defaults;
        }

        try {
        $currencies = MultiCurrency::get();
        } catch (\Exception $e) {
            $currencies = collect([]);
        }

        return view('basicpayment::index', compact('payment_setting', 'basic_payment', 'currencies'));
    }

    public function update_stripe(Request $request)
    {
        checkAdminHasPermissionAndThrowException('basic.payment.update');
        $rules = [
            'stripe_key'         => 'required',
            'stripe_secret'      => 'required',
            'stripe_charge'      => 'required|numeric',
        ];
        $customMessages = [
            'stripe_key.required'         => __('Stripe key is required'),
            'stripe_secret.required'      => __('Stripe secret is required'),
            'stripe_charge.required'      => __('Gateway charge is required'),
            'stripe_charge.numeric'       => __('Gateway charge should be numeric'),
        ];

        $request->validate($rules, $customMessages);

        BasicPayment::where('key', 'stripe_key')->update(['value' => $request->stripe_key]);
        BasicPayment::where('key', 'stripe_secret')->update(['value' => $request->stripe_secret]);
        BasicPayment::where('key', 'stripe_charge')->update(['value' => $request->stripe_charge]);
        BasicPayment::where('key', 'stripe_status')->update(['value' => $request->stripe_status]);

        if ($request->file('stripe_image')) {
            $stripe_setting = BasicPayment::where('key', 'stripe_image')->first();
            $file_name = file_upload($request->stripe_image, 'uploads/custom-images/', $stripe_setting->value);
            $stripe_setting->value = $file_name;
            $stripe_setting->save();
        }
        $this->put_basic_payment_cache();

        $notification = __('Update Successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];

        return redirect()->back()->with($notification);
    }

    public function update_paypal(Request $request)
    {
        checkAdminHasPermissionAndThrowException('basic.payment.update');

        $rules = [
            'paypal_client_id'   => 'required',
            'paypal_secret_key'  => 'required',
            'paypal_charge'      => 'required|numeric',
        ];

        $customMessages = [
            'paypal_client_id.required'   => __('Client is required'),
            'paypal_secret_key.required'  => __('Secret key is required'),
            'paypal_charge.required'      => __('Gateway charge is required'),
            'paypal_charge.numeric'       => __('Gateway charge should be numeric'),
        ];

        $request->validate($rules, $customMessages);

        BasicPayment::where('key', 'paypal_client_id')->update(['value' => $request->paypal_client_id]);
        BasicPayment::where('key', 'paypal_secret_key')->update(['value' => $request->paypal_secret_key]);
        BasicPayment::where('key', 'paypal_charge')->update(['value' => $request->paypal_charge]);
        BasicPayment::where('key', 'paypal_status')->update(['value' => $request->paypal_status]);
        BasicPayment::where('key', 'paypal_account_mode')->update(['value' => $request->paypal_account_mode]);

        if ($request->file('paypal_image')) {
            $paypal_setting = BasicPayment::where('key', 'paypal_image')->first();
            $file_name = file_upload($request->paypal_image, 'uploads/custom-images/', $paypal_setting->value);
            $paypal_setting->value = $file_name;
            $paypal_setting->save();
        }
        $this->put_basic_payment_cache();

        $notification = __('Update Successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];

        return redirect()->back()->with($notification);
    }

    public function update_bank_payment(Request $request)
    {
        checkAdminHasPermissionAndThrowException('basic.payment.update');

        $rules = [
            'bank_information' => 'required',
        ];

        $customMessages = [
            'bank_information.required' => __('Bank information is required'),
            'bank_charge.required'      => __('Gateway charge is required'),
            'bank_charge.numeric'       => __('Gateway charge should be numeric'),
        ];

        $request->validate($rules, $customMessages);

        BasicPayment::where('key', 'bank_information')->update(['value' => $request->bank_information]);
        BasicPayment::where('key', 'bank_charge')->update(['value' => 0]);
        BasicPayment::where('key', 'bank_status')->update(['value' => $request->bank_status]);

        if ($request->file('bank_image')) {
            $bank_setting = BasicPayment::where('key', 'bank_image')->first();
            $file_name = file_upload($request->bank_image, 'uploads/custom-images/', $bank_setting->value);
            $bank_setting->value = $file_name;
            $bank_setting->save();
        }

        $this->put_basic_payment_cache();

        $notification = __('Update Successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];

        return redirect()->back()->with($notification);
    }

    private function put_basic_payment_cache()
    {
        $payment_info = BasicPayment::get();
        $basic_payment = [];
        foreach ($payment_info as $payment_item) {
            $basic_payment[$payment_item->key] = $payment_item->value;
        }
        $basic_payment = (object) $basic_payment;
        Cache::put('basic_payment', $basic_payment);
    }
}
