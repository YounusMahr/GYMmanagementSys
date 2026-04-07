@extends('website.user.layout.layout')

@section('title', __('Update Routine'))

@section('user-content')
    <div class="wsus__dashboard_main_contant wow fadeInUp">
        <h4>{{ __('Update Routine') }}</h4>
        <form action="{{ route('website.user.nutrition.routines.update', $routine->id) }}"
            class="wsus__dashboard_profile_edit_info" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-xl-12 wow fadeInUp">
                    <label for="title">{{ __('Title') }}</label>
                    <input type="text" name="title" value="{{ old('title', $routine?->title) }}">
                </div>
                <hr>
                <div class="col-xl-12 wow fadeInUp">
                    <ul class="nav nav-pills mt-0 mb-3" id="pills-tab" role="tablist">
                        @foreach ($weekdays as $index => $day)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link text-capitalize {{ $loop->first ? 'active' : '' }}"
                                    id="pills-{{ $day }}-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-{{ $day }}" type="button" role="tab"
                                    aria-controls="pills-{{ $day }}"
                                    aria-selected="true">{{ $day }}</button>
                            </li>
                        @endforeach
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        @foreach ($weekdays as $index => $day)
                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="pills-{{ $day }}"
                                role="tabpanel" aria-labelledby="pills-{{ $day }}-tab">
                                <div class="row g-2 mb-2">
                                    <div class="col-12 col-md-3">
                                        <label class="text-capitalize">{{ __('Breakfast') }}</label>
                                        <textarea name="days[{{ $day }}][breakfast]" rows="4" class="form-control text-area-5">{{ $routine->days[$day]['breakfast'] ?? '' }}</textarea>
                                        <span class="text-danger">{{__('Use \n for new line')}}</span>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <label class="text-capitalize">{{ __('Lunch') }}</label>
                                        <textarea name="days[{{ $day }}][lunch]" rows="4" class="form-control text-area-5">{{ $routine->days[$day]['lunch'] ?? '' }}</textarea>
                                        <span class="text-danger">{{__('Use \n for new line')}}</span>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <label class="text-capitalize">{{ __('Snacks') }}</label>
                                        <textarea name="days[{{ $day }}][snack]" rows="4" class="form-control text-area-5">{{ $routine->days[$day]['snack'] ?? '' }}</textarea>
                                        <span class="text-danger">{{__('Use \n for new line')}}</span>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <label class="text-capitalize">{{ __('Dinner') }}</label>
                                        <textarea name="days[{{ $day }}][dinner]" rows="4" class="form-control text-area-5">{{ $routine->days[$day]['dinner'] ?? '' }}</textarea>
                                        <span class="text-danger">{{__('Use \n for new line')}}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-xl-12 wow fadeInUp">
                    <ul class="d-flex flex-wrap">
                        <li><a href="{{ route('website.user.nutrition.routines.index') }}"
                                class="common_btn common_btn_2">{{ __('Cancel') }}</a>
                        </li>
                        <li><button type="submit" class="common_btn common_btn_2">{{ __('Save') }}</button>
                        </li>
                    </ul>
                </div>
            </div>
        </form>
    </div>
@endsection
