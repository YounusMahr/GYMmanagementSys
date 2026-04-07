@extends('website.user.layout.layout')

@section('title', __('Routine List'))

@section('user-content')
    <div class="wsus__dashboard_main_contant wow fadeInUp">
        <h4 class="d-flex flex-wrap justify-content-between">{{ __('Routine List') }}
            <div class="d-flex gap-2">
                <a href="{{ route('website.user.nutrition.schedules.index') }}" class="dash_add_new_address"><i
                        class="fas fa-long-arrow-left"></i> 
                    {{ __('Nutrition Schedule') }}</a>
                <a href="{{ route('website.user.nutrition.routines.create') }}" class="dash_add_new_address"><i
                        class="far fa-plus"></i>
                    {{ __('Add New') }}</a>
            </div>
        </h4>
        <div class="wsus__dashboard_order">
            <div class="row">
                @if (!$routines->isEmpty())
                    <div class="col-12 wow fadeInUp">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="serial">{{ __('SN') }}</th>
                                        <th class="package">{{ __('Title') }}</th>
                                        <th class="p_date">{{ __('Trainer') }}</th>
                                        <th class="e_date">{{ __('Days') }}</th>
                                        <th class="action">{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($routines as $routine)
                                        <tr>
                                            <td class="serial">{{ $loop->index + 1 }}</td>
                                            <td class="package">
                                                {{ $routine->title }}
                                            </td>
                                            <td class="p_date">
                                                {{ $routine?->trainer?->name }}
                                            </td>
                                            <td class="e_date">
                                                @foreach ($routine->days as $day => $meals)
                                                    @if (!empty($meals['breakfast']) || !empty($meals['lunch']) || !empty($meals['dinner']) || !empty($meals['snack']))
                                                        <span class="badge bg-primary me-1">{{ ucfirst($day) }}</span>
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td class="action">
                                                <a href="{{ route('website.user.nutrition.routines.edit', $routine->id) }}"
                                                    class="dash_edit_btn"><i class="far fa-edit"></i></a>

                                                <a class="dash_del_icon" href="javascript:;"
                                                    onclick="deleteRoutine({{ $routine->id }})"><i
                                                        class="fas fa-trash-alt"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    @include('components.no-data-found', ['message' => __('No Routine Found')])
                @endif
            </div>
            @if ($routines->lastPage() > 1)
                <div class="row">
                    <div class="col-12 wow fadeInUp vis-animation">
                        <div class="wsus__pagination mt_60">
                            {{ $routines->links('vendor.pagination.frontend') }}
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
                            {{ __('Want to delete this routine') }} ?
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
        function deleteRoutine(id) {
            var url = "{{ route('website.user.nutrition.routines.destroy', ':id') }}";
            url = url.replace(':id', id);

            $('.modal_form').attr('action', url);
            $('#exampleModal').modal('show');

        }
    </script>
@endpush
