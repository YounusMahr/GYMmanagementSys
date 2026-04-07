@extends('admin.master_layout')
@section('title')
    <title>{{ __('SMS Gateway Configuration') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <div class="section-header-back">
                    <a href="{{ route('admin.settings') }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
                </div>
                <h1>{{ __('SMS Gateway Configuration') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item active"><a href="{{ route('admin.settings') }}">{{ __('Settings') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('SMS Gateway Configuration') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <ul class="nav nav-pills flex-column" id="smsTab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active show" id="setting-tab" data-bs-toggle="tab"
                                            href="#setting_tab" role="tab" aria-controls="setting"
                                            aria-selected="true">{{ __('Setting') }}</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="sms-template-tab" data-bs-toggle="tab"
                                            href="#sms_template_tab" role="tab" aria-controls="sms-template"
                                            aria-selected="false">{{ __('SMS Template') }}</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="tab-content" id="myTabContent2">
                                    <div class="tab-pane fade active show" id="setting_tab" role="tabpanel">
                                        <form action="{{ route('admin.update-sms-gateway-configuration') }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="row">
                                        <!-- SMS Gateway Provider -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="sms_gateway_provider">{{ __('SMS Gateway Provider') }} <span class="text-danger">*</span></label>
                                                <select name="sms_gateway_provider" id="sms_gateway_provider" class="form-control select2">
                                                    <option value="">{{ __('Select Provider') }}</option>
                                                    <option value="twilio" {{ ($setting->sms_gateway_provider ?? '') == 'twilio' ? 'selected' : '' }}>{{ __('Twilio') }}</option>
                                                    <option value="nexmo" {{ ($setting->sms_gateway_provider ?? '') == 'nexmo' ? 'selected' : '' }}>{{ __('Nexmo/Vonage') }}</option>
                                                    <option value="messagebird" {{ ($setting->sms_gateway_provider ?? '') == 'messagebird' ? 'selected' : '' }}>{{ __('MessageBird') }}</option>
                                                    <option value="plivo" {{ ($setting->sms_gateway_provider ?? '') == 'plivo' ? 'selected' : '' }}>{{ __('Plivo') }}</option>
                                                    <option value="bandwidth" {{ ($setting->sms_gateway_provider ?? '') == 'bandwidth' ? 'selected' : '' }}>{{ __('Bandwidth') }}</option>
                                                    <option value="aws_sns" {{ ($setting->sms_gateway_provider ?? '') == 'aws_sns' ? 'selected' : '' }}>{{ __('AWS SNS') }}</option>
                                                    <option value="sendpk" {{ ($setting->sms_gateway_provider ?? '') == 'sendpk' ? 'selected' : '' }}>{{ __('SendPK') }}</option>
                                                    <option value="other" {{ ($setting->sms_gateway_provider ?? '') == 'other' ? 'selected' : '' }}>{{ __('Other/Custom') }}</option>
                                                </select>
                                                @error('sms_gateway_provider')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- SMS Status -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="sms_status">{{ __('Status') }} <span class="text-danger">*</span></label>
                                                <select name="sms_status" id="sms_status" class="form-control">
                                                    <option value="active" {{ ($setting->sms_status ?? 'inactive') == 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                                                    <option value="inactive" {{ ($setting->sms_status ?? 'inactive') == 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                                                </select>
                                                @error('sms_status')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Common Fields -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="sms_sender_id">{{ __('Sender ID') }}</label>
                                                <input type="text" name="sms_sender_id" id="sms_sender_id" 
                                                    value="{{ $setting->sms_sender_id ?? '' }}" class="form-control" 
                                                    placeholder="{{ __('Enter Sender ID') }}">
                                                <small class="text-muted">{{ __('The name or number that appears as the sender') }}</small>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="sms_country_code">{{ __('Default Country Code') }}</label>
                                                <input type="text" name="sms_country_code" id="sms_country_code" 
                                                    value="{{ $setting->sms_country_code ?? '+1' }}" class="form-control" 
                                                    placeholder="+1">
                                                <small class="text-muted">{{ __('Default country code for phone numbers') }}</small>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Twilio Configuration -->
                                    <div id="twilio_config" class="gateway-config" style="display: none;">
                                        <div class="section-title mt-4 mb-3">{{ __('Twilio Configuration') }}</div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="twilio_account_sid">{{ __('Account SID') }} <span class="text-danger">*</span></label>
                                                    @if (env('APP_MODE') == 'DEMO')
                                                        <input type="text" name="twilio_account_sid" id="twilio_account_sid" 
                                                            value="ACxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx" class="form-control">
                                                    @else
                                                        <input type="text" name="twilio_account_sid" id="twilio_account_sid" 
                                                            value="{{ $setting->twilio_account_sid ?? '' }}" class="form-control">
                                                    @endif
                                                    @error('twilio_account_sid')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="twilio_auth_token">{{ __('Auth Token') }} <span class="text-danger">*</span></label>
                                                    @if (env('APP_MODE') == 'DEMO')
                                                        <input type="text" name="twilio_auth_token" id="twilio_auth_token" 
                                                            value="your_auth_token" class="form-control">
                                                    @else
                                                        <input type="text" name="twilio_auth_token" id="twilio_auth_token" 
                                                            value="{{ $setting->twilio_auth_token ?? '' }}" class="form-control">
                                                    @endif
                                                    @error('twilio_auth_token')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="twilio_from_number">{{ __('From Number') }} <span class="text-danger">*</span></label>
                                                    <input type="text" name="twilio_from_number" id="twilio_from_number" 
                                                        value="{{ $setting->twilio_from_number ?? '' }}" class="form-control" 
                                                        placeholder="+1234567890">
                                                    @error('twilio_from_number')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="twilio_service_sid">{{ __('Service SID') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="twilio_service_sid" id="twilio_service_sid" 
                                                        value="{{ $setting->twilio_service_sid ?? '' }}" class="form-control" 
                                                        placeholder="{{ __('For Messaging Service') }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Nexmo/Vonage Configuration -->
                                    <div id="nexmo_config" class="gateway-config" style="display: none;">
                                        <div class="section-title mt-4 mb-3">{{ __('Nexmo/Vonage Configuration') }}</div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="nexmo_api_key">{{ __('API Key') }} <span class="text-danger">*</span></label>
                                                    @if (env('APP_MODE') == 'DEMO')
                                                        <input type="text" name="nexmo_api_key" id="nexmo_api_key" 
                                                            value="your_api_key" class="form-control">
                                                    @else
                                                        <input type="text" name="nexmo_api_key" id="nexmo_api_key" 
                                                            value="{{ $setting->nexmo_api_key ?? '' }}" class="form-control">
                                                    @endif
                                                    @error('nexmo_api_key')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="nexmo_api_secret">{{ __('API Secret') }} <span class="text-danger">*</span></label>
                                                    @if (env('APP_MODE') == 'DEMO')
                                                        <input type="text" name="nexmo_api_secret" id="nexmo_api_secret" 
                                                            value="your_api_secret" class="form-control">
                                                    @else
                                                        <input type="text" name="nexmo_api_secret" id="nexmo_api_secret" 
                                                            value="{{ $setting->nexmo_api_secret ?? '' }}" class="form-control">
                                                    @endif
                                                    @error('nexmo_api_secret')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="nexmo_from_number">{{ __('From Number') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="nexmo_from_number" id="nexmo_from_number" 
                                                        value="{{ $setting->nexmo_from_number ?? '' }}" class="form-control" 
                                                        placeholder="SMS Gateway">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- MessageBird Configuration -->
                                    <div id="messagebird_config" class="gateway-config" style="display: none;">
                                        <div class="section-title mt-4 mb-3">{{ __('MessageBird Configuration') }}</div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="messagebird_api_key">{{ __('API Key') }} <span class="text-danger">*</span></label>
                                                    @if (env('APP_MODE') == 'DEMO')
                                                        <input type="text" name="messagebird_api_key" id="messagebird_api_key" 
                                                            value="your_api_key" class="form-control">
                                                    @else
                                                        <input type="text" name="messagebird_api_key" id="messagebird_api_key" 
                                                            value="{{ $setting->messagebird_api_key ?? '' }}" class="form-control">
                                                    @endif
                                                    @error('messagebird_api_key')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="messagebird_originator">{{ __('Originator') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="messagebird_originator" id="messagebird_originator" 
                                                        value="{{ $setting->messagebird_originator ?? '' }}" class="form-control" 
                                                        placeholder="{{ __('Sender name or number') }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Plivo Configuration -->
                                    <div id="plivo_config" class="gateway-config" style="display: none;">
                                        <div class="section-title mt-4 mb-3">{{ __('Plivo Configuration') }}</div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="plivo_auth_id">{{ __('Auth ID') }} <span class="text-danger">*</span></label>
                                                    @if (env('APP_MODE') == 'DEMO')
                                                        <input type="text" name="plivo_auth_id" id="plivo_auth_id" 
                                                            value="your_auth_id" class="form-control">
                                                    @else
                                                        <input type="text" name="plivo_auth_id" id="plivo_auth_id" 
                                                            value="{{ $setting->plivo_auth_id ?? '' }}" class="form-control">
                                                    @endif
                                                    @error('plivo_auth_id')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="plivo_auth_token">{{ __('Auth Token') }} <span class="text-danger">*</span></label>
                                                    @if (env('APP_MODE') == 'DEMO')
                                                        <input type="text" name="plivo_auth_token" id="plivo_auth_token" 
                                                            value="your_auth_token" class="form-control">
                                                    @else
                                                        <input type="text" name="plivo_auth_token" id="plivo_auth_token" 
                                                            value="{{ $setting->plivo_auth_token ?? '' }}" class="form-control">
                                                    @endif
                                                    @error('plivo_auth_token')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="plivo_from_number">{{ __('From Number') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="plivo_from_number" id="plivo_from_number" 
                                                        value="{{ $setting->plivo_from_number ?? '' }}" class="form-control" 
                                                        placeholder="+1234567890">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Bandwidth Configuration -->
                                    <div id="bandwidth_config" class="gateway-config" style="display: none;">
                                        <div class="section-title mt-4 mb-3">{{ __('Bandwidth Configuration') }}</div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="bandwidth_user_id">{{ __('User ID') }} <span class="text-danger">*</span></label>
                                                    <input type="text" name="bandwidth_user_id" id="bandwidth_user_id" 
                                                        value="{{ $setting->bandwidth_user_id ?? '' }}" class="form-control">
                                                    @error('bandwidth_user_id')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="bandwidth_api_token">{{ __('API Token') }} <span class="text-danger">*</span></label>
                                                    <input type="text" name="bandwidth_api_token" id="bandwidth_api_token" 
                                                        value="{{ $setting->bandwidth_api_token ?? '' }}" class="form-control">
                                                    @error('bandwidth_api_token')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="bandwidth_api_secret">{{ __('API Secret') }} <span class="text-danger">*</span></label>
                                                    <input type="text" name="bandwidth_api_secret" id="bandwidth_api_secret" 
                                                        value="{{ $setting->bandwidth_api_secret ?? '' }}" class="form-control">
                                                    @error('bandwidth_api_secret')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="bandwidth_application_id">{{ __('Application ID') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="bandwidth_application_id" id="bandwidth_application_id" 
                                                        value="{{ $setting->bandwidth_application_id ?? '' }}" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="bandwidth_from_number">{{ __('From Number') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="bandwidth_from_number" id="bandwidth_from_number" 
                                                        value="{{ $setting->bandwidth_from_number ?? '' }}" class="form-control" 
                                                        placeholder="+1234567890">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- AWS SNS Configuration -->
                                    <div id="aws_sns_config" class="gateway-config" style="display: none;">
                                        <div class="section-title mt-4 mb-3">{{ __('AWS SNS Configuration') }}</div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="aws_sns_access_key_id">{{ __('Access Key ID') }} <span class="text-danger">*</span></label>
                                                    @if (env('APP_MODE') == 'DEMO')
                                                        <input type="text" name="aws_sns_access_key_id" id="aws_sns_access_key_id" 
                                                            value="AKIAIOSFODNN7EXAMPLE" class="form-control">
                                                    @else
                                                        <input type="text" name="aws_sns_access_key_id" id="aws_sns_access_key_id" 
                                                            value="{{ $setting->aws_sns_access_key_id ?? '' }}" class="form-control">
                                                    @endif
                                                    @error('aws_sns_access_key_id')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="aws_sns_secret_access_key">{{ __('Secret Access Key') }} <span class="text-danger">*</span></label>
                                                    @if (env('APP_MODE') == 'DEMO')
                                                        <input type="text" name="aws_sns_secret_access_key" id="aws_sns_secret_access_key" 
                                                            value="wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY" class="form-control">
                                                    @else
                                                        <input type="text" name="aws_sns_secret_access_key" id="aws_sns_secret_access_key" 
                                                            value="{{ $setting->aws_sns_secret_access_key ?? '' }}" class="form-control">
                                                    @endif
                                                    @error('aws_sns_secret_access_key')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="aws_sns_region">{{ __('Region') }} <span class="text-danger">*</span></label>
                                                    <select name="aws_sns_region" id="aws_sns_region" class="form-control">
                                                        <option value="us-east-1" {{ ($setting->aws_sns_region ?? '') == 'us-east-1' ? 'selected' : '' }}>US East (N. Virginia)</option>
                                                        <option value="us-west-2" {{ ($setting->aws_sns_region ?? '') == 'us-west-2' ? 'selected' : '' }}>US West (Oregon)</option>
                                                        <option value="eu-west-1" {{ ($setting->aws_sns_region ?? '') == 'eu-west-1' ? 'selected' : '' }}>EU (Ireland)</option>
                                                        <option value="ap-southeast-1" {{ ($setting->aws_sns_region ?? '') == 'ap-southeast-1' ? 'selected' : '' }}>Asia Pacific (Singapore)</option>
                                                    </select>
                                                    @error('aws_sns_region')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="aws_sns_sender_id">{{ __('Sender ID') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="aws_sns_sender_id" id="aws_sns_sender_id" 
                                                        value="{{ $setting->aws_sns_sender_id ?? '' }}" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- SendPK Configuration -->
                                    <div id="sendpk_config" class="gateway-config" style="display: none;">
                                        <div class="section-title mt-4 mb-3">{{ __('SendPK Configuration') }}</div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="sendpk_api_key">{{ __('API Key') }} <span class="text-danger">*</span></label>
                                                    @if (env('APP_MODE') == 'DEMO')
                                                        <input type="text" name="sendpk_api_key" id="sendpk_api_key" 
                                                            value="your_api_key" class="form-control">
                                                    @else
                                                        <input type="text" name="sendpk_api_key" id="sendpk_api_key" 
                                                            value="{{ $setting->sendpk_api_key ?? '' }}" class="form-control">
                                                    @endif
                                                    @error('sendpk_api_key')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="sendpk_api_secret">{{ __('API Secret') }} <span class="text-danger">*</span></label>
                                                    @if (env('APP_MODE') == 'DEMO')
                                                        <input type="text" name="sendpk_api_secret" id="sendpk_api_secret" 
                                                            value="your_api_secret" class="form-control">
                                                    @else
                                                        <input type="text" name="sendpk_api_secret" id="sendpk_api_secret" 
                                                            value="{{ $setting->sendpk_api_secret ?? '' }}" class="form-control">
                                                    @endif
                                                    @error('sendpk_api_secret')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="sendpk_sender_id">{{ __('Sender ID') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="sendpk_sender_id" id="sendpk_sender_id" 
                                                        value="{{ $setting->sendpk_sender_id ?? '' }}" class="form-control" 
                                                        placeholder="{{ __('Sender name or number') }}">
                                                    <small class="text-muted">{{ __('The name or number that appears as the sender') }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="sendpk_api_url">{{ __('API URL') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="sendpk_api_url" id="sendpk_api_url" 
                                                        value="{{ $setting->sendpk_api_url ?? 'https://sendpk.com/api/sms.php' }}" class="form-control" 
                                                        placeholder="https://sendpk.com/api/sms.php">
                                                    <small class="text-muted">{{ __('SendPK API endpoint URL') }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Custom/Other Configuration -->
                                    <div id="other_config" class="gateway-config" style="display: none;">
                                        <div class="section-title mt-4 mb-3">{{ __('Custom SMS Gateway Configuration') }}</div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="custom_sms_api_url">{{ __('API URL') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="custom_sms_api_url" id="custom_sms_api_url" 
                                                        value="{{ $setting->custom_sms_api_url ?? '' }}" class="form-control" 
                                                        placeholder="https://api.example.com/sms">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="custom_sms_api_key">{{ __('API Key') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="custom_sms_api_key" id="custom_sms_api_key" 
                                                        value="{{ $setting->custom_sms_api_key ?? '' }}" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="custom_sms_api_secret">{{ __('API Secret') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="custom_sms_api_secret" id="custom_sms_api_secret" 
                                                        value="{{ $setting->custom_sms_api_secret ?? '' }}" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="custom_sms_username">{{ __('Username') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="custom_sms_username" id="custom_sms_username" 
                                                        value="{{ $setting->custom_sms_username ?? '' }}" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="custom_sms_password">{{ __('Password') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="custom_sms_password" id="custom_sms_password" 
                                                        value="{{ $setting->custom_sms_password ?? '' }}" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="custom_sms_from">{{ __('From') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="custom_sms_from" id="custom_sms_from" 
                                                        value="{{ $setting->custom_sms_from ?? '' }}" class="form-control" 
                                                        placeholder="{{ __('Sender name or number') }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Optional/Advanced Settings -->
                                    <div class="section-title mt-4 mb-3">{{ __('Advanced Settings') }}</div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="d-flex align-items-center">
                                                    <input type="hidden" value="inactive" name="sms_test_mode" class="custom-switch-input">
                                                    <input type="checkbox" value="active" name="sms_test_mode" class="custom-switch-input"
                                                        {{ ($setting->sms_test_mode ?? 'inactive') == 'active' ? 'checked' : '' }}>
                                                    <span class="custom-switch-indicator"></span>
                                                    <span class="custom-switch-description">{{ __('Test Mode') }}</span>
                                                </label>
                                                <small class="text-muted">{{ __('Enable test mode to send SMS without actual delivery') }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="sms_test_number">{{ __('Test Number') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                <input type="text" name="sms_test_number" id="sms_test_number" 
                                                    value="{{ $setting->sms_test_number ?? '' }}" class="form-control" 
                                                    placeholder="+1234567890">
                                                <small class="text-muted">{{ __('Phone number for testing SMS delivery') }}</small>
                                            </div>
                                        </div>
                                    </div>

                                    <x-admin.update-button :text="__('Update')"></x-admin.update-button>
                                </form>
                                    </div>
                                    <div class="tab-pane fade" id="sms_template_tab" role="tabpanel">
                                        <div class="table-responsive table-invoice">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('SN') }}</th>
                                                        <th>{{ __('SMS Template') }}</th>
                                                        <th>{{ __('Message Preview') }}</th>
                                                        <th>{{ __('Action') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($sms_templates as $index => $item)
                                                        @php
                                                            $name = str_replace('_', ' ', $item->name);
                                                            $name = ucwords($name);
                                                            $messagePreview = mb_substr(strip_tags($item->message), 0, 80);
                                                            if (mb_strlen(strip_tags($item->message)) > 80) {
                                                                $messagePreview .= '...';
                                                            }
                                                        @endphp
                                                        <tr>
                                                            <td>{{ ++$index }}</td>
                                                            <td>{{ $name }}</td>
                                                            <td>{{ $messagePreview }}</td>
                                                            <td>
                                                                <a href="{{ route('admin.edit-sms-template', $item->id) }}"
                                                                    class="btn btn-success btn-sm"><i
                                                                        class="fas fa-edit"></i></a>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="4" class="text-center">{{ __('No SMS Templates found') }}</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            "use strict";
            
            // Tab management
            var activeTab = localStorage.getItem('smsActiveTab');
            if (activeTab) {
                $('#smsTab a[href="#' + activeTab + '"]').tab('show');
            } else {
                $('#smsTab a:first').tab('show');
            }

            $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                var newTab = $(e.target).attr('href').substring(1);
                localStorage.setItem('smsActiveTab', newTab);
            });
            
            // Show/hide gateway-specific configuration based on selected provider
            function toggleGatewayConfig() {
                var provider = $('#sms_gateway_provider').val();
                
                // Hide all gateway configs
                $('.gateway-config').hide();
                
                // Show selected gateway config
                if (provider) {
                    if (provider === 'nexmo' || provider === 'vonage') {
                        $('#nexmo_config').show();
                    } else {
                        $('#' + provider + '_config').show();
                    }
                }
            }
            
            // Initial toggle
            toggleGatewayConfig();
            
            // Toggle on provider change
            $('#sms_gateway_provider').on('change', function() {
                toggleGatewayConfig();
            });
        });
    </script>
@endpush

