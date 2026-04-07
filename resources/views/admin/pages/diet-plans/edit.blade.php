@extends('admin.master_layout')
@section('title')
    <title>{{ __('Edit Diet Plan') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <div class="section-header-back">
                    <a href="{{ route('admin.diet-plans.index') }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
                </div>
                <h1>{{ __('Edit Diet Plan') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item active"><a href="{{ route('admin.diet-plans.index') }}">{{ __('Diet Plans') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('Edit Plan') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4><i class="fas fa-edit"></i> {{ __('Edit Diet Plan') }}</h4>
                                <div>
                                    <a href="{{ route('admin.diet-plans.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> {{ __('Back') }}
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.diet-plans.update', $dietPlan->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <th width="40%">{{ __('Member Name') }}</th>
                                                    <td>{{ $dietPlan->member->user->name ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>{{ __('Member ID') }}</th>
                                                    <td>{{ $dietPlan->member->member_id ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>{{ __('Generated Date') }}</th>
                                                    <td>{{ $dietPlan->created_at->format('d M, Y H:i:s') }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="status">{{ __('Status') }} <span class="text-danger">*</span></label>
                                                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                                    <option value="pending" {{ old('status', $dietPlan->status) == 'pending' ? 'selected' : '' }}>{{ __('Pending') }}</option>
                                                    <option value="approved" {{ old('status', $dietPlan->status) == 'approved' ? 'selected' : '' }}>{{ __('Approved') }}</option>
                                                    <option value="rejected" {{ old('status', $dietPlan->status) == 'rejected' ? 'selected' : '' }}>{{ __('Rejected') }}</option>
                                                </select>
                                                @error('status')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="form-group" id="rejection_reason_group" style="display: {{ old('status', $dietPlan->status) == 'rejected' ? 'block' : 'none' }};">
                                                <label for="rejection_reason">{{ __('Rejection Reason') }} <span class="text-danger" id="rejection_required" style="display: {{ old('status', $dietPlan->status) == 'rejected' ? 'inline' : 'none' }};">*</span></label>
                                                <textarea name="rejection_reason" id="rejection_reason" rows="4" 
                                                    class="form-control @error('rejection_reason') is-invalid @enderror"
                                                    placeholder="{{ __('Enter reason for rejection') }}">{{ old('rejection_reason', $dietPlan->rejection_reason) }}</textarea>
                                                @error('rejection_reason')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="plan_content">{{ __('Diet Plan Content') }} <span class="text-danger">*</span></label>
                                        <textarea name="plan_content" id="plan_content" rows="20" 
                                            class="form-control @error('plan_content') is-invalid @enderror" 
                                            required
                                            placeholder="{{ __('Enter diet plan content') }}">{{ old('plan_content', $dietPlan->plan_content) }}</textarea>
                                        @error('plan_content')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <small class="form-text text-muted">{{ __('Edit the diet plan content as needed') }}</small>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> {{ __('Update Diet Plan') }}
                                        </button>
                                        <a href="{{ route('admin.diet-plans.index') }}" class="btn btn-secondary">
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
            $('#status').on('change', function() {
                if ($(this).val() == 'rejected') {
                    $('#rejection_reason_group').show();
                    $('#rejection_required').show();
                    $('#rejection_reason').attr('required', true);
                } else {
                    $('#rejection_reason_group').hide();
                    $('#rejection_required').hide();
                    $('#rejection_reason').removeAttr('required');
                }
            });
        });
    </script>
@endpush

