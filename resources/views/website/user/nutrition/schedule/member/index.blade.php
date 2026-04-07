@extends('website.user.layout.layout')

@section('title', 'Nutrition Schedule')

@section('user-content')
    <div class="wsus__dashboard_main_contant wow fadeInUp">
        <h4 class="d-flex flex-wrap justify-content-between">{{ __('Nutrition Schedule') }}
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
                                        <th class="package">{{ __('Trainer') }}</th>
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
                                                {{ $schedule?->routine?->trainer?->name }}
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
                                                    class="dash_edit_btn"><i class="far fa-eye"></i></a>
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
@endsection