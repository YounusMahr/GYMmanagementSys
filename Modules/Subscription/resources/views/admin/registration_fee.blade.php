@extends('admin.master_layout')
@section('title')
    <title>{{ __('Registration Fee') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Registration Fee') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Registration Fee') => '#',
            ]" />

            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4>{{ __('Registration Fee') }}</h4>
                            </div>

                            <div class="card-body">
                                <form action="{{ route('admin.registration-fee.update') }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="">{{ __('Registration Fee') }} <span class="text-danger">*</span>
                                            </label>

                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">
                                                        {{ currency_icon() }}
                                                    </div>
                                                </div>
                                                <input type="text" name="amount" class="form-control form_control"
                                                    value="{{ (float) $registrationFee->amount }}">
                                            </div>
                                        </div>

                                        <div class="form-group col-md-12">
                                            <x-admin.update-button :text="__('Update')"></x-admin.update-button>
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
