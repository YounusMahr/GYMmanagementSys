@extends('admin.master_layout')
@section('title')
    <title>{{ __('WhatsApp Gateway Configuration') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <div class="section-header-back">
                    <a href="{{ route('admin.settings') }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
                </div>
                <h1>{{ __('WhatsApp Gateway Configuration') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item active"><a href="{{ route('admin.settings') }}">{{ __('Settings') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('WhatsApp Gateway Configuration') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <ul class="nav nav-pills flex-column" id="whatsappTab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active show" id="setting-tab" data-bs-toggle="tab"
                                            href="#setting_tab" role="tab" aria-controls="setting"
                                            aria-selected="true">{{ __('Setting') }}</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="whatsapp-template-tab" data-bs-toggle="tab"
                                            href="#whatsapp_template_tab" role="tab" aria-controls="whatsapp-template"
                                            aria-selected="false">{{ __('WhatsApp Template') }}</a>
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
                                        <form action="{{ route('admin.update-whatsapp-gateway-configuration') }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="row">
                                        <!-- WhatsApp Gateway Provider -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="whatsapp_gateway_provider">{{ __('WhatsApp Gateway Provider') }} <span class="text-danger">*</span></label>
                                                <select name="whatsapp_gateway_provider" id="whatsapp_gateway_provider" class="form-control select2">
                                                    <option value="">{{ __('Select Provider') }}</option>
                                                    <option value="twilio" {{ ($setting->whatsapp_gateway_provider ?? '') == 'twilio' ? 'selected' : '' }}>{{ __('Twilio WhatsApp') }}</option>
                                                    <option value="whatsapp_business" {{ ($setting->whatsapp_gateway_provider ?? '') == 'whatsapp_business' ? 'selected' : '' }}>{{ __('WhatsApp Business API (Meta)') }}</option>
                                                    <option value="messagebird" {{ ($setting->whatsapp_gateway_provider ?? '') == 'messagebird' ? 'selected' : '' }}>{{ __('MessageBird') }}</option>
                                                    <option value="360dialog" {{ ($setting->whatsapp_gateway_provider ?? '') == '360dialog' ? 'selected' : '' }}>{{ __('360dialog') }}</option>
                                                    <option value="gupshup" {{ ($setting->whatsapp_gateway_provider ?? '') == 'gupshup' ? 'selected' : '' }}>{{ __('Gupshup') }}</option>
                                                    <option value="chatapi" {{ ($setting->whatsapp_gateway_provider ?? '') == 'chatapi' ? 'selected' : '' }}>{{ __('ChatAPI') }}</option>
                                                    <option value="wati" {{ ($setting->whatsapp_gateway_provider ?? '') == 'wati' ? 'selected' : '' }}>{{ __('Wati') }}</option>
                                                    <option value="other" {{ ($setting->whatsapp_gateway_provider ?? '') == 'other' ? 'selected' : '' }}>{{ __('Other/Custom') }}</option>
                                                </select>
                                                @error('whatsapp_gateway_provider')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- WhatsApp Status -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="whatsapp_status">{{ __('Status') }} <span class="text-danger">*</span></label>
                                                <select name="whatsapp_status" id="whatsapp_status" class="form-control">
                                                    <option value="active" {{ ($setting->whatsapp_status ?? 'inactive') == 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                                                    <option value="inactive" {{ ($setting->whatsapp_status ?? 'inactive') == 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                                                </select>
                                                @error('whatsapp_status')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Common Fields -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="whatsapp_sender_id">{{ __('Sender ID') }}</label>
                                                <input type="text" name="whatsapp_sender_id" id="whatsapp_sender_id" 
                                                    value="{{ $setting->whatsapp_sender_id ?? '' }}" class="form-control" 
                                                    placeholder="{{ __('Enter Sender ID') }}">
                                                <small class="text-muted">{{ __('The name or number that appears as the sender') }}</small>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="whatsapp_country_code">{{ __('Default Country Code') }}</label>
                                                <input type="text" name="whatsapp_country_code" id="whatsapp_country_code" 
                                                    value="{{ $setting->whatsapp_country_code ?? '+1' }}" class="form-control" 
                                                    placeholder="+1">
                                                <small class="text-muted">{{ __('Default country code for phone numbers') }}</small>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Twilio WhatsApp Configuration -->
                                    <div id="twilio_config" class="gateway-config" style="display: none;">
                                        <div class="section-title mt-4 mb-3">{{ __('Twilio WhatsApp Configuration') }}</div>
                                        
                                        <!-- Production Messaging Instructions -->
                                        <div class="alert alert-info">
                                            <h6><i class="fas fa-info-circle"></i> {{ __('Production Messaging Requirements') }}</h6>
                                            <p class="mb-2">{{ __('To send WhatsApp messages to ANY number (not just sandbox-verified), you need:') }}</p>
                                            <ol class="mb-0">
                                                <li>{{ __('Get your WhatsApp Sender status to "Online" in Twilio Console') }} 
                                                    <a href="https://console.twilio.com/us1/develop/sms/senders/whatsapp-senders" target="_blank" class="text-primary">
                                                        <i class="fas fa-external-link-alt"></i> {{ __('Manage Senders') }}
                                                    </a>
                                                </li>
                                                <li>{{ __('Create and approve WhatsApp templates using Content Template Builder') }}
                                                    <a href="https://console.twilio.com/us1/develop/sms/content-template-builder" target="_blank" class="text-primary">
                                                        <i class="fas fa-external-link-alt"></i> {{ __('Content Template Builder') }}
                                                    </a>
                                                </li>
                                                <li>{{ __('Enter the Content SID (Template ID) below') }}</li>
                                            </ol>
                                            <p class="mt-2 mb-0"><strong>{{ __('Note:') }}</strong> {{ __('Without Content SID, messages can only be sent to sandbox-verified numbers.') }}</p>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="twilio_whatsapp_account_sid">{{ __('Account SID') }} <span class="text-danger">*</span></label>
                                                    @if (env('APP_MODE') == 'DEMO')
                                                        <input type="text" name="twilio_whatsapp_account_sid" id="twilio_whatsapp_account_sid" 
                                                            value="ACxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx" class="form-control">
                                                    @else
                                                        <input type="text" name="twilio_whatsapp_account_sid" id="twilio_whatsapp_account_sid" 
                                                            value="{{ $setting->twilio_whatsapp_account_sid ?? '' }}" class="form-control">
                                                    @endif
                                                    @error('twilio_whatsapp_account_sid')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="twilio_whatsapp_auth_token">{{ __('Auth Token') }} <span class="text-danger">*</span></label>
                                                    @if (env('APP_MODE') == 'DEMO')
                                                        <input type="text" name="twilio_whatsapp_auth_token" id="twilio_whatsapp_auth_token" 
                                                            value="your_auth_token" class="form-control">
                                                    @else
                                                        <input type="text" name="twilio_whatsapp_auth_token" id="twilio_whatsapp_auth_token" 
                                                            value="{{ $setting->twilio_whatsapp_auth_token ?? '' }}" class="form-control">
                                                    @endif
                                                    @error('twilio_whatsapp_auth_token')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="twilio_whatsapp_from_number">{{ __('WhatsApp From Number') }} <span class="text-danger">*</span></label>
                                                    <input type="text" name="twilio_whatsapp_from_number" id="twilio_whatsapp_from_number" 
                                                        value="{{ $setting->twilio_whatsapp_from_number ?? '' }}" class="form-control" 
                                                        placeholder="whatsapp:+15558536317">
                                                    <small class="text-muted">
                                                        {{ __('Format: whatsapp:+1234567890') }}<br>
                                                        <i class="fas fa-info-circle"></i> 
                                                        {{ __('Use your production WhatsApp number (e.g., +15558536317). Sandbox number (+14155238886) only works with verified numbers.') }}
                                                    </small>
                                                    @error('twilio_whatsapp_from_number')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="twilio_whatsapp_service_sid">{{ __('Service SID') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="twilio_whatsapp_service_sid" id="twilio_whatsapp_service_sid" 
                                                        value="{{ $setting->twilio_whatsapp_service_sid ?? '' }}" class="form-control" 
                                                        placeholder="{{ __('For Messaging Service') }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="twilio_whatsapp_content_sid">{{ __('Default Content SID') }} <span class="text-danger">*</span> <span class="text-muted">({{ __('Required for Production') }})</span></label>
                                                    <input type="text" name="twilio_whatsapp_content_sid" id="twilio_whatsapp_content_sid" 
                                                        value="{{ $setting->twilio_whatsapp_content_sid ?? '' }}" class="form-control" 
                                                        placeholder="HXb5b62575e6e4ff6129ad7c8efe1f983e">
                                                    <small class="text-muted">
                                                        <i class="fas fa-info-circle"></i> 
                                                        {{ __('Required to send to any number. Get this from your approved template in Twilio Content Template Builder.') }}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- WhatsApp Business API (Meta) Configuration -->
                                    <div id="whatsapp_business_config" class="gateway-config" style="display: none;">
                                        <div class="section-title mt-4 mb-3">{{ __('WhatsApp Business API Configuration') }}</div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="whatsapp_business_phone_number_id">{{ __('Phone Number ID') }} <span class="text-danger">*</span></label>
                                                    <input type="text" name="whatsapp_business_phone_number_id" id="whatsapp_business_phone_number_id" 
                                                        value="{{ $setting->whatsapp_business_phone_number_id ?? '' }}" class="form-control">
                                                    @error('whatsapp_business_phone_number_id')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="whatsapp_business_access_token">{{ __('Access Token') }} <span class="text-danger">*</span></label>
                                                    @if (env('APP_MODE') == 'DEMO')
                                                        <input type="text" name="whatsapp_business_access_token" id="whatsapp_business_access_token" 
                                                            value="your_access_token" class="form-control">
                                                    @else
                                                        <input type="text" name="whatsapp_business_access_token" id="whatsapp_business_access_token" 
                                                            value="{{ $setting->whatsapp_business_access_token ?? '' }}" class="form-control">
                                                    @endif
                                                    @error('whatsapp_business_access_token')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="whatsapp_business_verify_token">{{ __('Verify Token') }} <span class="text-danger">*</span></label>
                                                    <input type="text" name="whatsapp_business_verify_token" id="whatsapp_business_verify_token" 
                                                        value="{{ $setting->whatsapp_business_verify_token ?? '' }}" class="form-control">
                                                    @error('whatsapp_business_verify_token')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="whatsapp_business_app_id">{{ __('App ID') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="whatsapp_business_app_id" id="whatsapp_business_app_id" 
                                                        value="{{ $setting->whatsapp_business_app_id ?? '' }}" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="whatsapp_business_app_secret">{{ __('App Secret') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="whatsapp_business_app_secret" id="whatsapp_business_app_secret" 
                                                        value="{{ $setting->whatsapp_business_app_secret ?? '' }}" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- MessageBird WhatsApp Configuration -->
                                    <div id="messagebird_config" class="gateway-config" style="display: none;">
                                        <div class="section-title mt-4 mb-3">{{ __('MessageBird WhatsApp Configuration') }}</div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="messagebird_whatsapp_api_key">{{ __('API Key') }} <span class="text-danger">*</span></label>
                                                    @if (env('APP_MODE') == 'DEMO')
                                                        <input type="text" name="messagebird_whatsapp_api_key" id="messagebird_whatsapp_api_key" 
                                                            value="your_api_key" class="form-control">
                                                    @else
                                                        <input type="text" name="messagebird_whatsapp_api_key" id="messagebird_whatsapp_api_key" 
                                                            value="{{ $setting->messagebird_whatsapp_api_key ?? '' }}" class="form-control">
                                                    @endif
                                                    @error('messagebird_whatsapp_api_key')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="messagebird_whatsapp_channel_id">{{ __('Channel ID') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="messagebird_whatsapp_channel_id" id="messagebird_whatsapp_channel_id" 
                                                        value="{{ $setting->messagebird_whatsapp_channel_id ?? '' }}" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 360dialog Configuration -->
                                    <div id="dialog360_config" class="gateway-config" style="display: none;">
                                        <div class="section-title mt-4 mb-3">{{ __('360dialog Configuration') }}</div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="dialog360_api_key">{{ __('API Key') }} <span class="text-danger">*</span></label>
                                                    @if (env('APP_MODE') == 'DEMO')
                                                        <input type="text" name="dialog360_api_key" id="dialog360_api_key" 
                                                            value="your_api_key" class="form-control">
                                                    @else
                                                        <input type="text" name="dialog360_api_key" id="dialog360_api_key" 
                                                            value="{{ $setting->dialog360_api_key ?? '' }}" class="form-control">
                                                    @endif
                                                    @error('dialog360_api_key')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="dialog360_api_url">{{ __('API URL') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="dialog360_api_url" id="dialog360_api_url" 
                                                        value="{{ $setting->dialog360_api_url ?? 'https://waba.360dialog.io/v1' }}" class="form-control" 
                                                        placeholder="https://waba.360dialog.io/v1">
                                                    <small class="text-muted">{{ __('Default: https://waba.360dialog.io/v1') }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Gupshup Configuration -->
                                    <div id="gupshup_config" class="gateway-config" style="display: none;">
                                        <div class="section-title mt-4 mb-3">{{ __('Gupshup Configuration') }}</div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="gupshup_api_key">{{ __('API Key') }} <span class="text-danger">*</span></label>
                                                    @if (env('APP_MODE') == 'DEMO')
                                                        <input type="text" name="gupshup_api_key" id="gupshup_api_key" 
                                                            value="your_api_key" class="form-control">
                                                    @else
                                                        <input type="text" name="gupshup_api_key" id="gupshup_api_key" 
                                                            value="{{ $setting->gupshup_api_key ?? '' }}" class="form-control">
                                                    @endif
                                                    @error('gupshup_api_key')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="gupshup_app_name">{{ __('App Name') }} <span class="text-danger">*</span></label>
                                                    <input type="text" name="gupshup_app_name" id="gupshup_app_name" 
                                                        value="{{ $setting->gupshup_app_name ?? '' }}" class="form-control">
                                                    @error('gupshup_app_name')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="gupshup_api_url">{{ __('API URL') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="gupshup_api_url" id="gupshup_api_url" 
                                                        value="{{ $setting->gupshup_api_url ?? 'https://api.gupshup.io/sm/api/v1' }}" class="form-control" 
                                                        placeholder="https://api.gupshup.io/sm/api/v1">
                                                    <small class="text-muted">{{ __('Default: https://api.gupshup.io/sm/api/v1') }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ChatAPI Configuration -->
                                    <div id="chatapi_config" class="gateway-config" style="display: none;">
                                        <div class="section-title mt-4 mb-3">{{ __('ChatAPI Configuration') }}</div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="chatapi_api_url">{{ __('API URL') }} <span class="text-danger">*</span></label>
                                                    <input type="text" name="chatapi_api_url" id="chatapi_api_url" 
                                                        value="{{ $setting->chatapi_api_url ?? '' }}" class="form-control" 
                                                        placeholder="https://api.chat-api.com/instance12345">
                                                    @error('chatapi_api_url')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="chatapi_api_key">{{ __('API Key') }} <span class="text-danger">*</span></label>
                                                    @if (env('APP_MODE') == 'DEMO')
                                                        <input type="text" name="chatapi_api_key" id="chatapi_api_key" 
                                                            value="your_api_key" class="form-control">
                                                    @else
                                                        <input type="text" name="chatapi_api_key" id="chatapi_api_key" 
                                                            value="{{ $setting->chatapi_api_key ?? '' }}" class="form-control">
                                                    @endif
                                                    @error('chatapi_api_key')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="chatapi_instance_id">{{ __('Instance ID') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="chatapi_instance_id" id="chatapi_instance_id" 
                                                        value="{{ $setting->chatapi_instance_id ?? '' }}" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Wati Configuration -->
                                    <div id="wati_config" class="gateway-config" style="display: none;">
                                        <div class="section-title mt-4 mb-3">{{ __('Wati Configuration') }}</div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="wati_api_endpoint">{{ __('API Endpoint') }} <span class="text-danger">*</span></label>
                                                    <input type="text" name="wati_api_endpoint" id="wati_api_endpoint" 
                                                        value="{{ $setting->wati_api_endpoint ?? '' }}" class="form-control" 
                                                        placeholder="https://api.wati.io">
                                                    @error('wati_api_endpoint')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="wati_api_key">{{ __('API Key') }} <span class="text-danger">*</span></label>
                                                    @if (env('APP_MODE') == 'DEMO')
                                                        <input type="text" name="wati_api_key" id="wati_api_key" 
                                                            value="your_api_key" class="form-control">
                                                    @else
                                                        <input type="text" name="wati_api_key" id="wati_api_key" 
                                                            value="{{ $setting->wati_api_key ?? '' }}" class="form-control">
                                                    @endif
                                                    @error('wati_api_key')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Custom/Other Configuration -->
                                    <div id="other_config" class="gateway-config" style="display: none;">
                                        <div class="section-title mt-4 mb-3">{{ __('Custom WhatsApp Gateway Configuration') }}</div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="custom_whatsapp_api_url">{{ __('API URL') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="custom_whatsapp_api_url" id="custom_whatsapp_api_url" 
                                                        value="{{ $setting->custom_whatsapp_api_url ?? '' }}" class="form-control" 
                                                        placeholder="https://api.example.com/whatsapp">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="custom_whatsapp_api_key">{{ __('API Key') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="custom_whatsapp_api_key" id="custom_whatsapp_api_key" 
                                                        value="{{ $setting->custom_whatsapp_api_key ?? '' }}" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="custom_whatsapp_api_secret">{{ __('API Secret') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="custom_whatsapp_api_secret" id="custom_whatsapp_api_secret" 
                                                        value="{{ $setting->custom_whatsapp_api_secret ?? '' }}" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="custom_whatsapp_username">{{ __('Username') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="custom_whatsapp_username" id="custom_whatsapp_username" 
                                                        value="{{ $setting->custom_whatsapp_username ?? '' }}" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="custom_whatsapp_password">{{ __('Password') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="custom_whatsapp_password" id="custom_whatsapp_password" 
                                                        value="{{ $setting->custom_whatsapp_password ?? '' }}" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="custom_whatsapp_from">{{ __('From') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                    <input type="text" name="custom_whatsapp_from" id="custom_whatsapp_from" 
                                                        value="{{ $setting->custom_whatsapp_from ?? '' }}" class="form-control" 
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
                                                    <input type="hidden" value="inactive" name="whatsapp_test_mode" class="custom-switch-input">
                                                    <input type="checkbox" value="active" name="whatsapp_test_mode" class="custom-switch-input"
                                                        {{ ($setting->whatsapp_test_mode ?? 'inactive') == 'active' ? 'checked' : '' }}>
                                                    <span class="custom-switch-indicator"></span>
                                                    <span class="custom-switch-description">{{ __('Test Mode') }}</span>
                                                </label>
                                                <small class="text-muted">{{ __('Enable test mode to send WhatsApp messages without actual delivery') }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="whatsapp_test_number">{{ __('Test Number') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                                                <input type="text" name="whatsapp_test_number" id="whatsapp_test_number" 
                                                    value="{{ $setting->whatsapp_test_number ?? '' }}" class="form-control" 
                                                    placeholder="+1234567890">
                                                <small class="text-muted">{{ __('Phone number for testing WhatsApp delivery') }}</small>
                                            </div>
                                        </div>
                                    </div>

                                    <x-admin.update-button :text="__('Update')"></x-admin.update-button>
                                </form>

                                <!-- Test WhatsApp Message -->
                                <div class="mt-4">
                                    <div class="section-title mb-3">{{ __('Test WhatsApp Message') }}</div>
                                    <form action="{{ route('admin.test-whatsapp-message') }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="test_phone_number">{{ __('Phone Number') }} <span class="text-danger">*</span></label>
                                                    <input type="text" name="phone_number" id="test_phone_number" 
                                                        value="+923267073002" class="form-control" 
                                                        placeholder="whatsapp:+923267073002">
                                                    <small class="text-muted">{{ __('Format: whatsapp:+923267073002 or +923267073002') }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="test_message">{{ __('Test Message') }} <span class="text-danger">*</span></label>
                                                    <input type="text" name="message" id="test_message" 
                                                        value="Hello! This is a test message from GMS." class="form-control" 
                                                        placeholder="{{ __('Enter test message') }}">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>&nbsp;</label>
                                                    <button type="submit" class="btn btn-primary btn-block">
                                                        <i class="fas fa-paper-plane"></i> {{ __('Send Test') }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                    </div>
                                    <div class="tab-pane fade" id="whatsapp_template_tab" role="tabpanel">
                                        <div class="d-flex justify-content-end align-items-center mb-3">
                                            <a href="{{ route('admin.create-whatsapp-template') }}" class="btn btn-primary"><i class="fas fa-plus"></i> {{ __('Add Template') }}</a>
                                        </div>
                                        <div class="table-responsive table-invoice">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('SN') }}</th>
                                                        <th>{{ __('WhatsApp Template') }}</th>
                                                        <th>{{ __('Message Preview') }}</th>
                                                        <th>{{ __('Action') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($whatsapp_templates as $index => $item)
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
                                                                <a href="{{ route('admin.edit-whatsapp-template', $item->id) }}"
                                                                    class="btn btn-success btn-sm"><i
                                                                        class="fas fa-edit"></i></a>
                                                                <form action="{{ route('admin.delete-whatsapp-template', $item->id) }}" method="POST" class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('{{ __('Are you sure you want to delete this template?') }}')">
                                                                        <i class="fas fa-trash"></i>
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="4" class="text-center">{{ __('No WhatsApp Templates found') }}</td>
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
            var activeTab = localStorage.getItem('whatsappActiveTab');
            if (activeTab) {
                $('#whatsappTab a[href="#' + activeTab + '"]').tab('show');
            } else {
                $('#whatsappTab a:first').tab('show');
            }

            $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                var newTab = $(e.target).attr('href').substring(1);
                localStorage.setItem('whatsappActiveTab', newTab);
            });
            
            // Show/hide gateway-specific configuration based on selected provider
            function toggleGatewayConfig() {
                var provider = $('#whatsapp_gateway_provider').val();
                
                // Hide all gateway configs
                $('.gateway-config').hide();
                
                // Show selected gateway config
                if (provider) {
                    if (provider === 'whatsapp_business') {
                        $('#whatsapp_business_config').show();
                    } else if (provider === '360dialog') {
                        $('#dialog360_config').show();
                    } else {
                        $('#' + provider + '_config').show();
                    }
                }
            }
            
            // Initial toggle
            toggleGatewayConfig();
            
            // Toggle on provider change
            $('#whatsapp_gateway_provider').on('change', function() {
                toggleGatewayConfig();
            });
        });
    </script>
@endpush

