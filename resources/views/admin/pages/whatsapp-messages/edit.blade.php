@extends('admin.master_layout')
@section('title')
    <title>{{ __('Edit WhatsApp Message Campaign') }}</title>
@endsection

@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('Edit WhatsApp Message Campaign') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item active"><a href="{{ route('admin.whatsapp-messages.index') }}">{{ __('WhatsApp Messages') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('Edit Campaign') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="mt-4 row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4><i class="fas fa-edit"></i> {{ __('Edit WhatsApp Message Campaign') }}</h4>
                                <div>
                                    <a href="{{ route('admin.whatsapp-messages.index') }}" class="btn btn-primary"><i
                                            class="fa fa-arrow-left"></i> {{ __('Back') }}</a>
                                </div>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.whatsapp-messages.update', $whatsappMessage->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="section-title">{{ __('Campaign Information') }}</div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>{{ __('Campaign Name') }} <span class="text-danger">*</span></label>
                                            <input type="text" id="name" class="form-control" name="name"
                                                value="{{ old('name', $whatsappMessage->name) }}" placeholder="{{ __('Enter campaign name') }}">
                                            @error('name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="whatsapp_template_id">{{ __('WhatsApp Template') }}</label>
                                            <select name="whatsapp_template_id" id="whatsapp_template_id" class="form-control select2">
                                                <option value="">{{ __('Select Template') }}</option>
                                                @foreach ($whatsappTemplates as $template)
                                                    <option value="{{ $template->id }}" 
                                                        {{ old('whatsapp_template_id', $whatsappMessage->whatsapp_template_id) == $template->id ? 'selected' : '' }}>
                                                        {{ ucwords(str_replace('_', ' ', $template->name)) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="text-muted">{{ __('Required if custom message is empty') }}</small>
                                            @error('whatsapp_template_id')
                                                <span class="text-danger d-block">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group col-md-12">
                                            <label for="message">{{ __('Custom Message') }}</label>
                                            <textarea name="message" id="message" class="form-control" rows="4" placeholder="{{ __('Enter custom message here (if not using a template)') }}">{{ old('message', $whatsappMessage->message) }}</textarea>
                                            <small class="text-muted">{{ __('Required if WhatsApp template is not selected') }}</small>
                                            @error('message')
                                                <span class="text-danger d-block">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="col-12">
                                            <div class="section-title">{{ __('User Selection') }}</div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="user_selection_type">{{ __('Select Users') }} <span class="text-danger">*</span></label>
                                            <select name="user_selection_type" id="user_selection_type" class="form-control select2">
                                                <option value="">{{ __('Select Type') }}</option>
                                                <option value="all" {{ old('user_selection_type', $whatsappMessage->user_selection_type) == 'all' ? 'selected' : '' }}>{{ __('All Users') }}</option>
                                                <option value="new" {{ old('user_selection_type', $whatsappMessage->user_selection_type) == 'new' ? 'selected' : '' }}>{{ __('New Users') }}</option>
                                                <option value="near_to_expire" {{ old('user_selection_type', $whatsappMessage->user_selection_type) == 'near_to_expire' ? 'selected' : '' }}>{{ __('Near to Expire') }}</option>
                                                <option value="custom" {{ old('user_selection_type', $whatsappMessage->user_selection_type) == 'custom' ? 'selected' : '' }}>{{ __('Custom Selection') }}</option>
                                            </select>
                                            @error('user_selection_type')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="number_of_messages">{{ __('Number of Messages') }} <span class="text-danger">*</span></label>
                                            <input type="number" id="number_of_messages" class="form-control" name="number_of_messages"
                                                value="{{ old('number_of_messages', $whatsappMessage->number_of_messages) }}" min="1" max="100">
                                            <small class="text-muted">{{ __('Maximum 100 messages per campaign') }}</small>
                                            @error('number_of_messages')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="days_before_expiry">{{ __('Days Before Membership Expiry') }}</label>
                                            <input type="number" id="days_before_expiry" class="form-control" name="days_before_expiry"
                                                value="{{ old('days_before_expiry', $whatsappMessage->days_before_expiry) }}" min="0" max="365" placeholder="{{ __('Optional') }}">
                                            <small class="text-muted">{{ __('Send message X days before membership expires (0-365)') }}</small>
                                            @error('days_before_expiry')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="status">{{ __('Status') }} <span class="text-danger">*</span></label>
                                            <select name="status" id="status" class="form-control">
                                                <option value="pending" {{ old('status', $whatsappMessage->status) == 'pending' ? 'selected' : '' }}>{{ __('Pending') }}</option>
                                                <option value="active" {{ old('status', $whatsappMessage->status) == 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                                                <option value="completed" {{ old('status', $whatsappMessage->status) == 'completed' ? 'selected' : '' }}>{{ __('Completed') }}</option>
                                                <option value="cancelled" {{ old('status', $whatsappMessage->status) == 'cancelled' ? 'selected' : '' }}>{{ __('Cancelled') }}</option>
                                            </select>
                                            @error('status')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Custom User Selection -->
                                        <div class="col-12 custom_user_selection {{ $whatsappMessage->user_selection_type != 'custom' ? 'd-none' : '' }}">
                                            <div class="section-title">{{ __('Select Members') }}</div>
                                            <div class="form-group">
                                                <label for="selected_user_ids">{{ __('Select Members') }} <span class="text-danger">*</span></label>
                                                <select name="selected_user_ids[]" id="selected_user_ids" class="form-control select2" multiple>
                                                    @foreach ($members as $member)
                                                        <option value="{{ $member->id }}" 
                                                            {{ in_array($member->id, old('selected_user_ids', $whatsappMessage->selected_user_ids ?? [])) ? 'selected' : '' }}
                                                            data-phone="{{ $member->phone ?? $member->user->phone ?? 'N/A' }}"
                                                            data-image="{{ $member->user->imageUrl ?? asset('uploads/website-images/default-user.png') }}">
                                                            {{ $member->member_id }} - {{ $member->user->name ?? 'N/A' }} 
                                                            ({{ $member->phone ?? $member->user->phone ?? 'N/A' }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <small class="text-muted">{{ __('You can select multiple members') }}</small>
                                                @error('selected_user_ids')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <!-- Selected Members Preview -->
                                            <div class="selected-members-preview mt-3">
                                                <h6>{{ __('Selected Members Preview') }}</h6>
                                                <div class="row" id="selected_members_preview">
                                                    <div class="col-12">
                                                        <p class="text-muted">{{ __('No members selected yet') }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="section-title">{{ __('Additional Information') }}</div>
                                        </div>

                                        <div class="form-group col-md-12">
                                            <label for="notes">{{ __('Notes') }}</label>
                                            <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="{{ __('Add any additional notes about this campaign') }}">{{ old('notes', $whatsappMessage->notes) }}</textarea>
                                            @error('notes')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="text-center col-md-12">
                                            <x-admin.update-button :text="__('Update Campaign')"></x-admin.update-button>
                                        </div>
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
        (function($) {
            "use strict";
            $(document).ready(function() {
                // Handle user selection type change
                $('#user_selection_type').on('change', function() {
                    var selectionType = $(this).val();
                    
                    if (selectionType === 'custom') {
                        $('.custom_user_selection').removeClass('d-none');
                        $('#selected_user_ids').prop('required', true);
                    } else {
                        $('.custom_user_selection').addClass('d-none');
                        $('#selected_user_ids').prop('required', false);
                        $('#selected_user_ids').val(null).trigger('change');
                        updateSelectedMembersPreview([]);
                    }
                });

                // Update selected members preview
                function updateSelectedMembersPreview(selectedIds) {
                    var previewHtml = '';
                    
                    if (selectedIds.length === 0) {
                        var selectedOptions = $('#selected_user_ids option:selected');
                        if (selectedOptions.length === 0) {
                            previewHtml = '<div class="col-12"><p class="text-muted">{{ __('No members selected yet') }}</p></div>';
                        } else {
                            selectedOptions.each(function() {
                                var memberText = $(this).text();
                                var phone = $(this).data('phone');
                                var image = $(this).data('image');
                                
                                previewHtml += `
                                    <div class="col-md-3 mb-3">
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <img src="${image}" alt="Member" class="rounded-circle mb-2" style="width: 60px; height: 60px; object-fit: cover;">
                                                <h6 class="mb-1">${memberText.split(' - ')[1] || memberText}</h6>
                                                <small class="text-muted d-block">${phone}</small>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            });
                        }
                    } else {
                        $('#selected_user_ids option:selected').each(function() {
                            var memberText = $(this).text();
                            var phone = $(this).data('phone');
                            var image = $(this).data('image');
                            
                            previewHtml += `
                                <div class="col-md-3 mb-3">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <img src="${image}" alt="Member" class="rounded-circle mb-2" style="width: 60px; height: 60px; object-fit: cover;">
                                            <h6 class="mb-1">${memberText.split(' - ')[1] || memberText}</h6>
                                            <small class="text-muted d-block">${phone}</small>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                    }
                    
                    $('#selected_members_preview').html(previewHtml);
                }

                // Handle member selection change
                $('#selected_user_ids').on('change', function() {
                    var selectedIds = $(this).val() || [];
                    updateSelectedMembersPreview(selectedIds);
                });

                // Initialize on page load
                if ($('#user_selection_type').val() === 'custom') {
                    $('.custom_user_selection').removeClass('d-none');
                    var selectedIds = $('#selected_user_ids').val() || [];
                    updateSelectedMembersPreview(selectedIds);
                }
            });
        })(jQuery);
    </script>
@endpush

