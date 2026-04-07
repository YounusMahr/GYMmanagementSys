@extends('website.user.layout.layout')
@section('title', 'Dashboard')
@section('user-content')
    <div class="wsus__dashboard_main_contant">
        <div class="row">
            <div class="col-md-6 col-xl-4 mb_25 wow fadeInUp">
                <div class="wsus__profile_overview">
                    <p><i class="fas fa-shopping-cart"></i></p>
                    <h4>{{ $totalOrders }}</h4>
                    <p class="name">{{ __('Total Order') }}</p>
                </div>
            </div>
            <div class="col-md-6 col-xl-4 mb_25 wow fadeInUp">
                <div class="wsus__profile_overview green">
                    <p><i class="fas fa-list"></i></p>
                    <h4>{{ $enrollmentCount }}</h4>
                    <p class="name">{{ __('Total Workout Enroll') }}</p>
                </div>
            </div>
            <div class="col-md-6 col-xl-4 mb_25 wow fadeInUp">
                <div class="wsus__profile_overview orange">
                    <p><i class="fas fa-bahai"></i></p>
                    <h4>{{ auth('web')->user()->reviews->count() }}</h4>
                    <p class="name">{{ __('Total Item Review') }}</p>
                </div>
            </div>
            @if($member)
                <div class="col-md-6 col-xl-4 mb_25 wow fadeInUp">
                    <div class="wsus__profile_overview" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); cursor: pointer;" id="generateDietPlanBtn">
                        <p><i class="fas fa-utensils" style="color: white;"></i></p>
                        <h4 style="color: white;">{{ __('Request') }}</h4>
                        <p class="name" style="color: white;">{{ __('Diet Plan') }}</p>
                    </div>
                </div>
            @endif
        </div>
        <div class="wsus__profile_info">
            @if ($currentPlan && $currentPlan->status == 0 && $currentPlan->payment_status == 'pending')
                <div class="wow fadeInUp mb-5">
                    <div class="alert alert-warning">
                        {{ __('Purchase Plan') }} : <strong>{{ $currentPlan->plan_name }}</strong>
                        <br>
                        {{ __('Please wait for admin approval') }}
                    </div>
                </div>
            @elseif ($currentPlan && $currentPlan->renewal_date > now()->format('Y-m-d'))
                <div class="wow fadeInUp mb-5">
                    <div class="alert alert-success">
                        {{ __('Current Membership') }} : <strong>{{ $currentPlan->plan_name }}</strong>
                        <br>
                        {{ __('Renew Date') }} : <strong>{{ $currentPlan->renewal_date }}</strong>
                    </div>
                </div>
            @elseif($currentPlan && $currentPlan->renewal_date < now()->format('Y-m-d'))
                <div class="wow fadeInUp mb-5">
                    <div class="alert alert-danger">
                        {{ __('Current Membership') }} : <strong>{{ $currentPlan->plan_name }}</strong>
                        <br>
                        {{ __('Renew Date') }} : <strong>{{ $currentPlan->renewal_date }}</strong>
                    </div>
                </div>
            @endif

            <div class="wsus__profile_info_top wow fadeInUp">
                <h4>{{ __('Personal Information') }}</h4>
                <a href="{{ route('website.user.edit-profile') }}"
                    class="common_btn common_btn_2">{{ __('Edit Info') }}</a>
            </div>

            <table class="wsus__profile_info_table wow fadeInUp">
                <tbody>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <td>{{ auth()->user()->name }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Phone') }}</th>
                        <td>{{ auth()->user()->phone ?? '(N/A)' }}</td>
                    </tr>
                    <tr class="text-lowercase">
                        <th class="text-capitalize">{{ __('Email') }}</th>
                        <td>{{ auth()->user()->email }}</td>
                    </tr>

                    @if ($member)
                        <tr>
                            <th>{{ __('Member Id') }}</th>
                            <td>{{ $member->member_id ?? '(N/A)' }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('Locker No') }}</th>
                            <td>{{ $member->locker_no ?? '(N/A)' }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('Blood Group') }}</th>
                            <td>{{ $member->blood_group ?? '(N/A)' }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('Gender') }}</th>
                            <td>{{ $member->gender ? ucfirst($member->gender) : '(N/A)' }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('Height') }}</th>
                            <td>
                                {{ $member->height }}
                                @if ($member->height)
                                    (cm)
                                @else
                                    (N/A)
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>{{ __('Weight') }}</th>
                            <td>
                                {{ $member->weight }}
                                @if ($member->weight)
                                    (kg)
                                @else
                                    (N/A)
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>{{ __('Chest') }}</th>
                            <td>
                                {{ $member->chest }}
                                @if ($member->chest)
                                    (inch)
                                @else
                                    (N/A)
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>{{ __('Age') }}</th>
                            <td>
                                @php
                                    $dob = $member->dob;
                                    $age = date_diff(date_create($dob), date_create('now'))->y;
                                @endphp
                                @if ($member->dob)
                                    {{ $age }} {{ __('Years') }}
                                @else
                                    (N/A)
                                @endif
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>

        </div>
    </div>

    <!-- Diet Plan Request Modal -->
    <div class="modal fade" id="dietPlanModal" tabindex="-1" role="dialog" aria-labelledby="dietPlanModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="dietPlanModalLabel">{{ __('Request Diet Plan') }}</h5>
                    <button type="button" class="close diet-plan-modal-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <div id="dietPlanLoader" style="display: none;">
                        <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
                            <span class="sr-only">{{ __('Loading...') }}</span>
                        </div>
                        <p class="mt-3 mb-0">{{ __('Sending your request...') }}</p>
                        <p class="text-muted small">{{ __('Admin will generate your plan and notify you.') }}</p>
                    </div>
                    <div id="dietPlanMessage" style="display: none;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary diet-plan-modal-close" data-dismiss="modal" data-bs-dismiss="modal">{{ __('Close') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            var isGenerating = false;
            
            $('#generateDietPlanBtn').on('click', function(e) {
                e.preventDefault();
                
                if (isGenerating) {
                    return; // Prevent multiple clicks
                }
                
                // Reset modal state
                $('#dietPlanLoader').hide();
                $('#dietPlanMessage').hide().html('');
                
                // Show modal
                $('#dietPlanModal').modal('show');
                
                // Show loader and make AJAX request when modal is fully shown
                $('#dietPlanModal').one('shown.bs.modal', function() {
                    $('#dietPlanLoader').show();
                    $('#dietPlanMessage').hide();
                    isGenerating = true;
                    
                    // Make AJAX request
                    $.ajax({
                        url: "{{ route('website.user.generate-diet-plan') }}",
                        method: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                            'Accept': 'application/json'
                        },
                        success: function(response) {
                            isGenerating = false;
                            $('#dietPlanLoader').hide();
                            $('#dietPlanMessage').show();
                            
                            var successMessage = @json(__('Request for diet plan has sent to admin.'));
                            var errorText = @json(__('Error'));
                            var failedText = @json(__('Failed to send diet plan request'));
                            
                            if (response.success) {
                                $('#dietPlanMessage').html(
                                    '<div class="alert alert-success mb-0" role="alert">' +
                                    '<i class="fas fa-check-circle"></i> ' + successMessage +
                                    '</div>'
                                );
                            } else {
                                $('#dietPlanMessage').html(
                                    '<div class="alert alert-danger" role="alert">' +
                                    '<h6><i class="fas fa-exclamation-circle"></i> ' + errorText + '</h6>' +
                                    '<p class="mb-0">' + (response.message || failedText) + '</p>' +
                                    '</div>'
                                );
                            }
                        },
                        error: function(xhr) {
                            isGenerating = false;
                            $('#dietPlanLoader').hide();
                            $('#dietPlanMessage').show();
                            
                            var errorMessage = @json(__('An error occurred. Please try again.'));
                            var errorText = @json(__('Error'));
                            
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            } else if (xhr.responseText) {
                                try {
                                    var error = JSON.parse(xhr.responseText);
                                    if (error.message) {
                                        errorMessage = error.message;
                                    }
                                } catch(e) {
                                    // Use default message
                                }
                            }
                            
                            $('#dietPlanMessage').html(
                                '<div class="alert alert-danger" role="alert">' +
                                '<h6><i class="fas fa-exclamation-circle"></i> ' + errorText + '</h6>' +
                                '<p class="mb-0">' + errorMessage + '</p>' +
                                '</div>'
                            );
                            
                            // Log error for debugging
                            console.error('Diet Plan Generation Error:', xhr);
                        }
                    });
                });
            });
            
            // Reset modal when it's closed
            $('#dietPlanModal').on('hidden.bs.modal', function() {
                $('#dietPlanLoader').hide();
                $('#dietPlanMessage').hide().html('');
                isGenerating = false;
            });

            // Ensure close button works (Bootstrap 4 and 5)
            $(document).on('click', '#dietPlanModal .diet-plan-modal-close, #dietPlanModal .close', function(e) {
                e.preventDefault();
                $('#dietPlanModal').modal('hide');
            });
        });
    </script>
@endpush
