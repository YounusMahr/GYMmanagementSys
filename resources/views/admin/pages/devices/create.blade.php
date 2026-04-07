@extends('admin.master_layout')
@section('title')
    <title>{{ __('Create Device') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <div class="section-header-back">
                    <a href="{{ route('admin.devices.index') }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
                </div>
                <h1>{{ __('Create Device') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item active"><a href="{{ route('admin.devices.index') }}">{{ __('Devices') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('Create Device') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ route('admin.devices.store') }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">{{ __('Device Name') }} <span class="text-danger">*</span></label>
                                                <input type="text" name="name" id="name" class="form-control"
                                                    value="{{ old('name') }}" required
                                                    placeholder="{{ __('e.g., Main Entrance Device') }}">
                                                @error('name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="ip_address">{{ __('IP Address') }} <span class="text-danger">*</span></label>
                                                <input type="text" name="ip_address" id="ip_address" class="form-control"
                                                    value="{{ old('ip_address') }}" required
                                                    placeholder="{{ __('e.g., 192.168.100.97') }}">
                                                @error('ip_address')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="username">{{ __('Username') }} <span class="text-danger">*</span></label>
                                                <input type="text" name="username" id="username" class="form-control"
                                                    value="{{ old('username') }}" required
                                                    placeholder="{{ __('e.g., admin') }}">
                                                @error('username')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="password">{{ __('Password') }} <span class="text-danger">*</span></label>
                                                <input type="password" name="password" id="password" class="form-control"
                                                    value="{{ old('password') }}" required>
                                                @error('password')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="port">{{ __('Port') }}</label>
                                                <input type="number" name="port" id="port" class="form-control"
                                                    value="{{ old('port', 80) }}" min="1" max="65535"
                                                    placeholder="{{ __('Default: 80') }}">
                                                <small class="text-muted">{{ __('Default port is 80 (HTTP)') }}</small>
                                                @error('port')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="status">{{ __('Status') }}</label>
                                                <select name="status" id="status" class="form-control">
                                                    <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>
                                                        {{ __('Active') }}
                                                    </option>
                                                    <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>
                                                        {{ __('Inactive') }}
                                                    </option>
                                                </select>
                                                <small class="text-muted">{{ __('Only active devices will be used for sync') }}</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <h5 class="mb-3">{{ __('iSUP Settings (for receiving device logs)') }}</h5>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="isup_domain">{{ __('iSUP Domain') }}</label>
                                                <input type="text" name="isup_domain" id="isup_domain" class="form-control"
                                                    value="{{ old('isup_domain') }}"
                                                    placeholder="gymsystem.com">
                                                <small class="text-muted">{{ __('Domain where device will send logs') }}</small>
                                                @error('isup_domain')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="isup_port">{{ __('iSUP Port') }}</label>
                                                <input type="number" name="isup_port" id="isup_port" class="form-control"
                                                    value="{{ old('isup_port') }}" min="1" max="65535"
                                                    placeholder="7660">
                                                <small class="text-muted">{{ __('Port where device will send logs') }}</small>
                                                @error('isup_port')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="isup_device_id">{{ __('iSUP Device ID') }}</label>
                                                <input type="text" name="isup_device_id" id="isup_device_id" class="form-control"
                                                    value="{{ old('isup_device_id') }}"
                                                    placeholder="6">
                                                <small class="text-muted">{{ __('Device ID configured on device') }}</small>
                                                @error('isup_device_id')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="isup_encryption_key">{{ __('iSUP Encryption Key') }}</label>
                                                <input type="text" name="isup_encryption_key" id="isup_encryption_key" class="form-control"
                                                    value="{{ old('isup_encryption_key') }}"
                                                    placeholder="7Weceyt/8jrej789...">
                                                <small class="text-muted">{{ __('Encryption key for iSUP communication') }}</small>
                                                @error('isup_encryption_key')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save"></i> {{ __('Save Device') }}
                                            </button>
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

