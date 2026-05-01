<?php

namespace Modules\Subscription\app\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Subscription\app\Models\RegistrationFee;

class RegistrationFeeController extends Controller
{
    public function edit()
    {
        $registrationFee = RegistrationFee::first();
        if (!$registrationFee) {
            $registrationFee = RegistrationFee::create(['amount' => 1000]);
        }

        return view('subscription::admin.registration_fee', compact('registrationFee'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
        ]);

        $registrationFee = RegistrationFee::first();
        $registrationFee->update([
            'amount' => $request->amount,
        ]);

        $notification = __('Update Successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];

        return redirect()->back()->with($notification);
    }
}
