@extends('website.user.layout.layout')
@section('title', __('My Diet Plans'))
@section('user-content')
    <div class="wsus__dashboard_main_contant">
        <div class="wsus__profile_info_top wow fadeInUp">
            <h4><i class="fas fa-utensils"></i> {{ __('My Diet Plans') }}</h4>
        </div>

        <div class="row mt-4">
            @forelse($dietPlans as $dietPlan)
                <div class="col-md-12 mb-4 wow fadeInUp">
                    <div class="card shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center"
                            style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                            <h5 class="mb-0">
                                <i class="fas fa-utensils"></i> {{ __('Diet Plan') }}
                            </h5>
                            <div>
                                @if($dietPlan->status == 'requested')
                                    <span class="badge badge-info">{{ __('Request Sent') }}</span>
                                @elseif($dietPlan->status == 'approved')
                                    <span class="badge badge-success bg-success">{{ __('Approved') }}</span>
                                @elseif($dietPlan->status == 'pending')
                                    <span class="badge badge-warning bg-warning text-dark">{{ __('Pending Approval') }}</span>
                                @elseif($dietPlan->status == 'rejected')
                                    <span class="badge badge-danger bg-danger">{{ __('Rejected') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <p class="mb-2">
                                        <strong><i class="fas fa-calendar"></i> {{ $dietPlan->status == 'requested' ? __('Request Date') : __('Generated Date') }}:</strong>
                                        {{ $dietPlan->created_at->format('d M, Y H:i') }}
                                    </p>
                                </div>
                                @if($dietPlan->approved_at)
                                    <div class="col-md-6">
                                        <p class="mb-2">
                                            <strong><i class="fas fa-check-circle"></i> {{ __('Approved Date') }}:</strong>
                                            {{ $dietPlan->approved_at->format('d M, Y H:i') }}
                                        </p>
                                    </div>
                                @endif
                            </div>

                            @if($dietPlan->status == 'rejected' && $dietPlan->rejection_reason)
                                <div class="alert alert-danger mb-3">
                                    <strong><i class="fas fa-times-circle"></i> {{ __('Rejection Reason') }}:</strong><br>
                                    {{ $dietPlan->rejection_reason }}
                                </div>
                            @endif

                            @if($dietPlan->status == 'approved')
                                <div class="diet-plan-preview mb-3 p-3 bg-light rounded">
                                    {!! \App\Helpers\DietPlanFormatter::toWeeklyGrid($dietPlan->plan_content) !!}
                                </div>
                                <a href="{{ route('website.user.diet-plans.show', $dietPlan->id) }}" 
                                    class="btn btn-primary">
                                    <i class="fas fa-eye"></i> {{ __('View Full Plan') }}
                                </a>
                            @else
                                <div class="alert alert-info mb-0">
                                    @if($dietPlan->status == 'requested')
                                        <i class="fas fa-paper-plane"></i> 
                                        {{ __('Your diet plan request has been sent. Admin will generate your plan and notify you once it is ready.') }}
                                    @elseif($dietPlan->status == 'pending')
                                        <i class="fas fa-clock"></i> 
                                        {{ __('Your diet plan is pending admin approval. You will be able to view it once approved.') }}
                                    @else
                                        <i class="fas fa-info-circle"></i> 
                                        {{ __('This diet plan has been rejected. You can request a new plan from the dashboard.') }}
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 wow fadeInUp">
                    <div class="card shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-utensils fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">{{ __('No Diet Plans Found') }}</h5>
                            <p class="text-muted">{{ __('You haven\'t requested any diet plans yet.') }}</p>
                            <a href="{{ route('website.user.dashboard') }}" class="btn btn-primary mt-3">
                                <i class="fas fa-plus"></i> {{ __('Request Diet Plan') }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        @if($dietPlans->hasPages())
            <div class="mt-4">
                {{ $dietPlans->links() }}
            </div>
        @endif
    </div>
@endsection

@push('css')
    <style>
        .diet-plan-summary-table {
            margin-bottom: 20px;
        }
        .diet-plan-summary-table thead th {
            background: #8B4513;
            color: #fff;
            font-weight: 600;
            text-align: center;
        }

        .diet-week-grid {
            font-size: 14px;
            background: #fff;
            border: 1px solid #ddd;
        }

        .diet-week-grid thead th {
            background: #8B4513;
            color: #fff;
            font-weight: 700;
            text-align: center;
            vertical-align: middle;
            padding: 12px 8px;
            border: 1px solid #6B3410;
        }

        .diet-week-grid-day-col {
            width: 130px;
        }

        .diet-week-grid-day {
            background: #8B4513;
            color: #fff;
            font-weight: 700;
            vertical-align: top;
            white-space: nowrap;
            padding: 12px 8px;
            border: 1px solid #6B3410;
            text-align: center;
        }

        .diet-week-grid-cell {
            vertical-align: top;
            padding: 10px 8px;
            border: 1px solid #ddd;
            background: #fff;
        }

        .diet-week-grid tbody tr:nth-child(even) .diet-week-grid-cell {
            background: #fafafa;
        }
    </style>
@endpush

