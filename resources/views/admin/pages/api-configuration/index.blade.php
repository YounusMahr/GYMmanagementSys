@extends('admin.master_layout')
@section('title')
    <title>{{ __('API Configuration') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <div class="section-header-back">
                    <a href="{{ route('admin.settings') }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
                </div>
                <h1>{{ __('API Configuration') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item active"><a href="{{ route('admin.settings') }}">{{ __('Settings') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('API Configuration') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4><i class="fas fa-code"></i> {{ __('API Configuration') }}</h4>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.api-configuration.update') }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="alert alert-info">
                                        <h6><i class="fas fa-info-circle"></i> {{ __('API Configuration') }}</h6>
                                        <p class="mb-0">{{ __('Configure your API settings including model, API key, and default prompt template.') }}</p>
                                    </div>

                                    <div class="section-title mb-3">{{ __('API Settings') }}</div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="model">{{ __('Model') }} <span class="text-danger">*</span></label>
                                                <select name="model" id="model" class="form-control select2" required>
                                                    <option value="">{{ __('Select Model') }}</option>
                                                    <option value="gpt-4" {{ old('model', $apiConfig->model ?? '') == 'gpt-4' ? 'selected' : '' }}>GPT-4</option>
                                                    <option value="gpt-4-turbo" {{ old('model', $apiConfig->model ?? '') == 'gpt-4-turbo' ? 'selected' : '' }}>GPT-4 Turbo</option>
                                                    <option value="gpt-3.5-turbo" {{ old('model', $apiConfig->model ?? '') == 'gpt-3.5-turbo' ? 'selected' : '' }}>GPT-3.5 Turbo</option>
                                                    <option value="claude-3-opus" {{ old('model', $apiConfig->model ?? '') == 'claude-3-opus' ? 'selected' : '' }}>Claude 3 Opus</option>
                                                    <option value="claude-3-sonnet" {{ old('model', $apiConfig->model ?? '') == 'claude-3-sonnet' ? 'selected' : '' }}>Claude 3 Sonnet</option>
                                                    <option value="claude-3-haiku" {{ old('model', $apiConfig->model ?? '') == 'claude-3-haiku' ? 'selected' : '' }}>Claude 3 Haiku</option>
                                                    <option value="gemini-pro" {{ old('model', $apiConfig->model ?? '') == 'gemini-pro' ? 'selected' : '' }}>Gemini Pro</option>
                                                    <option value="custom" {{ old('model', $apiConfig->model ?? '') == 'custom' ? 'selected' : '' }}>{{ __('Custom') }}</option>
                                                </select>
                                                <small class="text-muted">
                                                    <i class="fas fa-info-circle"></i> 
                                                    {{ __('Select the AI model you want to use') }}
                                                </small>
                                                @error('model')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6" id="custom_model_field" style="display: none;">
                                            <div class="form-group">
                                                <label for="custom_model_name">{{ __('Custom Model Name') }}</label>
                                                <input type="text" name="custom_model_name" id="custom_model_name" 
                                                    value="{{ old('custom_model_name', $apiConfig->custom_model_name ?? '') }}" 
                                                    class="form-control" 
                                                    placeholder="{{ __('Enter custom model name') }}">
                                                <small class="text-muted">{{ __('Enter your custom model name') }}</small>
                                                @error('custom_model_name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="api_key">{{ __('API Key') }} <span class="text-danger">*</span></label>
                                                @if (env('APP_MODE') == 'DEMO')
                                                    <input type="text" name="api_key" id="api_key" 
                                                        value="sk-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx" 
                                                        class="form-control" readonly>
                                                @else
                                                    <input type="password" name="api_key" id="api_key" 
                                                        value="{{ old('api_key', $apiConfig->api_key ?? '') }}" 
                                                        class="form-control" 
                                                        placeholder="{{ __('Enter API Key') }}"
                                                        required>
                                                @endif
                                                <small class="text-muted">
                                                    <i class="fas fa-info-circle"></i> 
                                                    {{ __('Your API key for authentication. Keep it secure.') }}
                                                    <a href="javascript:;" onclick="toggleApiKeyVisibility()" class="ml-2">
                                                        <i class="fas fa-eye" id="toggleIcon"></i> {{ __('Show/Hide') }}
                                                    </a>
                                                </small>
                                                @error('api_key')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="status">{{ __('Status') }} <span class="text-danger">*</span></label>
                                                <select name="status" id="status" class="form-control" required>
                                                    <option value="active" {{ old('status', $apiConfig->status ?? 'inactive') == 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                                                    <option value="inactive" {{ old('status', $apiConfig->status ?? 'inactive') == 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                                                </select>
                                                <small class="text-muted">
                                                    <i class="fas fa-info-circle"></i> 
                                                    {{ __('Enable or disable the API configuration') }}
                                                </small>
                                                @error('status')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="prompt">{{ __('Default Prompt') }}</label>
                                                <textarea name="prompt" id="prompt" rows="8" 
                                                    class="form-control" 
                                                    placeholder="{{ __('Enter default prompt template...') }}">{{ old('prompt', $apiConfig->prompt ?? '') }}</textarea>
                                                <small class="text-muted">
                                                    <i class="fas fa-info-circle"></i> 
                                                    {{ __('Default prompt template that will be used for API requests. You can use variables like {user_name}, {context}, etc.') }}
                                                </small>
                                                @error('prompt')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="section-title mt-4 mb-3">{{ __('Test Configuration') }}</div>
                                    
                                    <div class="alert alert-warning">
                                        <h6><i class="fas fa-exclamation-triangle"></i> {{ __('Testing') }}</h6>
                                        <p class="mb-0">{{ __('After saving your configuration, you can test the API connection to ensure everything is working correctly.') }}</p>
                                    </div>

                                    <x-admin.update-button :text="__('Update Configuration')"></x-admin.update-button>
                                </form>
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
            
            // Show/hide custom model field
            $('#model').on('change', function() {
                if ($(this).val() === 'custom') {
                    $('#custom_model_field').show();
                    $('#custom_model_name').attr('required', 'required');
                } else {
                    $('#custom_model_field').hide();
                    $('#custom_model_name').removeAttr('required');
                }
            });

            // Trigger on page load if custom is selected
            if ($('#model').val() === 'custom') {
                $('#custom_model_field').show();
                $('#custom_model_name').attr('required', 'required');
            }
        });

        function toggleApiKeyVisibility() {
            var apiKeyInput = document.getElementById('api_key');
            var toggleIcon = document.getElementById('toggleIcon');
            
            if (apiKeyInput.type === 'password') {
                apiKeyInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                apiKeyInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
@endpush

