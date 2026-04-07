@extends('admin.master_layout')
@section('title')
    <title>{{ __('Update Routine') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Update Routine') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Update Routine') => '#',
            ]" />

            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4>{{ __('Update Routine') }}</h4>
                                <div>
                                    <a href="{{ route('admin.nutrition.routine.index') }}" class="btn btn-primary"><i
                                            class="fa fa-arrow-left"></i> {{ __('Back') }}</a>
                                </div>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.nutrition.routine.update', $routine) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="form-group col-md-8">
                                            <label>{{ __('Title') }} <span class="text-danger">*</span></label>
                                            <input type="text" id="title" class="form-control" name="title"
                                                value="{{ old('title', $routine->title) }}">
                                            @error('title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>


                                        <div class="form-group col-md-4">
                                            <label>{{ __('Trainer') }} <span class="text-danger">*</span></label>
                                            <select name="trainer_id" class="form-select select2" id="trainer_id">
                                                <option value="" disabled selected>{{ __('Select Trainer') }}
                                                </option>
                                                @foreach ($trainers as $trainer)
                                                    <option
                                                        {{ $trainer->id == old('trainer_id', $routine->trainer_id) ? 'selected' : '' }}
                                                        value="{{ $trainer->id }}">{{ $trainer->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('trainer_id')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <hr>

                                        <div class="form-group col-md-12">
                                            <div class="row">
                                                <div class="col-12 col-md-3">
                                                    <ul class="nav nav-pills flex-column" id="myTab4" role="tablist">
                                                        @foreach ($weekdays as $index => $day)
                                                            <li class="nav-item">
                                                                <a class="nav-link text-capitalize {{ $loop->first ? 'active' : '' }}"
                                                                    id="{{ $day }}-tab" data-bs-toggle="tab"
                                                                    href="#{{ $day }}" role="tab"
                                                                    aria-controls="{{ $day }}"
                                                                    aria-selected="true">{{ $day }}</a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <div class="tab-content no-padding" id="myTab2Content">
                                                        @foreach ($weekdays as $index => $day)
                                                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                                                id="{{ $day }}" role="tabpanel"
                                                                aria-labelledby="{{ $day }}-tab">
                                                                <div class="row g-2 mb-2">
                                                                    <div class="col-12 col-md-3">
                                                                        <label
                                                                            class="text-capitalize">{{ __('Breakfast') }}</label>
                                                                        <textarea name="days[{{ $day }}][breakfast]" rows="4" class="form-control text-area-5">{{ $routine->days[$day]['breakfast'] ?? '' }}</textarea>
                                                                        <span class="text-danger">{{__('Use \n for new line')}}</span>
                                                                    </div>
                                                                    <div class="col-12 col-md-3">
                                                                        <label
                                                                            class="text-capitalize">{{ __('Lunch') }}</label>
                                                                        <textarea name="days[{{ $day }}][lunch]" rows="4" class="form-control text-area-5">{{ $routine->days[$day]['lunch'] ?? '' }}</textarea>
                                                                        <span class="text-danger">{{__('Use \n for new line')}}</span>
                                                                    </div>
                                                                    <div class="col-12 col-md-3">
                                                                        <label
                                                                            class="text-capitalize">{{ __('Snacks') }}</label>
                                                                        <textarea name="days[{{ $day }}][snack]" rows="4" class="form-control text-area-5">{{ $routine->days[$day]['snack'] ?? '' }}</textarea>
                                                                        <span class="text-danger">{{__('Use \n for new line')}}</span>
                                                                    </div>
                                                                    <div class="col-12 col-md-3">
                                                                        <label
                                                                            class="text-capitalize">{{ __('Dinner') }}</label>
                                                                        <textarea name="days[{{ $day }}][dinner]" rows="4" class="form-control text-area-5">{{ $routine->days[$day]['dinner'] ?? '' }}</textarea>
                                                                        <span class="text-danger">{{__('Use \n for new line')}}</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="text-center col-md-8 offset-md-2">
                                            <x-admin.update-button :text="__('Update')" />
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div>
@endsection
