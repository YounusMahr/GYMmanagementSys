@extends('website.user.layout.layout')
@section('title', __('View Diet Plan'))
@section('user-content')
    <div class="wsus__dashboard_main_contant">
        <div class="wsus__profile_info_top wow fadeInUp d-flex justify-content-between align-items-center">
            <h4><i class="fas fa-utensils"></i> {{ __('Diet Plan Details') }}</h4>
            <a href="{{ route('website.user.diet-plans.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> {{ __('Back to Plans') }}
            </a>
        </div>

        <div class="row mt-4">
            <div class="col-12 wow fadeInUp">
                <div class="card shadow-sm">
                    <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-utensils"></i> {{ __('Diet Plan') }}
                            </h5>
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
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="40%">{{ __('Generated Date') }}</th>
                                        <td>{{ $dietPlan->created_at->format('d M, Y H:i:s') }}</td>
                                    </tr>
                                    @if($dietPlan->approved_at)
                                        <tr>
                                            <th>{{ __('Approved Date') }}</th>
                                            <td>{{ $dietPlan->approved_at->format('d M, Y H:i:s') }}</td>
                                        </tr>
                                    @endif
                                    @if($dietPlan->status == 'rejected' && $dietPlan->rejection_reason)
                                        <tr>
                                            <th>{{ __('Rejection Reason') }}</th>
                                            <td>{{ $dietPlan->rejection_reason }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>

                        @if($dietPlan->status == 'approved')
                            <div class="section-title mb-3">{{ __('Diet Plan Content') }}</div>
                            <div class="diet-plan-content p-4 bg-light rounded">
                                {!! \App\Helpers\DietPlanFormatter::toWeeklyGrid($dietPlan->plan_content) !!}
                            </div>
                        @elseif($dietPlan->status == 'requested')
                            <div class="alert alert-info">
                                <i class="fas fa-paper-plane"></i> 
                                {{ __('Your diet plan request has been sent. Admin will generate your plan and notify you once it is ready.') }}
                            </div>
                        @elseif($dietPlan->status == 'pending')
                            <div class="alert alert-warning">
                                <i class="fas fa-clock"></i> 
                                {{ __('Your diet plan is pending admin approval. You will be able to view it once approved.') }}
                            </div>
                        @else
                            <div class="alert alert-danger">
                                <i class="fas fa-times-circle"></i> 
                                {{ __('This diet plan has been rejected. You can request a new plan from the dashboard.') }}
                                @if($dietPlan->rejection_reason)
                                    <br><br>
                                    <strong>{{ __('Reason') }}:</strong> {{ $dietPlan->rejection_reason }}
                                @endif
                            </div>
                        @endif

                        <div class="mt-4">
                            <a href="{{ route('website.user.diet-plans.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> {{ __('Back to Plans') }}
                            </a>
                            @if($dietPlan->status == 'approved')
                                <button onclick="window.print()" class="btn btn-primary">
                                    <i class="fas fa-print"></i> {{ __('Print Plan') }}
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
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

        @media print {
            .wsus__profile_info_top,
            .btn,
            .card-header {
                display: none !important;
            }
            .diet-plan-content {
                border: none !important;
                padding: 0 !important;
            }
        }
    </style>
@endpush

