@extends('admin.master_layout')
@section('title')
    <title>{{ __('WhatsApp Business API Configuration') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <div class="section-header-back">
                    <a href="{{ route('admin.settings') }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
                </div>
                <h1>{{ __('WhatsApp Business API Configuration') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item active"><a href="{{ route('admin.settings') }}">{{ __('Settings') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('WhatsApp Business API') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <ul class="nav nav-pills flex-column" id="whatsappBusinessTab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active show" id="config-tab" data-bs-toggle="tab"
                                            href="#config_tab" role="tab" aria-controls="config"
                                            aria-selected="true">
                                            <i class="fas fa-cog"></i> {{ __('Configuration') }}
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="test-tab" data-bs-toggle="tab"
                                            href="#test_tab" role="tab" aria-controls="test"
                                            aria-selected="false">
                                            <i class="fas fa-paper-plane"></i> {{ __('Test Message') }}
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="webhook-tab" data-bs-toggle="tab"
                                            href="#webhook_tab" role="tab" aria-controls="webhook"
                                            aria-selected="false">
                                            <i class="fas fa-link"></i> {{ __('Webhook Setup') }}
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="tab-content" id="whatsappBusinessTabContent">
                                    <!-- Configuration Tab -->
                                    <div class="tab-pane fade active show" id="config_tab" role="tabpanel">
                                        <form action="{{ route('admin.whatsapp-business-api.update-config') }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            
                                            <div class="alert alert-info">
                                                <h6><i class="fas fa-info-circle"></i> {{ __('WhatsApp Business API Setup') }}</h6>
                                                <p class="mb-0">{{ __('Configure your Meta WhatsApp Business API credentials here. Get these from your Meta Developer Console.') }}</p>
                                            </div>

                                            <div class="section-title mt-4 mb-3">{{ __('API Credentials') }}</div>
                                            
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="meta_whatsapp_access_token">{{ __('Access Token') }} <span class="text-danger">*</span></label>
                                                        @if (env('APP_MODE') == 'DEMO')
                                                            <input type="text" name="meta_whatsapp_access_token" id="meta_whatsapp_access_token" 
                                                                value="EAAMGpNBpQvQBQRj8rCeyM6gwpOCV7TPkbVm2ZAL1UHchneR9VmpW8csZCrKhAZB7OD9L0vUBLG9ZAg20AjBiirejCA86xwng9oeOU3sflNN7yQ224K5VOOTAWPVYaKHUgIZBL6hAsg6GQ7agrY8NX0PKfWtVLW9pydATjHw8nEkq7llAczL1IpyXIZCi34ZBQZDZD" 
                                                                class="form-control" readonly>
                                                        @else
                                                            <input type="password" name="meta_whatsapp_access_token" id="meta_whatsapp_access_token" 
                                                                value="{{ env('META_WHATSAPP_ACCESS_TOKEN', '') }}" 
                                                                class="form-control" 
                                                                placeholder="{{ __('Enter Access Token') }}">
                                                        @endif
                                                        <small class="text-muted">
                                                            <i class="fas fa-info-circle"></i> 
                                                            {{ __('Get this from Meta App Dashboard > WhatsApp > API Setup') }}
                                                        </small>
                                                        @error('meta_whatsapp_access_token')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="meta_whatsapp_phone_number_id">{{ __('Phone Number ID') }} <span class="text-danger">*</span></label>
                                                        <input type="text" name="meta_whatsapp_phone_number_id" id="meta_whatsapp_phone_number_id" 
                                                            value="{{ env('META_WHATSAPP_PHONE_NUMBER_ID', '') }}" 
                                                            class="form-control" 
                                                            placeholder="846432435229623">
                                                        <small class="text-muted">
                                                            <i class="fas fa-info-circle"></i> 
                                                            {{ __('Your WhatsApp Business Phone Number ID from Meta') }}
                                                        </small>
                                                        @error('meta_whatsapp_phone_number_id')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="meta_whatsapp_business_account_id">{{ __('Business Account ID') }} <span class="text-danger">*</span></label>
                                                        <input type="text" name="meta_whatsapp_business_account_id" id="meta_whatsapp_business_account_id" 
                                                            value="{{ env('META_WHATSAPP_BUSINESS_ACCOUNT_ID', '') }}" 
                                                            class="form-control" 
                                                            placeholder="1560596341929456">
                                                        <small class="text-muted">
                                                            <i class="fas fa-info-circle"></i> 
                                                            {{ __('Your WhatsApp Business Account ID') }}
                                                        </small>
                                                        @error('meta_whatsapp_business_account_id')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="meta_whatsapp_verify_token">{{ __('Verify Token') }} <span class="text-danger">*</span></label>
                                                        <input type="text" name="meta_whatsapp_verify_token" id="meta_whatsapp_verify_token" 
                                                            value="{{ env('META_WHATSAPP_VERIFY_TOKEN', '') }}" 
                                                            class="form-control" 
                                                            placeholder="{{ __('Enter custom verify token') }}">
                                                        <small class="text-muted">
                                                            <i class="fas fa-info-circle"></i> 
                                                            {{ __('Custom token for webhook verification (use a secure random string)') }}
                                                        </small>
                                                        @error('meta_whatsapp_verify_token')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="meta_whatsapp_api_version">{{ __('API Version') }}</label>
                                                        <select name="meta_whatsapp_api_version" id="meta_whatsapp_api_version" class="form-control">
                                                            <option value="v23.0" {{ env('META_WHATSAPP_API_VERSION', 'v23.0') == 'v23.0' ? 'selected' : '' }}>v23.0</option>
                                                            <option value="v22.0" {{ env('META_WHATSAPP_API_VERSION') == 'v22.0' ? 'selected' : '' }}>v22.0</option>
                                                            <option value="v21.0" {{ env('META_WHATSAPP_API_VERSION') == 'v21.0' ? 'selected' : '' }}>v21.0</option>
                                                            <option value="v20.0" {{ env('META_WHATSAPP_API_VERSION') == 'v20.0' ? 'selected' : '' }}>v20.0</option>
                                                        </select>
                                                        <small class="text-muted">
                                                            <i class="fas fa-info-circle"></i> 
                                                            {{ __('Meta WhatsApp API version') }}
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="section-title mt-4 mb-3">{{ __('Status') }}</div>
                                            
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="meta_whatsapp_status">{{ __('Status') }}</label>
                                                        <select name="meta_whatsapp_status" id="meta_whatsapp_status" class="form-control">
                                                            <option value="active" {{ (old('meta_whatsapp_status', 'active') == 'active') ? 'selected' : '' }}>{{ __('Active') }}</option>
                                                            <option value="inactive" {{ (old('meta_whatsapp_status') == 'inactive') ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <x-admin.update-button :text="__('Update Configuration')"></x-admin.update-button>
                                        </form>
                                    </div>

                                    <!-- Test Message Tab -->
                                    <div class="tab-pane fade" id="test_tab" role="tabpanel">
                                        <div class="section-title mb-3">{{ __('Send Test Message') }}</div>
                                        
                                        <div class="alert alert-warning">
                                            <h6><i class="fas fa-exclamation-triangle"></i> {{ __('Development Mode Restriction') }}</h6>
                                            <p class="mb-0">{{ __('In development mode, you can only send messages to phone numbers added to your allowed recipient list in Meta Business Manager.') }}</p>
                                        </div>

                                        <form action="{{ route('admin.whatsapp-business-api.test-message') }}" method="POST" id="testMessageForm">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="test_phone_number">{{ __('Phone Number') }} <span class="text-danger">*</span></label>
                                                        <input type="text" name="phone_number" id="test_phone_number" 
                                                            value="{{ old('phone_number', '923267073002') }}" 
                                                            class="form-control" 
                                                            placeholder="923267073002">
                                                        <small class="text-muted">
                                                            {{ __('Enter phone number with country code (without + sign)') }}<br>
                                                            {{ __('Example: 923267073002') }}
                                                        </small>
                                                        @error('phone_number')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="test_message_type">{{ __('Message Type') }}</label>
                                                        <select name="message_type" id="test_message_type" class="form-control">
                                                            <option value="text">{{ __('Text Message') }}</option>
                                                            <option value="template">{{ __('Template Message') }}</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-12" id="text_message_field">
                                                    <div class="form-group">
                                                        <label for="test_message">{{ __('Message') }} <span class="text-danger">*</span></label>
                                                        <textarea name="message" id="test_message" rows="4" 
                                                            class="form-control" 
                                                            placeholder="{{ __('Enter your test message here...') }}">Hello! This is a test message from WhatsApp Business API.</textarea>
                                                        <small class="text-muted">
                                                            {{ __('Note: Text messages can only be sent within 24 hours of receiving a message from the user.') }}
                                                        </small>
                                                        @error('message')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-12" id="template_message_field" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="test_template_name">{{ __('Template Name') }}</label>
                                                        <input type="text" name="template_name" id="test_template_name" 
                                                            class="form-control" 
                                                            placeholder="hello_world">
                                                        <small class="text-muted">
                                                            {{ __('Enter the name of an approved template from Meta') }}
                                                        </small>
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="fas fa-paper-plane"></i> {{ __('Send Test Message') }}
                                                    </button>
                                                </div>
                                            </div>
                                        </form>

                                        @if(session('test_message_result'))
                                            <div class="alert alert-{{ session('test_message_result')['success'] ? 'success' : 'danger' }} mt-3">
                                                <h6>
                                                    <i class="fas fa-{{ session('test_message_result')['success'] ? 'check-circle' : 'exclamation-circle' }}"></i>
                                                    {{ session('test_message_result')['success'] ? __('Message Sent Successfully') : __('Failed to Send Message') }}
                                                </h6>
                                                <p class="mb-0">{{ session('test_message_result')['message'] }}</p>
                                                @if(session('test_message_result')['message_id'])
                                                    <p class="mb-0"><strong>{{ __('Message ID') }}:</strong> {{ session('test_message_result')['message_id'] }}</p>
                                                @endif
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Webhook Setup Tab -->
                                    <div class="tab-pane fade" id="webhook_tab" role="tabpanel">
                                        <div class="section-title mb-3">{{ __('Webhook Configuration') }}</div>
                                        
                                        <div class="alert alert-info">
                                            <h6><i class="fas fa-info-circle"></i> {{ __('Webhook Setup Instructions') }}</h6>
                                            <ol class="mb-0">
                                                <li>{{ __('Go to') }} <a href="https://developers.facebook.com/apps/" target="_blank">{{ __('Meta App Dashboard') }}</a></li>
                                                <li>{{ __('Select your app and navigate to WhatsApp > Configuration') }}</li>
                                                <li>{{ __('Under Webhook, click Edit') }}</li>
                                                <li>{{ __('Enter your webhook URL and Verify Token') }}</li>
                                                <li>{{ __('Subscribe to webhook fields: messages, message_status') }}</li>
                                            </ol>
                                        </div>

                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h6>{{ __('Webhook URL') }}</h6>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" id="webhook_url" 
                                                        value="{{ url('/api/whatsapp/webhook') }}" readonly>
                                                    <button class="btn btn-outline-secondary" type="button" onclick="copyWebhookUrl()">
                                                        <i class="fas fa-copy"></i> {{ __('Copy') }}
                                                    </button>
                                                </div>

                                                <h6 class="mt-3">{{ __('Verify Token') }}</h6>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="verify_token" 
                                                        value="{{ env('META_WHATSAPP_VERIFY_TOKEN', 'your_custom_verify_token_here') }}" readonly>
                                                    <button class="btn btn-outline-secondary" type="button" onclick="copyVerifyToken()">
                                                        <i class="fas fa-copy"></i> {{ __('Copy') }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-4">
                                            <h6>{{ __('Webhook Fields to Subscribe') }}</h6>
                                            <ul>
                                                <li><code>messages</code> - {{ __('For receiving incoming messages') }}</li>
                                                <li><code>message_status</code> - {{ __('For receiving message status updates (sent, delivered, read)') }}</li>
                                            </ul>
                                        </div>

                                        <div class="mt-4">
                                            <h6>{{ __('Test Webhook Verification') }}</h6>
                                            <p>{{ __('You can test your webhook verification by visiting:') }}</p>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="webhook_test_url" 
                                                    value="{{ url('/api/whatsapp/webhook') }}?hub.mode=subscribe&hub.verify_token={{ env('META_WHATSAPP_VERIFY_TOKEN', 'your_verify_token') }}&hub.challenge=test123" readonly>
                                                <a href="{{ url('/api/whatsapp/webhook') }}?hub.mode=subscribe&hub.verify_token={{ env('META_WHATSAPP_VERIFY_TOKEN', 'your_verify_token') }}&hub.challenge=test123" 
                                                    target="_blank" class="btn btn-outline-primary">
                                                    <i class="fas fa-external-link-alt"></i> {{ __('Test') }}
                                                </a>
                                            </div>
                                            <small class="text-muted">{{ __('You should see "test123" as the response if webhook is configured correctly.') }}</small>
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
            var activeTab = localStorage.getItem('whatsappBusinessActiveTab');
            if (activeTab) {
                $('#whatsappBusinessTab a[href="#' + activeTab + '"]').tab('show');
            }

            $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                var newTab = $(e.target).attr('href').substring(1);
                localStorage.setItem('whatsappBusinessActiveTab', newTab);
            });

            // Toggle message type fields
            $('#test_message_type').on('change', function() {
                if ($(this).val() === 'template') {
                    $('#text_message_field').hide();
                    $('#template_message_field').show();
                    $('#test_message').removeAttr('required');
                    $('#test_template_name').attr('required', 'required');
                } else {
                    $('#text_message_field').show();
                    $('#template_message_field').hide();
                    $('#test_message').attr('required', 'required');
                    $('#test_template_name').removeAttr('required');
                }
            });

            // Toggle password visibility for access token
            $('#meta_whatsapp_access_token').on('dblclick', function() {
                if ($(this).attr('type') === 'password') {
                    $(this).attr('type', 'text');
                } else {
                    $(this).attr('type', 'password');
                }
            });
        });

        function copyWebhookUrl() {
            var copyText = document.getElementById("webhook_url");
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(copyText.value);
            alert("{{ __('Webhook URL copied to clipboard!') }}");
        }

        function copyVerifyToken() {
            var copyText = document.getElementById("verify_token");
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(copyText.value);
            alert("{{ __('Verify Token copied to clipboard!') }}");
        }
    </script>
@endpush

