@extends('admin.master_layout')
@section('title')
    <title>{{ __('Update Assign Routine') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Update Assign Routine') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Update Assign Routine') => '#',
            ]" />

            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4>{{ __('Update Assign Routine') }}</h4>
                                <div>
                                    <a href="{{ route('admin.nutrition.assign.routine.index') }}" class="btn btn-primary"><i
                                            class="fa fa-arrow-left"></i> {{ __('Back') }}</a>
                                </div>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.nutrition.assign.routine.update',$schedule?->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="form-group col-md-4">
                                        <label>{{ __('Routine') }} <span class="text-danger">*</span></label>
                                        <select name="nutrition_routine_id" class="form-select select2"
                                            id="nutrition_routine_id">
                                            <option value="" disabled selected>{{ __('Select Routine') }}
                                            </option>
                                            @foreach ($routines as $routine)
                                                <option {{ $routine->id == old('nutrition_routine_id',$schedule?->nutrition_routine_id) ? 'selected' : '' }}
                                                    value="{{ $routine->id }}">{{ $routine->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('nutrition_routine_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>{{ __('Member') }} <span class="text-danger">*</span></label>
                                        <select name="member_id" class="form-select select2" id="member_id">
                                            <option value="" disabled selected>{{ __('Select Member') }}
                                            </option>
                                            @foreach ($members as $member)
                                                <option {{ $member->id == old('member_id',$schedule?->member_id) ? 'selected' : '' }}
                                                    value="{{ $member->id }}">{{ $member->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('member_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>{{ __('Start Date') }} <span class="text-danger">*</span></label>
                                        <input type="date" name="start_date" class="form-control"
                                            value="{{ old('start_date',$schedule?->start_date) }}">
                                        @error('start_date')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>{{ __('End Date') }} <span class="text-danger">*</span></label>
                                        <input type="date" name="end_date" class="form-control"
                                            value="{{ old('end_date',$schedule?->end_date) }}">
                                        @error('end_date')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <x-admin.update-button :text="__('Update')" />
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div>
@endsection
