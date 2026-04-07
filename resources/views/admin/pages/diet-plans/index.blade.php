@extends('admin.master_layout')
@section('title')
    <title>{{ __('Diet Plans') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('Diet Plans') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('Diet Plans') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>{{ __('All Diet Plans') }}</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th width="5%">{{ __('SN') }}</th>
                                                <th width="15%">{{ __('Member') }}</th>
                                                <th width="10%">{{ __('Member ID') }}</th>
                                                <th width="15%">{{ __('Generated Date') }}</th>
                                                <th width="12%">{{ __('Status') }}</th>
                                                <th width="15%">{{ __('Approved By') }}</th>
                                                <th width="15%">{{ __('Approved At') }}</th>
                                                <th width="13%">{{ __('Action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($dietPlans as $index => $dietPlan)
                                                <tr>
                                                    <td>{{ $loop->index + 1 + ($dietPlans->currentPage() - 1) * $dietPlans->perPage() }}</td>
                                                    <td>
                                                        <strong>{{ $dietPlan->member->user->name ?? 'N/A' }}</strong>
                                                    </td>
                                                    <td>{{ $dietPlan->member->member_id ?? 'N/A' }}</td>
                                                    <td>{{ $dietPlan->created_at->format('d M, Y H:i') }}</td>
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
                                                    <td>
                                                        @if($dietPlan->approvedBy)
                                                            {{ $dietPlan->approvedBy->name }}
                                                        @else
                                                            <span class="text-muted">{{ __('N/A') }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($dietPlan->approved_at)
                                                            {{ $dietPlan->approved_at->format('d M, Y H:i') }}
                                                        @else
                                                            <span class="text-muted">{{ __('N/A') }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="btn-group">
                                                            <a href="{{ route('admin.diet-plans.show', $dietPlan->id) }}" 
                                                                class="btn btn-info btn-sm" title="{{ __('View') }}">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            @if($dietPlan->status == 'requested')
                                                                <button type="button" class="btn btn-primary btn-sm btn-generate-plan" title="{{ __('Generate Plan') }}" data-id="{{ $dietPlan->id }}" data-url="{{ route('admin.diet-plans.generate', $dietPlan->id) }}">
                                                                    <i class="fas fa-magic"></i> {{ __('Generate Plan') }}
                                                                </button>
                                                            @else
                                                                <button type="button" class="btn btn-secondary btn-sm btn-regenerate-plan" title="{{ __('Regenerate Plan') }}" data-id="{{ $dietPlan->id }}" data-url="{{ route('admin.diet-plans.regenerate', $dietPlan->id) }}">
                                                                    <i class="fas fa-sync-alt"></i> {{ __('Regenerate') }}
                                                                </button>
                                                                <a href="{{ route('admin.diet-plans.edit', $dietPlan->id) }}" 
                                                                    class="btn btn-warning btn-sm" title="{{ __('Edit') }}">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                                @if($dietPlan->status == 'pending')
                                                                    <button type="button" 
                                                                        class="btn btn-success btn-sm" 
                                                                        onclick="approveDietPlan({{ $dietPlan->id }})"
                                                                        title="{{ __('Approve') }}">
                                                                        <i class="fas fa-check"></i>
                                                                    </button>
                                                                    <button type="button" 
                                                                        class="btn btn-danger btn-sm" 
                                                                        onclick="rejectDietPlan({{ $dietPlan->id }})"
                                                                        title="{{ __('Reject') }}">
                                                                        <i class="fas fa-times"></i>
                                                                    </button>
                                                                @endif
                                                            @endif
                                                            <button type="button" 
                                                                class="btn btn-danger btn-sm" 
                                                                onclick="deleteDietPlan({{ $dietPlan->id }})"
                                                                title="{{ __('Delete') }}">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="8" class="text-center">
                                                        <div class="py-4">
                                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                                            <p class="text-muted">{{ __('No diet plans found') }}</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                @if($dietPlans->hasPages())
                                    <div class="mt-3">
                                        {{ $dietPlans->links() }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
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
            $('.btn-generate-plan').on('click', function() {
                var url = $(this).data('url');
                submitGenerateOrRegenerate(url, '{{ __('Generate diet plan for this user? This may take a moment.') }}');
            });
            $('.btn-regenerate-plan').on('click', function() {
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
                    location.reload();
                },
                error: function(xhr) {
                    alert('{{ __("An error occurred. Please try again.") }}');
                }
            });
        });
    </script>
@endpush

