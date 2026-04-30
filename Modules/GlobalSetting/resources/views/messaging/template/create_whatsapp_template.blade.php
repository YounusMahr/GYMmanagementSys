@extends('admin.master_layout')
@section('title')
    <title>{{ __('Create WhatsApp Template') }}</title>
@endsection
@section('admin-content')
    <!-- Main Content -->
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('Create WhatsApp Template') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item active"><a href="{{ route('admin.settings') }}">{{ __('Settings') }}</a>
                    </div>
                    <div class="breadcrumb-item active"><a
                            href="{{ route('admin.whatsapp-gateway-configuration') }}">{{ __('WhatsApp Gateway Configuration') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('Create WhatsApp Template') }}</div>
                </div>
            </div>

            <div class="section-body">
                <div class="row mt-4">
                    <div class="col">
                        <div class="card">
                            <div class="card-header">
                                <h4>{{ __('Available Variables') }}</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>{{ __('Variable') }}</th>
                                                <th>{{ __('Meaning') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><code>@{{user_name}}</code></td>
                                                <td>{{ __('User Name') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{member_id}}</code></td>
                                                <td>{{ __('Member ID') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{member_name}}</code></td>
                                                <td>{{ __('Member Name') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{member_email}}</code></td>
                                                <td>{{ __('Member Email') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{member_phone}}</code></td>
                                                <td>{{ __('Member Phone') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{expiry_date}}</code></td>
                                                <td>{{ __('Membership Expiry Date') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{subscription_start_date}}</code></td>
                                                <td>{{ __('Subscription Start Date') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{subscription_end_date}}</code></td>
                                                <td>{{ __('Subscription End Date') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{subscription_name}}</code></td>
                                                <td>{{ __('Subscription Plan Name') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{subscription_price}}</code></td>
                                                <td>{{ __('Subscription Price') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{locker_no}}</code></td>
                                                <td>{{ __('Locker Number') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{workout_name}}</code></td>
                                                <td>{{ __('Workout Name') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{workout_date}}</code></td>
                                                <td>{{ __('Workout Date') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{workout_time}}</code></td>
                                                <td>{{ __('Workout Time') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{total_amount}}</code></td>
                                                <td>{{ __('Total Amount') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{payment_method}}</code></td>
                                                <td>{{ __('Payment Method') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{order_status}}</code></td>
                                                <td>{{ __('Order Status') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{order_date}}</code></td>
                                                <td>{{ __('Order Date') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{reset_code}}</code></td>
                                                <td>{{ __('Password Reset Code') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{notification_message}}</code></td>
                                                <td>{{ __('Notification Message') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{attendance_date}}</code></td>
                                                <td>{{ __('Attendance Date') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{attendance_time}}</code></td>
                                                <td>{{ __('Attendance Time') }}</td>
                                            </tr>
                                            <tr>
                                                <td><code>@{{app_name}}</code></td>
                                                <td>{{ __('Application Name') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="alert alert-info mt-3">
                                    <strong>{{ __('Note:') }}</strong> {{ __('WhatsApp messages support longer text than SMS. However, keep messages clear and concise for better user experience.') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>{{ __('Create WhatsApp Template') }}</h4>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.store-whatsapp-template') }}" method="POST">
                                    @csrf
                                    <div class="form-group">
                                        <label for="name">{{ __('Template Name') }} <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="name" id="name" value="{{ old('name') }}" placeholder="{{ __('Enter template name') }}" required>
                                        <small class="text-muted">{{ __('Use clear name like "Subscription Expire" or "New Member Registration"') }}</small>
                                        @error('name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="message">{{ __('Message') }} <span class="text-danger">*</span></label>
                                        <textarea name="message" id="message" cols="30" rows="8" class="form-control" maxlength="1000" placeholder="{{ __('Enter WhatsApp message (max 1000 characters)') }}" required>{{ old('message') }}</textarea>
                                        <small class="text-muted">
                                            <span id="char_count">0</span> / 1000 {{ __('characters') }}
                                        </small>
                                        @error('message')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label>{{ __('Message Preview') }}</label>
                                        <div class="alert alert-light" id="message_preview">
                                            
                                        </div>
                                    </div>
                                    <button class="btn btn-primary" type="submit">{{ __('Save') }}</button>
                                    <a href="{{ route('admin.whatsapp-gateway-configuration') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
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
            
            // Character counter
            $('#message').on('keyup', function() {
                var length = $(this).val().length;
                $('#char_count').text(length);
                
                // Update preview
                $('#message_preview').text($(this).val());
            });
            
            // Trigger keyup on load to set initial state if old data exists
            $('#message').trigger('keyup');
        });
    </script>
@endpush
