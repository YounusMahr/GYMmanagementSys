<?php

namespace Modules\GlobalSetting\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Modules\GlobalSetting\app\Models\EmailTemplate;
use Modules\GlobalSetting\app\Models\SmsTemplate;
use Modules\GlobalSetting\app\Models\Setting;
use Modules\GlobalSetting\app\Models\WhatsappTemplate;

class EmailSettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }
    public function email_config()
    {
        checkAdminHasPermissionAndThrowException('setting.view');
        $templates = EmailTemplate::all();

        return view('globalsetting::email.email_config', compact('templates'));
    }

    public function update_email_config(Request $request)
    {
        checkAdminHasPermissionAndThrowException('setting.update');
        $request->validate([
            'mail_sender_name'  => 'required',
            'mail_host'         => 'required',
            'mail_sender_email' => 'required',
            'mail_username'     => 'required',
            'mail_password'     => 'required',
            'mail_port'         => 'required',
            'mail_encryption'   => 'required',
        ], [
            'mail_sender_name.required'  => __('Sender name is required'),
            'mail_host.required'         => __('Mail host is required'),
            'mail_sender_email.required' => __('Email is required'),
            'mail_username.required'     => __('Smtp username is required'),
            'mail_password.unique'       => __('Smtp password is required'),
            'mail_port.required'         => __('Mail port is required'),
            'mail_encryption.required'   => __('Mail encryption is required'),
        ]);

        Setting::where('key', 'mail_sender_name')->update(['value' => $request->mail_sender_name]);
        Setting::where('key', 'mail_host')->update(['value' => $request->mail_host]);
        Setting::where('key', 'mail_sender_email')->update(['value' => $request->mail_sender_email]);
        Setting::where('key', 'mail_username')->update(['value' => $request->mail_username]);
        Setting::where('key', 'mail_password')->update(['value' => $request->mail_password]);
        Setting::where('key', 'mail_port')->update(['value' => $request->mail_port]);
        Setting::where('key', 'mail_encryption')->update(['value' => $request->mail_encryption]);

        $setting_config = new GlobalSettingController();
        $setting_config->put_setting_cache();

        $notification = __('Update Successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];

        return redirect()->back()->with($notification);
    }

    public function edit_email_template($id)
    {
        checkAdminHasPermissionAndThrowException('setting.view');
        $template = EmailTemplate::where('id', $id)->first();
        if ($template->name == 'password_reset') {
            return view('globalsetting::email.template.password_reset', compact('template'));
        } elseif ($template->name == 'contact_mail') {
            return view('globalsetting::email.template.contact_mail', compact('template'));
        } elseif ($template->name == 'subscribe_notification') {
            return view('globalsetting::email.template.subscribe_notification', compact('template'));
        } elseif ($template->name == 'user_verification') {
            return view('globalsetting::email.template.user_verification', compact('template'));
        } elseif ($template->name == 'approved_refund') {
            return view('globalsetting::email.template.refund_approval', compact('template'));
        } elseif ($template->name == 'new_refund') {
            return view('globalsetting::email.template.new_refund', compact('template'));
        } elseif ($template->name == 'pending_wallet_payment') {
            return view('globalsetting::email.template.pending_wallet_payment', compact('template'));
        } elseif ($template->name == 'approved_withdraw') {
            return view('globalsetting::email.template.approved_withdraw', compact('template'));
        } elseif ($template->name == 'Order Successfully') {
            return view('globalsetting::email.template.order_success', compact('template'));
        } elseif ($template->name == 'Admin Order Confirmation') {
            return view('globalsetting::email.template.order_success', compact('template'));
        } elseif ($template->name == 'Order Cancel') {
            return view('globalsetting::email.template.order_cancel', compact('template'));
        } elseif ($template->name == 'Order Delivery') {
            return view('globalsetting::email.template.order_cancel', compact('template'));
        } elseif ($template->name == 'Payment Success') {
            return view('globalsetting::email.template.order_cancel', compact('template'));
        } elseif ($template->name == 'Workout Enrolled') {
            return view('globalsetting::email.template.workout_enroll', compact('template'));
        } elseif ($template->name == 'Member Registration') {
            return view('globalsetting::email.template.member_registration', compact('template'));
        } elseif ($template->name == 'Subscription Success') {
            return view('globalsetting::email.template.subscription_success', compact('template'));
        } elseif ($template->name == 'Subscription Expire') {
            return view('globalsetting::email.template.subscription_expire', compact('template'));
        } elseif ($template->name == 'Trial Subscription') {
            return view('globalsetting::email.template.trial_subscription', compact('template'));
        } elseif ($template->name == 'Assign Locker') {
            return view('globalsetting::email.template.assign_locker', compact('template'));
        } elseif ($template->name == 'Locker Status Change') {
            return view('globalsetting::email.template.locker_status', compact('template'));
        } elseif ($template->name == 'Remove Assign Locker') {
            return view('globalsetting::email.template.locker_status', compact('template'));
        } else {
            $notification = __('Something went wrong');
            $notification = ['message' => $notification, 'alert-type' => 'error'];

            return redirect()->back()->with($notification);
        }
    }

    public function update_email_template(Request $request, $id)
    {
        checkAdminHasPermissionAndThrowException('setting.update');
        $rules = [
            'subject' => 'required',
            'message' => 'required',
        ];
        $customMessages = [
            'subject.required' => __('Subject is required'),
            'message.required' => __('Message is required'),
        ];

        $request->validate($rules, $customMessages);

        $template = EmailTemplate::find($id);
        if ($template) {
            $template->subject = $request->subject;
            $template->message = $request->message;
            $template->save();
            $notification = __('Updated Successfully');
            $notification = ['message' => $notification, 'alert-type' => 'success'];

            return redirect()->route('admin.email-configuration')->with($notification);
        } else {
            $notification = __('Something went wrong');
            $notification = ['message' => $notification, 'alert-type' => 'error'];

            return redirect()->back()->with($notification);
        }
    }

    public function sms_gateway_config()
    {
        checkAdminHasPermissionAndThrowException('setting.view');

        try {
            $sms_templates = SmsTemplate::all();
        } catch (\Exception $e) {
            $sms_templates = collect([]);
        }

        return view('globalsetting::messaging.sms_gateway_config', compact('sms_templates'));
    }

    public function update_sms_gateway_config(Request $request)
    {
        checkAdminHasPermissionAndThrowException('setting.update');
        
        $request->validate([
            'sms_gateway_provider' => 'required|in:twilio,nexmo,vonage,messagebird,plivo,bandwidth,aws_sns,sendpk,other',
            'sms_status' => 'required|in:active,inactive',
        ], [
            'sms_gateway_provider.required' => __('SMS Gateway Provider is required'),
            'sms_gateway_provider.in' => __('Invalid SMS Gateway Provider'),
            'sms_status.required' => __('SMS Status is required'),
            'sms_status.in' => __('Invalid SMS Status'),
        ]);

        // Common fields for all providers
        $this->updateOrCreateSetting('sms_gateway_provider', $request->sms_gateway_provider);
        $this->updateOrCreateSetting('sms_status', $request->sms_status);
        $this->updateOrCreateSetting('sms_sender_id', $request->sms_sender_id ?? '');
        $this->updateOrCreateSetting('sms_country_code', $request->sms_country_code ?? '+1');

        // Twilio specific fields
        if ($request->sms_gateway_provider == 'twilio') {
            $request->validate([
                'twilio_account_sid' => 'required',
                'twilio_auth_token' => 'required',
                'twilio_from_number' => 'required',
            ], [
                'twilio_account_sid.required' => __('Twilio Account SID is required'),
                'twilio_auth_token.required' => __('Twilio Auth Token is required'),
                'twilio_from_number.required' => __('Twilio From Number is required'),
            ]);
            $this->updateOrCreateSetting('twilio_account_sid', $request->twilio_account_sid);
            $this->updateOrCreateSetting('twilio_auth_token', $request->twilio_auth_token);
            $this->updateOrCreateSetting('twilio_from_number', $request->twilio_from_number);
            $this->updateOrCreateSetting('twilio_service_sid', $request->twilio_service_sid ?? '');
        }

        // Nexmo/Vonage specific fields
        if ($request->sms_gateway_provider == 'nexmo' || $request->sms_gateway_provider == 'vonage') {
            $request->validate([
                'nexmo_api_key' => 'required',
                'nexmo_api_secret' => 'required',
            ], [
                'nexmo_api_key.required' => __('Nexmo API Key is required'),
                'nexmo_api_secret.required' => __('Nexmo API Secret is required'),
            ]);
            $this->updateOrCreateSetting('nexmo_api_key', $request->nexmo_api_key);
            $this->updateOrCreateSetting('nexmo_api_secret', $request->nexmo_api_secret);
            $this->updateOrCreateSetting('nexmo_from_number', $request->nexmo_from_number ?? '');
        }

        // MessageBird specific fields
        if ($request->sms_gateway_provider == 'messagebird') {
            $request->validate([
                'messagebird_api_key' => 'required',
            ], [
                'messagebird_api_key.required' => __('MessageBird API Key is required'),
            ]);
            $this->updateOrCreateSetting('messagebird_api_key', $request->messagebird_api_key);
            $this->updateOrCreateSetting('messagebird_originator', $request->messagebird_originator ?? '');
        }

        // Plivo specific fields
        if ($request->sms_gateway_provider == 'plivo') {
            $request->validate([
                'plivo_auth_id' => 'required',
                'plivo_auth_token' => 'required',
            ], [
                'plivo_auth_id.required' => __('Plivo Auth ID is required'),
                'plivo_auth_token.required' => __('Plivo Auth Token is required'),
            ]);
            $this->updateOrCreateSetting('plivo_auth_id', $request->plivo_auth_id);
            $this->updateOrCreateSetting('plivo_auth_token', $request->plivo_auth_token);
            $this->updateOrCreateSetting('plivo_from_number', $request->plivo_from_number ?? '');
        }

        // Bandwidth specific fields
        if ($request->sms_gateway_provider == 'bandwidth') {
            $request->validate([
                'bandwidth_user_id' => 'required',
                'bandwidth_api_token' => 'required',
                'bandwidth_api_secret' => 'required',
            ], [
                'bandwidth_user_id.required' => __('Bandwidth User ID is required'),
                'bandwidth_api_token.required' => __('Bandwidth API Token is required'),
                'bandwidth_api_secret.required' => __('Bandwidth API Secret is required'),
            ]);
            $this->updateOrCreateSetting('bandwidth_user_id', $request->bandwidth_user_id);
            $this->updateOrCreateSetting('bandwidth_api_token', $request->bandwidth_api_token);
            $this->updateOrCreateSetting('bandwidth_api_secret', $request->bandwidth_api_secret);
            $this->updateOrCreateSetting('bandwidth_application_id', $request->bandwidth_application_id ?? '');
            $this->updateOrCreateSetting('bandwidth_from_number', $request->bandwidth_from_number ?? '');
        }

        // AWS SNS specific fields
        if ($request->sms_gateway_provider == 'aws_sns') {
            $request->validate([
                'aws_sns_access_key_id' => 'required',
                'aws_sns_secret_access_key' => 'required',
                'aws_sns_region' => 'required',
            ], [
                'aws_sns_access_key_id.required' => __('AWS Access Key ID is required'),
                'aws_sns_secret_access_key.required' => __('AWS Secret Access Key is required'),
                'aws_sns_region.required' => __('AWS Region is required'),
            ]);
            $this->updateOrCreateSetting('aws_sns_access_key_id', $request->aws_sns_access_key_id);
            $this->updateOrCreateSetting('aws_sns_secret_access_key', $request->aws_sns_secret_access_key);
            $this->updateOrCreateSetting('aws_sns_region', $request->aws_sns_region);
            $this->updateOrCreateSetting('aws_sns_sender_id', $request->aws_sns_sender_id ?? '');
        }

        // SendPK specific fields
        if ($request->sms_gateway_provider == 'sendpk') {
            $request->validate([
                'sendpk_api_key' => 'required',
                'sendpk_api_secret' => 'required',
            ], [
                'sendpk_api_key.required' => __('SendPK API Key is required'),
                'sendpk_api_secret.required' => __('SendPK API Secret is required'),
            ]);
            $this->updateOrCreateSetting('sendpk_api_key', $request->sendpk_api_key);
            $this->updateOrCreateSetting('sendpk_api_secret', $request->sendpk_api_secret);
            $this->updateOrCreateSetting('sendpk_sender_id', $request->sendpk_sender_id ?? '');
            $this->updateOrCreateSetting('sendpk_api_url', $request->sendpk_api_url ?? 'https://sendpk.com/api/sms.php');
        }

        // Other/Generic provider fields
        if ($request->sms_gateway_provider == 'other') {
            $this->updateOrCreateSetting('custom_sms_api_url', $request->custom_sms_api_url ?? '');
            $this->updateOrCreateSetting('custom_sms_api_key', $request->custom_sms_api_key ?? '');
            $this->updateOrCreateSetting('custom_sms_api_secret', $request->custom_sms_api_secret ?? '');
            $this->updateOrCreateSetting('custom_sms_username', $request->custom_sms_username ?? '');
            $this->updateOrCreateSetting('custom_sms_password', $request->custom_sms_password ?? '');
            $this->updateOrCreateSetting('custom_sms_from', $request->custom_sms_from ?? '');
        }

        // Optional fields for all providers
        $this->updateOrCreateSetting('sms_test_mode', $request->sms_test_mode ?? 'inactive');
        $this->updateOrCreateSetting('sms_test_number', $request->sms_test_number ?? '');

        $setting_config = new GlobalSettingController();
        $setting_config->put_setting_cache();

        $notification = __('Update Successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];

        return redirect()->back()->with($notification);
    }

    public function edit_sms_template($id)
    {
        checkAdminHasPermissionAndThrowException('setting.view');
        
        try {
            $template = SmsTemplate::findOrFail($id);
        } catch (\Exception $e) {
            $notification = __('Template not found');
            $notification = ['message' => $notification, 'alert-type' => 'error'];
            return redirect()->route('admin.sms-gateway-configuration')->with($notification);
        }

        return view('globalsetting::messaging.template.edit_sms_template', compact('template'));
    }

    public function update_sms_template(Request $request, $id)
    {
        checkAdminHasPermissionAndThrowException('setting.update');
        
        $rules = [
            'message' => 'required',
        ];
        $customMessages = [
            'message.required' => __('Message is required'),
        ];

        $request->validate($rules, $customMessages);

        try {
            $template = SmsTemplate::findOrFail($id);
            if ($template) {
                $template->message = $request->message;
                $template->save();
                $notification = __('Updated Successfully');
                $notification = ['message' => $notification, 'alert-type' => 'success'];

                return redirect()->route('admin.sms-gateway-configuration')->with($notification);
            }
        } catch (\Exception $e) {
            $notification = __('Something went wrong');
            $notification = ['message' => $notification, 'alert-type' => 'error'];
            return redirect()->back()->with($notification);
        }
    }

    public function whatsapp_gateway_config()
    {
        checkAdminHasPermissionAndThrowException('setting.view');

        try {
            $whatsapp_templates = WhatsappTemplate::all();
            $setting_info = Setting::get();
            $setting_array = [];
            foreach ($setting_info as $setting_item) {
                $setting_array[$setting_item->key] = $setting_item->value;
            }
            $setting = (object) $setting_array;
        } catch (\Exception $e) {
            $whatsapp_templates = collect([]);
            $setting = (object) [];
        }

        return view('globalsetting::messaging.whatsapp_gateway_config', compact('whatsapp_templates', 'setting'));
    }

    public function update_whatsapp_gateway_config(Request $request)
    {
        checkAdminHasPermissionAndThrowException('setting.update');
        
        $request->validate([
            'whatsapp_gateway_provider' => 'required|in:twilio,whatsapp_business,messagebird,360dialog,gupshup,chatapi,wati,other',
            'whatsapp_status' => 'required|in:active,inactive',
        ], [
            'whatsapp_gateway_provider.required' => __('WhatsApp Gateway Provider is required'),
            'whatsapp_gateway_provider.in' => __('Invalid WhatsApp Gateway Provider'),
            'whatsapp_status.required' => __('WhatsApp Status is required'),
            'whatsapp_status.in' => __('Invalid WhatsApp Status'),
        ]);

        // Common fields for all providers
        $this->updateOrCreateSetting('whatsapp_gateway_provider', $request->whatsapp_gateway_provider);
        $this->updateOrCreateSetting('whatsapp_status', $request->whatsapp_status);
        $this->updateOrCreateSetting('whatsapp_sender_id', $request->whatsapp_sender_id ?? '');
        $this->updateOrCreateSetting('whatsapp_country_code', $request->whatsapp_country_code ?? '+1');

        // Twilio WhatsApp specific fields
        if ($request->whatsapp_gateway_provider == 'twilio') {
            $request->validate([
                'twilio_whatsapp_account_sid' => 'required',
                'twilio_whatsapp_auth_token' => 'required',
                'twilio_whatsapp_from_number' => 'required',
            ], [
                'twilio_whatsapp_account_sid.required' => __('Twilio Account SID is required'),
                'twilio_whatsapp_auth_token.required' => __('Twilio Auth Token is required'),
                'twilio_whatsapp_from_number.required' => __('Twilio WhatsApp From Number is required'),
            ]);
            $this->updateOrCreateSetting('twilio_whatsapp_account_sid', $request->twilio_whatsapp_account_sid);
            $this->updateOrCreateSetting('twilio_whatsapp_auth_token', $request->twilio_whatsapp_auth_token);
            $this->updateOrCreateSetting('twilio_whatsapp_from_number', $request->twilio_whatsapp_from_number);
            $this->updateOrCreateSetting('twilio_whatsapp_service_sid', $request->twilio_whatsapp_service_sid ?? '');
            $this->updateOrCreateSetting('twilio_whatsapp_content_sid', $request->twilio_whatsapp_content_sid ?? '');
        }

        // WhatsApp Business API (Meta) specific fields
        if ($request->whatsapp_gateway_provider == 'whatsapp_business') {
            $request->validate([
                'whatsapp_business_phone_number_id' => 'required',
                'whatsapp_business_access_token' => 'required',
                'whatsapp_business_verify_token' => 'required',
            ], [
                'whatsapp_business_phone_number_id.required' => __('WhatsApp Business Phone Number ID is required'),
                'whatsapp_business_access_token.required' => __('WhatsApp Business Access Token is required'),
                'whatsapp_business_verify_token.required' => __('WhatsApp Business Verify Token is required'),
            ]);
            $this->updateOrCreateSetting('whatsapp_business_phone_number_id', $request->whatsapp_business_phone_number_id);
            $this->updateOrCreateSetting('whatsapp_business_access_token', $request->whatsapp_business_access_token);
            $this->updateOrCreateSetting('whatsapp_business_verify_token', $request->whatsapp_business_verify_token);
            $this->updateOrCreateSetting('whatsapp_business_app_id', $request->whatsapp_business_app_id ?? '');
            $this->updateOrCreateSetting('whatsapp_business_app_secret', $request->whatsapp_business_app_secret ?? '');
        }

        // MessageBird WhatsApp specific fields
        if ($request->whatsapp_gateway_provider == 'messagebird') {
            $request->validate([
                'messagebird_whatsapp_api_key' => 'required',
            ], [
                'messagebird_whatsapp_api_key.required' => __('MessageBird WhatsApp API Key is required'),
            ]);
            $this->updateOrCreateSetting('messagebird_whatsapp_api_key', $request->messagebird_whatsapp_api_key);
            $this->updateOrCreateSetting('messagebird_whatsapp_channel_id', $request->messagebird_whatsapp_channel_id ?? '');
        }

        // 360dialog specific fields
        if ($request->whatsapp_gateway_provider == '360dialog') {
            $request->validate([
                'dialog360_api_key' => 'required',
            ], [
                'dialog360_api_key.required' => __('360dialog API Key is required'),
            ]);
            $this->updateOrCreateSetting('dialog360_api_key', $request->dialog360_api_key);
            $this->updateOrCreateSetting('dialog360_api_url', $request->dialog360_api_url ?? 'https://waba.360dialog.io/v1');
        }

        // Gupshup specific fields
        if ($request->whatsapp_gateway_provider == 'gupshup') {
            $request->validate([
                'gupshup_api_key' => 'required',
                'gupshup_app_name' => 'required',
            ], [
                'gupshup_api_key.required' => __('Gupshup API Key is required'),
                'gupshup_app_name.required' => __('Gupshup App Name is required'),
            ]);
            $this->updateOrCreateSetting('gupshup_api_key', $request->gupshup_api_key);
            $this->updateOrCreateSetting('gupshup_app_name', $request->gupshup_app_name);
            $this->updateOrCreateSetting('gupshup_api_url', $request->gupshup_api_url ?? 'https://api.gupshup.io/sm/api/v1');
        }

        // ChatAPI specific fields
        if ($request->whatsapp_gateway_provider == 'chatapi') {
            $request->validate([
                'chatapi_api_url' => 'required',
                'chatapi_api_key' => 'required',
            ], [
                'chatapi_api_url.required' => __('ChatAPI URL is required'),
                'chatapi_api_key.required' => __('ChatAPI Key is required'),
            ]);
            $this->updateOrCreateSetting('chatapi_api_url', $request->chatapi_api_url);
            $this->updateOrCreateSetting('chatapi_api_key', $request->chatapi_api_key);
            $this->updateOrCreateSetting('chatapi_instance_id', $request->chatapi_instance_id ?? '');
        }

        // Wati specific fields
        if ($request->whatsapp_gateway_provider == 'wati') {
            $request->validate([
                'wati_api_endpoint' => 'required',
                'wati_api_key' => 'required',
            ], [
                'wati_api_endpoint.required' => __('Wati API Endpoint is required'),
                'wati_api_key.required' => __('Wati API Key is required'),
            ]);
            $this->updateOrCreateSetting('wati_api_endpoint', $request->wati_api_endpoint);
            $this->updateOrCreateSetting('wati_api_key', $request->wati_api_key);
        }

        // Other/Generic provider fields
        if ($request->whatsapp_gateway_provider == 'other') {
            $this->updateOrCreateSetting('custom_whatsapp_api_url', $request->custom_whatsapp_api_url ?? '');
            $this->updateOrCreateSetting('custom_whatsapp_api_key', $request->custom_whatsapp_api_key ?? '');
            $this->updateOrCreateSetting('custom_whatsapp_api_secret', $request->custom_whatsapp_api_secret ?? '');
            $this->updateOrCreateSetting('custom_whatsapp_username', $request->custom_whatsapp_username ?? '');
            $this->updateOrCreateSetting('custom_whatsapp_password', $request->custom_whatsapp_password ?? '');
            $this->updateOrCreateSetting('custom_whatsapp_from', $request->custom_whatsapp_from ?? '');
        }

        // Optional fields for all providers
        $this->updateOrCreateSetting('whatsapp_test_mode', $request->whatsapp_test_mode ?? 'inactive');
        $this->updateOrCreateSetting('whatsapp_test_number', $request->whatsapp_test_number ?? '');

        $setting_config = new GlobalSettingController();
        $setting_config->put_setting_cache();

        $notification = __('Update Successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];

        return redirect()->back()->with($notification);
    }

    public function edit_whatsapp_template($id)
    {
        checkAdminHasPermissionAndThrowException('setting.view');
        
        try {
            $template = WhatsappTemplate::findOrFail($id);
        } catch (\Exception $e) {
            $notification = __('Template not found');
            $notification = ['message' => $notification, 'alert-type' => 'error'];
            return redirect()->route('admin.whatsapp-gateway-configuration')->with($notification);
        }

        return view('globalsetting::messaging.template.edit_whatsapp_template', compact('template'));
    }

    public function update_whatsapp_template(Request $request, $id)
    {
        checkAdminHasPermissionAndThrowException('setting.update');
        
        $rules = [
            'message' => 'required',
        ];
        $customMessages = [
            'message.required' => __('Message is required'),
        ];

        $request->validate($rules, $customMessages);

        try {
            $template = WhatsappTemplate::findOrFail($id);
            if ($template) {
                $template->message = $request->message;
                $template->save();
                $notification = __('Updated Successfully');
                $notification = ['message' => $notification, 'alert-type' => 'success'];

                return redirect()->route('admin.whatsapp-gateway-configuration')->with($notification);
            }
        } catch (\Exception $e) {
            $notification = __('Something went wrong');
            $notification = ['message' => $notification, 'alert-type' => 'error'];
            return redirect()->back()->with($notification);
        }
    }

    public function create_whatsapp_template()
    {
        checkAdminHasPermissionAndThrowException('setting.view');
        return view('globalsetting::messaging.template.create_whatsapp_template');
    }

    public function store_whatsapp_template(Request $request)
    {
        checkAdminHasPermissionAndThrowException('setting.update');

        $rules = [
            'name' => 'required|string|max:255',
            'message' => 'required',
        ];
        $customMessages = [
            'name.required' => __('Name is required'),
            'message.required' => __('Message is required'),
        ];

        $request->validate($rules, $customMessages);

        try {
            $template = new WhatsappTemplate();
            $template->name = str_replace(' ', '_', strtolower($request->name));
            $template->message = $request->message;
            $template->save();
            
            $notification = __('Created Successfully');
            $notification = ['message' => $notification, 'alert-type' => 'success'];

            return redirect()->route('admin.whatsapp-gateway-configuration')->with($notification);
        } catch (\Exception $e) {
            $notification = __('Something went wrong');
            $notification = ['message' => $notification, 'alert-type' => 'error'];
            return redirect()->back()->with($notification);
        }
    }

    public function delete_whatsapp_template($id)
    {
        checkAdminHasPermissionAndThrowException('setting.update');

        try {
            $template = WhatsappTemplate::findOrFail($id);
            $template->delete();

            $notification = __('Deleted Successfully');
            $notification = ['message' => $notification, 'alert-type' => 'success'];

            return redirect()->route('admin.whatsapp-gateway-configuration')->with($notification);
        } catch (\Exception $e) {
            $notification = __('Something went wrong');
            $notification = ['message' => $notification, 'alert-type' => 'error'];
            return redirect()->back()->with($notification);
        }
    }

    public function test_whatsapp_message(Request $request)
    {
        checkAdminHasPermissionAndThrowException('setting.view');
        
        $request->validate([
            'phone_number' => 'required|string',
            'message' => 'required|string',
        ], [
            'phone_number.required' => __('Phone number is required'),
            'message.required' => __('Message is required'),
        ]);

        try {
            $whatsappService = new WhatsappService();
            $result = $whatsappService->sendWhatsappMessage(
                $request->phone_number,
                $request->message
            );

            if ($result['success']) {
                $notification = [
                    'message' => __('WhatsApp test message sent successfully!') . ' Message SID: ' . ($result['message_sid'] ?? 'N/A'),
                    'alert-type' => 'success',
                ];
            } else {
                $notification = [
                    'message' => __('Failed to send WhatsApp message: ') . ($result['message'] ?? 'Unknown error'),
                    'alert-type' => 'error',
                ];
            }

            return redirect()->back()->with($notification);
        } catch (\Exception $e) {
            $notification = [
                'message' => __('Error: ') . $e->getMessage(),
                'alert-type' => 'error',
            ];
            return redirect()->back()->with($notification);
        }
    }

    private function updateOrCreateSetting($key, $value)
    {
        $setting = Setting::where('key', $key)->first();
        if ($setting) {
            $setting->update(['value' => $value]);
        } else {
            Setting::create(['key' => $key, 'value' => $value]);
        }
    }
}
