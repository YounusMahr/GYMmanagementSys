@extends('website.user.layout.layout')

@section('title', __('Routine'))

@section('user-content')
    <div class="wsus__dashboard_main_contant wow fadeInUp">
        <div class="text-center">
            <h4>{{ $schedule?->routine?->title }}</h4>
            <p><strong>{{ __('Trainer') }}:</strong> {{ $schedule?->routine?->trainer?->name }}</p>
            <p><strong>{{ __('Start Date') }}:</strong> {{ formattedDate($schedule?->start_date) }}</p>
            <p><strong>{{ __('End Date') }}:</strong> {{ formattedDate($schedule?->end_date) }}</p>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ route('website.user.nutrition.schedules.show', ['schedule' => $schedule->id, 'week' => $currentWeek - 1]) }}"
                class="btn btn-sm btn-primary {{ $currentWeek <= 1 ? 'disabled' : '' }}">
                <i class="fas fa-long-arrow-left"></i> {{ __('Previous Week') }}
            </a>

            <h5>
                {{ __('Week') }} {{ $currentWeek }}
                ({{ $selectedWeek['start']?->format('M d') }} - {{ $selectedWeek['end']?->format('M d, Y') }})
            </h5>

            <a href="{{ route('website.user.nutrition.schedules.show', ['schedule' => $schedule->id, 'week' => $currentWeek + 1]) }}"
                class="btn btn-sm btn-primary {{ $currentWeek >= $totalWeeks ? 'disabled' : '' }}">
                {{ __('Next Week') }} <i class="fas fa-long-arrow-right"></i>
            </a>
        </div>
        <div class="wsus__dashboard_order">
            <div class="row">
                <div class="col-12 wow fadeInUp">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="serial">{{ __('Day') }}</th>
                                    <th class="package">{{ __('Breakfast') }}</th>
                                    <th class="p_date">{{ __('Lunch') }}</th>
                                    <th class="e_date">{{ __('Snacks') }}</th>
                                    <th class="price">{{ __('Dinner') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($weekdays as $dayInfo)
                                    @if (
                                        !empty($dayInfo['meals']['breakfast']) ||
                                            !empty($dayInfo['meals']['lunch']) ||
                                            !empty($dayInfo['meals']['snack']) ||
                                            !empty($dayInfo['meals']['dinner']))
                                        <tr>
                                            <td>
                                                {{ $dayInfo['day'] }} <br>
                                                <small>{{ $dayInfo['date'] }}</small>
                                            </td>
                                            <td>{!! clean(processingRouteList($dayInfo['meals']['breakfast'] ?? '')) !!}</td>
                                            <td>{!! clean(processingRouteList($dayInfo['meals']['lunch'] ?? '')) !!}</td>
                                            <td>{!! clean(processingRouteList($dayInfo['meals']['snack'] ?? '')) !!}</td>
                                            <td>{!! clean(processingRouteList($dayInfo['meals']['dinner'] ?? '')) !!}</td>
                                        </tr>
                                    @endif
                                @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
