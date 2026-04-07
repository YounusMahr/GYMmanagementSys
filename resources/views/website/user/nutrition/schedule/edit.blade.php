@extends('website.user.layout.layout')

@section('title', __('Update Assign Routine'))

@section('user-content')
    <div class="wsus__dashboard_main_contant wow fadeInUp">
        <h4>{{ __('Update Assign Routine') }}</h4>
        <form action="{{ route('website.user.nutrition.schedules.update',$schedule->id) }}" class="wsus__dashboard_profile_edit_info" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-xl-6 wow fadeInUp">
                    <label for="nutrition_routine_id">{{ __('Routine') }}</label>
                    <select id="nutrition_routine_id" class="select_2 state" name="nutrition_routine_id">
                        <option value="" selected disabled>{{ __('Select Routine') }}</option>
                        @foreach ($routines as $routine)
                            <option {{ $routine->id == old('nutrition_routine_id',$schedule?->nutrition_routine_id) ? 'selected' : '' }}
                                value="{{ $routine->id }}">{{ $routine->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-xl-6 wow fadeInUp">
                    <label for="member_id">{{ __('Member') }}</label>
                    <select id="member_id" class="select_2 state" name="member_id">
                        <option value="" selected disabled>{{ __('Select Member') }}</option>
                        @foreach ($members as $member)
                            <option {{ $member->id == old('member_id',$schedule?->member_id) ? 'selected' : '' }} value="{{ $member->id }}">
                                {{ $member->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-xl-6 wow fadeInUp">
                    <label for="start_date">{{ __('Start Date') }}</label>
                    <input id="start_date" type="date" name="start_date"
                        value="{{ old('start_date',$schedule?->start_date) }}">
                </div>
                <div class="col-xl-6 wow fadeInUp">
                    <label for="end_date">{{ __('End Date') }}</label>
                    <input id="end_date" type="date" name="end_date"
                        value="{{ old('end_date',$schedule?->end_date) }}">
                </div>
                <div class="col-xl-12 wow fadeInUp">
                    <ul class="d-flex flex-wrap">
                        <li><a href="{{ route('website.user.nutrition.schedules.index') }}"
                                class="common_btn common_btn_2">{{ __('Cancel') }}</a>
                        </li>
                        <li><button type="submit" class="common_btn common_btn_2">{{ __('Update') }}</button>
                        </li>
                    </ul>
                </div>
            </div>
        </form>
    </div>
@endsection
