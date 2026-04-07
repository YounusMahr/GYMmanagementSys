@extends('website.user.layout.layout')

@section('title', 'Nutrition Schedule')

@section('user-content')
    <div class="wsus__dashboard_main_contant wow fadeInUp">
        <h4 class="d-flex flex-wrap justify-content-between">{{ __('Nutrition Schedule') }}
            <div class="d-flex gap-2">
                <a
                    href="{{ route('website.user.nutrition.routines.index') }}" class="dash_add_new_address">{{ __('Routine List') }} <i
                        class="fas fa-long-arrow-right"></i> </a>
                <a
                    href="{{ route('website.user.nutrition.schedules.create') }}" class="dash_add_new_address"><i
                        class="far fa-plus"></i>
                    {{ __('Assign Routine') }}</a>
            </div>
        </h4>
        <div class="wsus__dashboard_order">
            <div class="row">
                @if (!$schedules->isEmpty())
                    <div class="col-12 wow fadeInUp">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="serial">{{ __('Routine') }}</th>
                                        <th class="package">{{ __('Member') }}</th>
                                        <th class="p_date">{{ __('Start Date') }}</th>
                                        <th class="e_date">{{ __('End Date') }}</th>
                                        <th class="price">{{ __('Status') }}</th>
                                        <th class="action">{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($schedules as $schedule)
                                        <tr>
                                            <td class="serial">{{ $schedule?->routine->title }}</td>
                                            <td class="package">
                                                {{ $schedule?->member->name }}
                                            </td>
                                            <td class="p_date">
                                                {{ formattedDate($schedule?->start_date) }}
                                            </td>
                                            <td class="e_date">
                                                {{ formattedDate($schedule?->end_date) }}
                                            </td>
                                            <td class="price">
                                                @if ($schedule->start_date > now())
                                                    <span class="badge bg-warning">{{ __('Upcoming') }}</span>
                                                @elseif ($schedule->end_date < now())
                                                    <span class="badge bg-danger">{{ __('Expired') }}</span>
                                                @else
                                                    <span class="badge bg-success">{{ __('Active') }}</span>
                                                @endif
                                            </td>
                                            <td class="action">
                                                <a href="{{ route('website.user.nutrition.schedules.show', $schedule->id) }}"
                                                    class="dash_info_btn"><i class="far fa-eye"></i></a>
                                                    
                                                <a href="{{ route('website.user.nutrition.schedules.edit', $schedule->id) }}"
                                                    class="dash_edit_btn"><i class="far fa-edit"></i></a>

                                                <a class="dash_del_icon" href="javascript:;"
                                                    onclick="deleteSchedule({{ $schedule->id }})"><i
                                                        class="fas fa-trash-alt"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    @include('components.no-data-found', ['message' => __('No Schedule Found')])
                @endif
            </div>
            @if ($schedules->lastPage() > 1)
                <div class="row">
                    <div class="col-12 wow fadeInUp vis-animation">
                        <div class="wsus__pagination mt_60">
                            {{ $schedules->links('vendor.pagination.frontend') }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
    {{-- confirmation modal  --}}

    <div class="wsus__payment">
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal_payment_popup">
                        <p>
                            {{ __('Want to delete this schedule') }} ?
                        </p>

                        <form class="modal_form" action="" id="modal_form" method="POST">
                            @csrf
                            @method('DELETE')

                        </form>

                        <div class="modal-footer">
                            <button type="button" class="modal_closs_btn common_btn common_btn_2"
                                data-bs-dismiss="modal">{{ __('Close') }}</button>
                            <button type="submit" class="common_btn common_btn_2"
                                form="modal_form">{{ __('Confirm') }}</button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function deleteSchedule(id) {
            var url = "{{ route('website.user.nutrition.schedules.destroy', ':id') }}";
            url = url.replace(':id', id);

            $('.modal_form').attr('action', url);
            $('#exampleModal').modal('show');

        }
    </script>
@endpush
