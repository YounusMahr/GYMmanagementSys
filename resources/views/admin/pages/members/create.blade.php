@extends('admin.master_layout')
@section('title')
    <title>{{ __('Create Member') }}</title>
@endsection

@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('Create Member') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item active"><a href="{{ route('admin.members.index') }}">{{ __('Members') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('Create Member') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="mt-4 row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4><i class="fas fa-plus-square"></i> {{ __('Create Member') }}</h4>
                                <div>
                                    <a href="{{ route('admin.members.index') }}" class="btn btn-primary"><i
                                            class="fa fa-arrow-left"></i> {{ __('Back') }}</a>
                                </div>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.members.store') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="section-title">{{ __('Login Information') }}</div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>{{ __('Name') }} <span class="text-danger">*</span></label>
                                            <input type="text" id="name" class="form-control" name="name"
                                                value="{{ old('name') }}">
                                            @error('name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>{{ __('Phone') }} <span class="text-danger">*</span></label>
                                            <input type="tel" id="phone" class="form-control" name="phone"
                                                value="{{ old('phone') }}">
                                            @error('phone')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>{{ __('Email') }} <span class="text-danger">*</span></label>
                                            <input type="email" id="email" class="form-control" name="email"
                                                value="{{ old('email') }}" autocomplete="off">
                                            @error('email')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>{{ __('Password') }} <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="password" id="password" class="form-control" name="password"
                                                    value="{{ old('password') }}" autocomplete="off">
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword" title="{{ __('Show/Hide Password') }}">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <button class="btn btn-outline-secondary" type="button" id="generatePassword" title="{{ __('Generate Random Password') }}">
                                                        <i class="fas fa-random"></i>
                                                    </button>
                                                    <button class="btn btn-outline-secondary" type="button" id="copyPassword" title="{{ __('Copy Password') }}">
                                                        <i class="fas fa-copy"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            @error('password')
                                                <span class="text-danger d-block mt-1">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="col-12">
                                            <div class="section-title">{{ __('Personal Information') }}</div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>{{ __('Date of Birth') }}</label>
                                            <input type="text" id="dob" class="form-control datepicker"
                                                name="dob" value="{{ old('dob') }}" data-date-end-date="-1068d"
                                                autocomplete="off">
                                            @error('dob')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>{{ __('Age') }} <span class="text-danger">*</span></label>
                                            <input type="number" id="age" class="form-control" name="age"
                                                value="{{ old('age') }}" min="1" max="150" required>
                                            @error('age')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>{{ __('Location') }} <span class="text-danger">*</span></label>
                                            <input type="text" id="location" class="form-control" name="location"
                                                value="{{ old('location') }}" placeholder="{{ __('Enter location') }}" required>
                                            @error('location')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="marital_status">{{ __('Marital Status') }} <span class="text-danger">*</span></label>
                                            <select name="marital_status" id="marital_status" class="form-control" required>
                                                <option value="">{{ __('Select') }}</option>
                                                <option value="single" {{ old('marital_status') == 'single' ? 'selected' : '' }}>{{ __('Single') }}</option>
                                                <option value="married" {{ old('marital_status') == 'married' ? 'selected' : '' }}>{{ __('Married') }}</option>
                                                <option value="divorced" {{ old('marital_status') == 'divorced' ? 'selected' : '' }}>{{ __('Divorced') }}</option>
                                                <option value="widowed" {{ old('marital_status') == 'widowed' ? 'selected' : '' }}>{{ __('Widowed') }}</option>
                                            </select>
                                            @error('marital_status')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>{{ __('Profession') }} <span class="text-danger">*</span></label>
                                            <input type="text" id="profession" class="form-control" name="profession"
                                                value="{{ old('profession') }}" placeholder="{{ __('Enter profession') }}" required>
                                            @error('profession')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="purpose">{{ __('Purpose') }} <span class="text-danger">*</span></label>
                                            <select name="purpose" id="purpose" class="form-control" required>
                                                <option value="">{{ __('Select Purpose') }}</option>
                                                <option value="weight_gain" {{ old('purpose') == 'weight_gain' ? 'selected' : '' }}>{{ __('Weight Gain') }}</option>
                                                <option value="weight_loss" {{ old('purpose') == 'weight_loss' ? 'selected' : '' }}>{{ __('Weight Loss') }}</option>
                                                <option value="muscle_gain" {{ old('purpose') == 'muscle_gain' ? 'selected' : '' }}>{{ __('Muscle Gain') }}</option>
                                                <option value="general_fitness" {{ old('purpose') == 'general_fitness' ? 'selected' : '' }}>{{ __('General Fitness') }}</option>
                                                <option value="other" {{ old('purpose') == 'other' ? 'selected' : '' }}>{{ __('Other') }}</option>
                                            </select>
                                            @error('purpose')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6 other_purpose_field d-none">
                                            <label for="other_purpose">{{ __('Specify Purpose') }} <span class="text-danger">*</span></label>
                                            <input type="text" id="other_purpose" class="form-control" name="other_purpose" value="{{ old('other_purpose') }}" placeholder="{{ __('Enter your purpose') }}">
                                            @error('other_purpose')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>{{ __('Address') }}</label>
                                            <input type="text" id="address" class="form-control" name="address"
                                                value="{{ old('address') }}">
                                            @error('address')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="gender">{{ __('Gender') }}<span
                                                    class="text-danger">*</span></label>
                                            <select name="gender" id="gender" class="form-control">
                                                <option value="">{{ __('Select') }}</option>
                                                <option value="male">{{ __('Male') }}</option>
                                                <option value="female">{{ __('Female') }}</option>
                                            </select>
                                            @error('gender')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="member_id">{{ __('Member ID') }}<span
                                                    class="text-danger">*</span></label>
                                            <input type="text" id="member_id" class="form-control" name="member_id"
                                                value="{{ $memberId }}" readonly>
                                            @error('member_id')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="col-12">
                                            <div class="section-title">{{ __('Physical Information') }}</div>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label for="height">{{ __('Height (cm)') }} <span class="text-danger">*</span></label>
                                            <input type="text" id="height" class="form-control" name="height"
                                                value="{{ old('height') }}" required>
                                            @error('height')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="weight">{{ __('Weight (kg)') }} <span class="text-danger">*</span></label>
                                            <input type="text" id="weight" class="form-control" name="weight"
                                                value="{{ old('weight') }}" required>
                                            @error('weight')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="chest">{{ __('Chest (inch)') }}</label>
                                            <input type="text" id="chest" class="form-control" name="chest"
                                                value="{{ old('chest') }}">
                                            @error('chest')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-3">
                                            @php
                                                $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
                                            @endphp
                                            <label for="blood_group">{{ __('Blood Group') }} </label>
                                            <select name="blood_group" id="blood_group" class="form-control select2">
                                                <option value="" disabled selected>{{ __('Select Group') }}</option>
                                                @foreach ($bloodGroups as $bloodGroup)
                                                    <option value="{{ $bloodGroup }}"
                                                        @if (old('blood_group') == $bloodGroup) selected @endif>
                                                        {{ $bloodGroup }}</option>
                                                @endforeach
                                            </select>
                                            @error('blood_group')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="col-12">
                                            <div class="section-title">{{ __('Emergency Contact Information') }}</div>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="emergency_contact">{{ __('Emergency Contact Name') }}</label>
                                            <input type="text" id="emergency_contact" class="form-control"
                                                name="emergency_contact" value="{{ old('emergency_contact') }}">
                                            @error('emergency_contact')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="emergency_phone">{{ __('Emergency Contact Number') }}</label>
                                            <input type="tel" id="emergency_phone" class="form-control"
                                                name="emergency_phone" value="{{ old('emergency_phone') }}">
                                            @error('emergency_phone')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="emergency_relation">{{ __('Relation With Member') }}</label>
                                            <input type="text" id="emergency_relation" class="form-control"
                                                name="emergency_relation" value="{{ old('emergency_relation') }}">
                                            @error('emergency_relation')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>


                                        <div class="col-12">
                                            <div class="section-title">{{ __('More Information') }}</div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="referred_by">{{ __('Referred By') }}</label>
                                            <select name="referred_by" id="referred_by" class="form-control">
                                                <option value="">{{ __('Select or type a name') }}</option>
                                                @foreach ($referrers as $referrer)
                                                    <option value="{{ $referrer }}" {{ old('referred_by') == $referrer ? 'selected' : '' }}>{{ $referrer }}</option>
                                                @endforeach
                                            </select>
                                            @error('referred_by')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="locker_no">{{ __('Locker Number') }}</label>
                                            <select name="locker_no" id="locker_no" class="form-control select2">
                                                <option value="">{{ __('No Locker') }}</option>
                                                @foreach ($lockers as $locker)
                                                    <option value="{{ $locker->locker_no }}"
                                                        {{ old('locker_no') == $locker->locker_no ? 'selected' : '' }}>
                                                        {{ $locker->locker_no }}</option>
                                                @endforeach
                                            </select>
                                            @error('locker_no')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-4 locker_fee_field d-none">
                                            <label for="locker_fee">{{ __('Locker Fee') }}</label>
                                            <input type="number" id="locker_fee" class="form-control" name="locker_fee" value="0" min="0" step="0.01">
                                        </div>

                                        <div class="col-12">
                                            <div class="section-title">{{ __('Payment Information') }}</div>
                                        </div>
                                        <div class="form-group col-md-8">
                                            <label>
                                                <input type="hidden" value="0" name="is_trial"
                                                    class="custom-switch-input">
                                                <input type="checkbox" value="1" name="is_trial"
                                                    class="custom-switch-input">
                                                <span class="custom-switch-indicator"></span>
                                                <span class="custom-switch-description">{{ __('Is Trial?') }}</span>
                                            </label>
                                        </div>
                                        <div class="col-12 row is_has_trial d-none">
                                            <div class="form-group col-md-6">
                                                <label for="trial_start_date">{{ __('Trial Start Date') }}</label>
                                                <input type="text" id="trial_start_date"
                                                    class="form-control datepicker" name="trial_start_date"
                                                    value="{{ old('trial_start_date', now()->format('Y-m-d')) }}" disabled
                                                    autocomplete="off">
                                                @error('trial_start_date')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="trial_end_date">{{ __('Trial End Date') }}</label>
                                                <input type="text" id="trial_end_date" class="form-control datepicker"
                                                    name="trial_end_date"
                                                    value="{{ old('trial_end_date', now()->addDays(2)->format('Y-m-d')) }}"
                                                    disabled autocomplete="off">
                                                @error('trial_end_date')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                            <div class="col-12 row is_not_trial">
                                                <div class="form-group col-md-3">
                                                    <label for="plan_id">{{ __('Plan') }}</label>
                                                    <select name="plan_id" id="plan_id" class="form-control select2">
                                                        <option value="" disabled selected>{{ __('Select Plan') }}
                                                        </option>
                                                        @foreach ($plans as $plan)
                                                            <option value="{{ $plan->id }}"
                                                                data-amount="{{ $plan->plan_price }}">
                                                                {{ $plan->plan_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('plan_id')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                                <div class="form-group col-md-3">
                                                    <label for="package_price">{{ __('Package Price') }}</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text currency_icon">
                                                                {{ currency_icon() }}
                                                            </div>
                                                        </div>
                                                        <input type="text" id="package_price" class="form-control" name="package_price" value="0" readonly>
                                                    </div>
                                                </div>

                                                <div class="form-group col-md-2">
                                                    <label for="registration_fee">{{ __('Registration Fee') }}</label>
                                                    <input type="number" id="registration_fee" class="form-control" name="registration_fee" value="{{ $regFee ? (float)$regFee->amount : 0 }}" min="0" step="0.01">
                                                </div>

                                                <div class="form-group col-md-2">
                                                    <label for="discount_amount">{{ __('Discount Amount') }}</label>
                                                    <input type="number" id="discount_amount" class="form-control" name="discount_amount" value="0" min="0" step="0.01">
                                                </div>

                                                <div class="form-group col-md-2">
                                                    <label for="discount_percentage">{{ __('Discount %') }}</label>
                                                    <input type="text" id="discount_percentage" class="form-control" name="discount_percentage" value="0" readonly>
                                                </div>

                                            <div class="form-group col-md-12">
                                                <div class="control-label">{{ __('Personal Training?') }}</div>
                                                <label class="custom-switch mt-2">
                                                    <input type="checkbox" name="is_pt" id="is_pt" value="1" class="custom-switch-input">
                                                    <span class="custom-switch-indicator"></span>
                                                    <span class="custom-switch-description">{{ __('Enable Personal Training') }}</span>
                                                </label>
                                            </div>

                                            <div class="col-12 row pt_fields d-none">
                                                <div class="form-group col-md-6">
                                                    <label for="trainer_id">{{ __('Trainer') }}</label>
                                                    <select name="trainer_id" id="trainer_id" class="form-control">
                                                        <option value="" disabled selected>{{ __('Select or type a trainer name') }}</option>
                                                        @foreach ($trainers as $trainer)
                                                            <option value="{{ $trainer->id }}">{{ $trainer->user->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="pt_fee">{{ __('Personal Training Fee') }}</label>
                                                    <input type="number" id="pt_fee" class="form-control" name="pt_fee" value="0" min="0" step="0.01">
                                                </div>
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label for="gateway">{{ __('Payment Method') }}<span
                                                        class="text-danger payment_method_required d-none">*</span></label>
                                                <select name="gateway" id="gateway" class="form-control select2">
                                                    <option value="" disabled selected>{{ __('Select Gateway') }}
                                                    </option>
                                                    @foreach ($paymentGateways as $gateway)
                                                        <option value="{{ $gateway }}">
                                                            {{ ucfirst(str_replace('_', ' ', $gateway)) }}</option>
                                                    @endforeach
                                                </select>
                                                @error('gateway')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="form-group col-md-12 bank_info_container d-none">
                                                <div class="alert alert-info">
                                                    <strong>{{ __('Bank Information:') }}</strong>
                                                    <pre class="mb-0" style="white-space: pre-wrap;">{{ $bankInfo ? $bankInfo->value : '' }}</pre>
                                                </div>
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label for="total_amount">{{ __('Total Amount') }}</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text currency_icon">
                                                            {{ currency_icon() }}
                                                        </div>
                                                    </div>
                                                    <input type="text" id="total_amount" class="form-control"
                                                        name="total_amount" value="{{ old('total_amount') }}" readonly>
                                                </div>
                                                @error('total_amount')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <input type="hidden" id="pay_amount" name="pay_amount" value="{{ old('pay_amount') }}">
                                            <div class="form-group col-md-3 due_amount_container d-none ">
                                                <label for="due_amount">{{ __('Due Amount') }}</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text currency_icon">
                                                            {{ currency_icon() }}
                                                        </div>
                                                    </div>
                                                    <input type="text" id="due_amount" class="form-control"
                                                        name="due_amount" value="{{ old('due_amount') }}" readonly>
                                                </div>
                                                @error('due_amount')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-3 due_amount_container d-none">
                                                <label for="due_at">{{ __('Due Pay At') }}</label>
                                                <input type="text" id="due_at" class="form-control datepicker"
                                                    name="due_at" value="{{ old('due_at') }}" autocomplete="off">
                                                @error('due_at')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-3 transaction d-none">
                                                <label for="transaction">{{ __('Transaction Id') }}</label>
                                                <input type="text" id="transaction" class="form-control"
                                                    name="transaction" value="{{ old('transaction') }}">
                                                @error('transaction')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-3 account_details d-none">
                                                <label for="bank_transaction">{{ __('Account Details') }}</label>
                                                <textarea name="bank_transaction" id="bank_transaction" cols="30" class='form-control' rows="10"></textarea>
                                                @error('bank_transaction')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="section-title">{{ __('Profile Image') }}</div>
                                        </div>

                                        <div class="form-group col-md-8">
                                            <label>{{ __('Image') }}</label>
                                            <div id="preview" class="image-preview">
                                                <label for="upload" id="label">{{ __('Image') }}</label>
                                                <input type="file" name="image" id="upload">
                                            </div>
                                            @error('image')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <input type="hidden" value="1" name="status">
                                    </div>
                                    <div class="row">
                                        <div class="text-center col-md-8">
                                            <x-admin.save-button :text="__('Save')"></x-admin.save-button>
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

                $("#title").on("keyup", function(e) {
                    $("#slug").val(convertToSlug($(this).val()));
                });

                // Initialize referred by with tags (allows manual typing if not in list)
                $('#referred_by').select2({
                    tags: true,
                    placeholder: "{{ __('Select or type a name') }}",
                    allowClear: true
                });

                // Initialize trainer selection with tags
                $('#trainer_id').select2({
                    tags: true,
                    placeholder: "{{ __('Select or type a trainer name') }}",
                    allowClear: true
                });

                // Password features
                $('#togglePassword').on('click', function() {
                    const passwordInput = $('#password');
                    const icon = $(this).find('i');
                    if (passwordInput.attr('type') === 'password') {
                        passwordInput.attr('type', 'text');
                        icon.removeClass('fa-eye').addClass('fa-eye-slash');
                    } else {
                        passwordInput.attr('type', 'password');
                        icon.removeClass('fa-eye-slash').addClass('fa-eye');
                    }
                });

                $('#generatePassword').on('click', function() {
                    const chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+";
                    let password = "";
                    for (let i = 0; i < 12; i++) {
                        password += chars.charAt(Math.floor(Math.random() * chars.length));
                    }
                    $('#password').val(password);
                    
                    // Show the password when generated
                    $('#password').attr('type', 'text');
                    $('#togglePassword').find('i').removeClass('fa-eye').addClass('fa-eye-slash');
                    
                    toastr.success('{{ __("Password generated") }}');
                });

                $('#copyPassword').on('click', function() {
                    const passwordInput = document.getElementById("password");
                    if (passwordInput.value === "") {
                        toastr.error('{{ __("No password to copy") }}');
                        return;
                    }
                    
                    // Temporarily change type to text to copy if it's password
                    const wasPassword = passwordInput.type === 'password';
                    if (wasPassword) passwordInput.type = 'text';
                    
                    passwordInput.select();
                    passwordInput.setSelectionRange(0, 99999); // For mobile devices
                    document.execCommand("copy");
                    
                    if (wasPassword) passwordInput.type = 'password';
                    
                    toastr.success('{{ __("Password copied to clipboard") }}');
                });
                $('[name="is_trial"]').on('change', function() {
                    if ($(this).is(':checked')) {
                        $('.is_not_trial').addClass('d-none');
                        $('.is_has_trial').removeClass('d-none');

                        // remove disable attribute to trial dates
                        $('#trial_start_date').prop('disabled', false);
                        $('#trial_end_date').prop('disabled', false);

                        // add disabled attributes to all input and select tag in .is_not_trial
                        $('.is_not_trial input, .is_not_trial select').prop('disabled', true);
                    } else {
                        $('.is_not_trial').removeClass('d-none');
                        $('.is_has_trial').addClass('d-none');

                        // add disable attribute to trial dates
                        $('#trial_start_date').prop('disabled', true);
                        $('#trial_end_date').prop('disabled', true);

                        // remove disabled attributes to all input and select tag in .is_not_trial
                        $('.is_not_trial input, .is_not_trial select').prop('disabled', false);
                    }

                })
                $('#plan_id').on('change', function() {
                    let amount = $(this).find(':selected').data('amount') || 0;
                    $('#package_price').val(amount);
                    // $("#pay_amount").val(amount); // We'll calculate this in calculateTotal()

                    if (parseFloat(amount) != 0) {
                        $('.payment_method_required').removeClass('d-none');
                    } else {

                        $('.payment_method_required').addClass('d-none');
                    }
                    
                    calculateTotal();
                });

                function calculateTotal() {
                    const planPrice = parseFloat($('#plan_id').find(':selected').data('amount')) || 0;
                    const registrationFee = parseFloat($('#registration_fee').val()) || 0;
                    const discountAmount = parseFloat($('#discount_amount').val()) || 0;
                    const isPt = $('#is_pt').is(':checked');
                    const ptFee = isPt ? (parseFloat($('#pt_fee').val()) || 0) : 0;
                    const lockerNo = $('#locker_no').val();
                    const lockerFee = (lockerNo && lockerNo != "") ? (parseFloat($('#locker_fee').val()) || 0) : 0;
                    
                    // Calculate Discount Percentage
                    let discountPercentage = 0;
                    if (planPrice > 0) {
                        discountPercentage = (discountAmount / planPrice) * 100;
                    }
                    $('#discount_percentage').val(Math.round(discountPercentage));
                    
                    // Calculate Total Amount
                    const totalAmount = planPrice + registrationFee + ptFee + lockerFee - discountAmount;
                    $('#total_amount').val(totalAmount.toFixed(2));
                    $('#pay_amount').val(totalAmount.toFixed(2));
                    
                    // Trigger keyup on pay_amount (hidden) to update due_amount if needed
                    $('#pay_amount').trigger('keyup');
                }

                $('#registration_fee, #discount_amount, #pt_fee, #locker_fee').on('keyup change', function() {
                    calculateTotal();
                });

                $('#locker_no').on('change', function() {
                    if ($(this).val() != "") {
                        $('.locker_fee_field').removeClass('d-none');
                    } else {
                        $('.locker_fee_field').addClass('d-none');
                        $('#locker_fee').val(0);
                    }
                    calculateTotal();
                });

                $('#purpose').on('change', function() {
                    if ($(this).val() == "other") {
                        $('.other_purpose_field').removeClass('d-none');
                        $('#other_purpose').attr('required', true);
                    } else {
                        $('.other_purpose_field').addClass('d-none');
                        $('#other_purpose').attr('required', false);
                    }
                });

                $('#gateway').on('change', function() {
                    if ($(this).val() == "bank_payment") {
                        $('.bank_info_container').removeClass('d-none');
                    } else {
                        $('.bank_info_container').addClass('d-none');
                    }
                });
                
                // Initialize visibility on page load
                if ($('#purpose').val() == "other") {
                    $('.other_purpose_field').removeClass('d-none');
                    $('#other_purpose').attr('required', true);
                }

                if ($('#gateway').val() == "bank_payment") {
                    $('.bank_info_container').removeClass('d-none');
                }

                $('#is_pt').on('change', function() {
                    if ($(this).is(':checked')) {
                        $('.pt_fields').removeClass('d-none');
                    } else {
                        $('.pt_fields').addClass('d-none');
                        $('#pt_fee').val(0);
                    }
                    calculateTotal();
                });


                $('#pay_amount, #total_amount').on('keyup change', function() {
                    const amount = parseFloat($('#total_amount').val()) || 0;
                    const payAmount = parseFloat($('#pay_amount').val()) || 0;
                    let dueAmount = amount - payAmount;

                    if (dueAmount > 0) {

                        // check if due has .00 value
                        if (dueAmount % 1 == 0) {
                            dueAmount += '.00'
                        }

                        $('#due_amount').val(dueAmount);
                        $('.due_amount_container').removeClass('d-none');
                    } else {
                        $('.due_amount_container').addClass('d-none');
                        $('#due_amount').val(dueAmount);
                    }
                })
                $('#gateway').on('change', function() {
                    if ($(this).val() == 'bank') {
                        $('.account_details').removeClass('d-none');
                        $('.account_details textarea').removeAttr('disabled');
                        
                        // Auto-fill bank details
                        const bankDetails = $('.bank_info_container pre').text();
                        $('#bank_transaction').val(bankDetails);
                        
                        $('.transaction').addClass('d-none');
                        $('.transaction').attr('disabled', 'disabled');
                    } else {
                        $('.transaction').removeClass('d-none');
                        $('.account_details textarea').removeAttr('disabled');
                        $('.account_details').addClass('d-none');
                        $('.account_details').attr('disabled', 'disabled');
                        $('#bank_transaction').val('');
                    }
                })
                $('.image').on('change', function() {
                    $('.preview').removeClass('d-none');
                })
                setupImagePreview('upload', 'preview');
                
                // Initialize total on load
                calculateTotal();
            });
        })(jQuery);
    </script>
@endpush
