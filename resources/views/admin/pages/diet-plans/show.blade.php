@extends('admin.master_layout')
@section('title')
    <title>{{ __('View Diet Plan') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <div class="section-header-back">
                    <a href="{{ route('admin.diet-plans.index') }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
                </div>
                <h1>{{ __('View Diet Plan') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item active"><a href="{{ route('admin.diet-plans.index') }}">{{ __('Diet Plans') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('View Plan') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4><i class="fas fa-utensils"></i> {{ __('Diet Plan Details') }}</h4>
                                <div>
                                    @if($dietPlan->status == 'requested')
                                        <button type="button" class="btn btn-primary" id="btnGeneratePlanShow" data-url="{{ route('admin.diet-plans.generate', $dietPlan->id) }}">
                                            <i class="fas fa-magic"></i> {{ __('Generate Plan') }}
                                        </button>
                                        <button type="button" class="btn btn-danger" onclick="rejectDietPlan({{ $dietPlan->id }})">
                                            <i class="fas fa-times"></i> {{ __('Reject Request') }}
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-secondary" id="btnRegeneratePlanShow" data-url="{{ route('admin.diet-plans.regenerate', $dietPlan->id) }}">
                                            <i class="fas fa-sync-alt"></i> {{ __('Regenerate') }}
                                        </button>
                                        <a href="{{ route('admin.diet-plans.edit', $dietPlan->id) }}" class="btn btn-warning">
                                            <i class="fas fa-edit"></i> {{ __('Edit') }}
                                        </a>
                                        @if($dietPlan->status == 'pending')
                                            <button type="button" class="btn btn-success" onclick="approveDietPlan({{ $dietPlan->id }})">
                                                <i class="fas fa-check"></i> {{ __('Approve') }}
                                            </button>
                                            <button type="button" class="btn btn-danger" onclick="rejectDietPlan({{ $dietPlan->id }})">
                                                <i class="fas fa-times"></i> {{ __('Reject') }}
                                            </button>
                                        @endif
                                    @endif
                                    <button type="button" class="btn btn-danger" onclick="deleteDietPlan({{ $dietPlan->id }})">
                                        <i class="fas fa-trash"></i> {{ __('Delete') }}
                                    </button>
                                    <a href="{{ route('admin.diet-plans.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> {{ __('Back') }}
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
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
                                                <th>{{ __('Status') }}</th>
                                                <td>
                                                    @if($dietPlan->status == 'requested')
                                                        <span class="badge badge-info">{{ __('Requested') }}</span>
                                                    @elseif($dietPlan->status == 'approved')
                                                        <span class="badge badge-success">{{ __('Approved') }}</span>
                                                    @elseif($dietPlan->status == 'pending')
                                                        <span class="badge badge-warning">{{ __('Pending') }}</span>
                                                    @elseif($dietPlan->status == 'rejected')
                                                        <span class="badge badge-danger">{{ __('Rejected') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Generated Date') }}</th>
                                                <td>{{ $dietPlan->created_at->format('d M, Y H:i:s') }}</td>
                                            </tr>
                                            @if($dietPlan->approvedBy)
                                                <tr>
                                                    <th>{{ __('Approved By') }}</th>
                                                    <td>{{ $dietPlan->approvedBy->name }}</td>
                                                </tr>
                                            @endif
                                            @if($dietPlan->approved_at)
                                                <tr>
                                                    <th>{{ __('Approved At') }}</th>
                                                    <td>{{ $dietPlan->approved_at->format('d M, Y H:i:s') }}</td>
                                                </tr>
                                            @endif
                                            @if($dietPlan->rejection_reason)
                                                <tr>
                                                    <th>{{ __('Rejection Reason') }}</th>
                                                    <td>{{ $dietPlan->rejection_reason }}</td>
                                                </tr>
                                            @endif
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>{{ __('Member Information') }}</h6>
                                        <table class="table table-bordered">
                                            <tr>
                                                <th width="40%">{{ __('Age') }}</th>
                                                <td>{{ $dietPlan->member->age ?? ($dietPlan->member->dob ? date_diff(date_create($dietPlan->member->dob), date_create('now'))->y : 'N/A') }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Location') }}</th>
                                                <td>{{ $dietPlan->member->location ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Marital Status') }}</th>
                                                <td>{{ $dietPlan->member->marital_status ? ucfirst(str_replace('_', ' ', $dietPlan->member->marital_status)) : 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Profession') }}</th>
                                                <td>{{ $dietPlan->member->profession ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Height') }}</th>
                                                <td>{{ $dietPlan->member->height ? $dietPlan->member->height . ' cm' : 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Weight') }}</th>
                                                <td>{{ $dietPlan->member->weight ? $dietPlan->member->weight . ' kg' : 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Purpose') }}</th>
                                                <td>{{ $dietPlan->member->purpose ? ucfirst(str_replace('_', ' ', $dietPlan->member->purpose)) : 'N/A' }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                @if($dietPlan->status == 'requested' || empty($dietPlan->plan_content))
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle"></i> {{ __('User has requested a diet plan. Click "Generate Plan" above to generate the plan using AI.') }}
                                    </div>
                                @else
                                    <div class="section-title mb-3">{{ __('Diet Plan Content') }}</div>
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            {!! \App\Helpers\DietPlanFormatter::toWeeklyGrid($dietPlan->plan_content) !!}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Generate Plan Loading Modal -->
    <div class="modal fade" id="generatePlanModal" tabindex="-1" role="dialog" aria-labelledby="generatePlanModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body text-center py-5">
                    <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
                        <span class="sr-only">{{ __('Loading...') }}</span>
                    </div>
                    <p class="mt-3 mb-0">{{ __('Generating diet plan...') }}</p>
                    <p class="text-muted small">{{ __('This may take a few moments. Please wait.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">{{ __('Reject Diet Plan') }}</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="rejectForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="rejection_reason">{{ __('Rejection Reason') }} <span class="text-muted">({{ __('Optional') }})</span></label>
                            <textarea name="rejection_reason" id="rejection_reason" rows="4" 
                                class="form-control" 
                                placeholder="{{ __('Enter reason for rejection (optional)') }}"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                        <button type="submit" class="btn btn-danger">{{ __('Reject') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">{{ __('Delete Diet Plan') }}</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p>{{ __('Are you sure you want to delete this diet plan? This action cannot be undone.') }}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                        <button type="submit" class="btn btn-danger">{{ __('Delete') }}</button>
                    </div>
                </form>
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
    </style>
@endpush

@push('js')
    <script>
        $(document).ready(function() {
            function submitGenerateOrRegenerate(url, confirmMsg) {
                if (!confirm(confirmMsg)) {
                    return;
                }
                $('#generatePlanModal').modal('show');
                $.ajax({
                    url: url,
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(response) {
                        $('#generatePlanModal').modal('hide');
                        if (response.redirect) {
                            window.location.href = response.redirect;
                        } else {
                            location.reload();
                        }
                    },
                    error: function(xhr) {
                        $('#generatePlanModal').modal('hide');
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : '{{ __("An error occurred. Please try again.") }}';
                        alert(msg);
                        if (xhr.status !== 422) {
                            location.reload();
                        }
                    }
                });
            }
            $('#btnGeneratePlanShow').on('click', function() {
                var url = $(this).data('url');
                submitGenerateOrRegenerate(url, '{{ __('Generate diet plan for this user? This may take a moment.') }}');
            });
            $('#btnRegeneratePlanShow').on('click', function() {
                var url = $(this).data('url');
                submitGenerateOrRegenerate(url, '{{ __('Regenerate diet plan? This will replace the current plan and set status to Pending. This may take a moment.') }}');
            });
        });

        function approveDietPlan(id) {
            if (confirm("{{ __('Are you sure you want to approve this diet plan?') }}")) {
                $.ajax({
                    url: "{{ url('admin/diet-plans') }}/" + id + "/approve",
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        location.reload();
                    },
                    error: function(xhr) {
                        alert('{{ __("An error occurred. Please try again.") }}');
                    }
                });
            }
        }

        function rejectDietPlan(id) {
            $('#rejectForm').attr('action', "{{ url('admin/diet-plans') }}/" + id + "/reject");
            $('#rejectModal').modal('show');
        }

        $('#rejectForm').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    $('#rejectModal').modal('hide');
                    location.reload();
                },
                error: function(xhr) {
                    alert('{{ __("An error occurred. Please try again.") }}');
                }
            });
        });

        function deleteDietPlan(id) {
            $('#deleteForm').attr('action', "{{ url('admin/diet-plans') }}/" + id);
            $('#deleteModal').modal('show');
        }

        $('#deleteForm').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    $('#deleteModal').modal('hide');
                    window.location.href = "{{ route('admin.diet-plans.index') }}";
                },
                error: function(xhr) {
                    alert('{{ __("An error occurred. Please try again.") }}');
                }
            });
        });
    </script>
@endpush

