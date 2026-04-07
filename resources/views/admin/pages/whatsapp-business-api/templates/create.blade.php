@extends('admin.master_layout')
@section('title')
    <title>{{ __('Create WhatsApp Template') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <div class="section-header-back">
                    <a href="{{ route('admin.whatsapp-business-api.templates.index') }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
                </div>
                <h1>{{ __('Create WhatsApp Template') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item active"><a href="{{ route('admin.whatsapp-business-api.templates.index') }}">{{ __('WhatsApp Templates') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('Create Template') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4><i class="fas fa-plus-square"></i> {{ __('Create WhatsApp Template') }}</h4>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-warning">
                                    <h6><i class="fas fa-exclamation-triangle"></i> {{ __('Important Note') }}</h6>
                                    <p class="mb-0">
                                        {{ __('This creates a local template record. To actually use templates for sending messages, you must create and approve them in Meta Business Manager first.') }}
                                        <a href="https://business.facebook.com/" target="_blank" class="text-primary">
                                            {{ __('Go to Meta Business Manager') }} <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    </p>
                                </div>

                                <form action="{{ route('admin.whatsapp-business-api.templates.store') }}" method="POST">
                                    @csrf
                                    
                                    <div class="section-title mb-3">{{ __('Template Information') }}</div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">{{ __('Template Name') }} <span class="text-danger">*</span></label>
                                                <input type="text" name="name" id="name" 
                                                    value="{{ old('name') }}" 
                                                    class="form-control" 
                                                    placeholder="hello_world"
                                                    required>
                                                <small class="text-muted">
                                                    {{ __('Use lowercase letters, numbers, and underscores only. Example: hello_world') }}
                                                </small>
                                                @error('name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="category">{{ __('Category') }} <span class="text-danger">*</span></label>
                                                <select name="category" id="category" class="form-control" required>
                                                    <option value="">{{ __('Select Category') }}</option>
                                                    <option value="UTILITY" {{ old('category') == 'UTILITY' ? 'selected' : '' }}>{{ __('Utility') }}</option>
                                                    <option value="MARKETING" {{ old('category') == 'MARKETING' ? 'selected' : '' }}>{{ __('Marketing') }}</option>
                                                    <option value="AUTHENTICATION" {{ old('category') == 'AUTHENTICATION' ? 'selected' : '' }}>{{ __('Authentication') }}</option>
                                                </select>
                                                <small class="text-muted">
                                                    {{ __('Category determines when and how templates can be used') }}
                                                </small>
                                                @error('category')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="language">{{ __('Language Code') }} <span class="text-danger">*</span></label>
                                                <input type="text" name="language" id="language" 
                                                    value="{{ old('language', 'en_US') }}" 
                                                    class="form-control" 
                                                    placeholder="en_US"
                                                    required>
                                                <small class="text-muted">
                                                    {{ __('ISO 639-1 language code. Examples: en_US, es_ES, fr_FR') }}
                                                </small>
                                                @error('language')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="status">{{ __('Status') }}</label>
                                                <select name="status" id="status" class="form-control">
                                                    <option value="PENDING" {{ old('status', 'PENDING') == 'PENDING' ? 'selected' : '' }}>{{ __('Pending') }}</option>
                                                    <option value="APPROVED" {{ old('status') == 'APPROVED' ? 'selected' : '' }}>{{ __('Approved') }}</option>
                                                    <option value="REJECTED" {{ old('status') == 'REJECTED' ? 'selected' : '' }}>{{ __('Rejected') }}</option>
                                                </select>
                                                <small class="text-muted">
                                                    {{ __('Template approval status in Meta') }}
                                                </small>
                                                @error('status')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="body">{{ __('Template Body') }} <span class="text-danger">*</span></label>
                                                <textarea name="body" id="body" rows="6" 
                                                    class="form-control" 
                                                    placeholder="{{ __('Enter template message body. Use {{1}}, {{2}}, etc. for variables.') }}"
                                                    required>{{ old('body') }}</textarea>
                                                <small class="text-muted">
                                                    {{ __('Use {{1}}, {{2}}, etc. for dynamic variables. Example: Hello {{1}}, your order {{2}} is ready!') }}
                                                </small>
                                                @error('body')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="header">{{ __('Header (Optional)') }}</label>
                                                <input type="text" name="header" id="header" 
                                                    value="{{ old('header') }}" 
                                                    class="form-control" 
                                                    placeholder="{{ __('Template header text') }}">
                                                <small class="text-muted">
                                                    {{ __('Optional header text for the template') }}
                                                </small>
                                                @error('header')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="footer">{{ __('Footer (Optional)') }}</label>
                                                <input type="text" name="footer" id="footer" 
                                                    value="{{ old('footer') }}" 
                                                    class="form-control" 
                                                    placeholder="{{ __('Template footer text') }}">
                                                <small class="text-muted">
                                                    {{ __('Optional footer text for the template') }}
                                                </small>
                                                @error('footer')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="description">{{ __('Description (Optional)') }}</label>
                                                <textarea name="description" id="description" rows="3" 
                                                    class="form-control" 
                                                    placeholder="{{ __('Template description for internal use') }}">{{ old('description') }}</textarea>
                                                @error('description')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="section-title mt-4 mb-3">{{ __('Template Preview') }}</div>
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <div id="template_preview">
                                                <p class="text-muted">{{ __('Template preview will appear here...') }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> {{ __('Save Template') }}
                                        </button>
                                        <a href="{{ route('admin.whatsapp-business-api.templates.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-times"></i> {{ __('Cancel') }}
                                        </a>
                                    </div>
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
            // Update template preview
            function updatePreview() {
                var header = $('#header').val();
                var body = $('#body').val();
                var footer = $('#footer').val();
                
                var preview = '';
                if (header) {
                    preview += '<strong>' + header + '</strong><br><br>';
                }
                if (body) {
                    preview += body.replace(/\{\{(\d+)\}\}/g, '<span class="badge badge-info">Variable $1</span>') + '<br>';
                }
                if (footer) {
                    preview += '<br><small class="text-muted">' + footer + '</small>';
                }
                
                if (preview) {
                    $('#template_preview').html(preview);
                } else {
                    $('#template_preview').html('<p class="text-muted">{{ __('Template preview will appear here...") }}</p>');
                }
            }

            $('#header, #body, #footer').on('input', updatePreview);
            updatePreview();
        });
    </script>
@endpush

