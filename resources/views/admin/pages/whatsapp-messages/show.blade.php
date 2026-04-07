@extends('admin.master_layout')
@section('title')
    <title>{{ __('WhatsApp Message Campaign Details') }}</title>
@endsection

@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('WhatsApp Message Campaign Details') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item active"><a href="{{ route('admin.whatsapp-messages.index') }}">{{ __('WhatsApp Messages') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('Campaign Details') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="mt-4 row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4><i class="fas fa-info-circle"></i> {{ __('Campaign Details') }}</h4>
                                <div>
                                    <a href="{{ route('admin.whatsapp-messages.index') }}" class="btn btn-primary"><i
                                            class="fa fa-arrow-left"></i> {{ __('Back') }}</a>
                                    @adminCan('member.edit')
                                        <a href="{{ route('admin.whatsapp-messages.edit', $whatsappMessage->id) }}" class="btn btn-warning"><i
                                                class="fa fa-edit"></i> {{ __('Edit') }}</a>
                                    @endadminCan
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-bordered">
                                            <tr>
                                                <th width="40%">{{ __('Campaign Name') }}</th>
                                                <td>{{ $whatsappMessage->name }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Template') }}</th>
                                                <td>
                                                    <span class="badge badge-info">
                                                        {{ ucwords(str_replace('_', ' ', $whatsappMessage->whatsappTemplate->name ?? 'N/A')) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('User Selection Type') }}</th>
                                                <td>
                                                    @if ($whatsappMessage->user_selection_type == 'all')
                                                        <span class="badge badge-primary">{{ __('All Users') }}</span>
                                                    @elseif ($whatsappMessage->user_selection_type == 'new')
                                                        <span class="badge badge-success">{{ __('New Users') }}</span>
                                                    @else
                                                        <span class="badge badge-warning">{{ __('Custom Selection') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Number of Messages') }}</th>
                                                <td>{{ $whatsappMessage->number_of_messages }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Days Before Expiry') }}</th>
                                                <td>
                                                    @if ($whatsappMessage->days_before_expiry)
                                                        {{ $whatsappMessage->days_before_expiry }} {{ __('days') }}
                                                    @else
                                                        <span class="text-muted">{{ __('N/A') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Status') }}</th>
                                                <td>
                                                    @if ($whatsappMessage->status == 'active')
                                                        <span class="badge badge-success">{{ __('Active') }}</span>
                                                    @elseif ($whatsappMessage->status == 'completed')
                                                        <span class="badge badge-info">{{ __('Completed') }}</span>
                                                    @elseif ($whatsappMessage->status == 'cancelled')
                                                        <span class="badge badge-danger">{{ __('Cancelled') }}</span>
                                                    @else
                                                        <span class="badge badge-warning">{{ __('Pending') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Created By') }}</th>
                                                <td>{{ $whatsappMessage->creator->name ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Created At') }}</th>
                                                <td>{{ $whatsappMessage->created_at->format('d M, Y h:i A') }}</td>
                                            </tr>
                                            @if ($whatsappMessage->notes)
                                                <tr>
                                                    <th>{{ __('Notes') }}</th>
                                                    <td>{{ $whatsappMessage->notes }}</td>
                                                </tr>
                                            @endif
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        @if ($whatsappMessage->whatsappTemplate)
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>{{ __('Template Message') }}</h5>
                                                </div>
                                                <div class="card-body">
                                                    <p>{{ $whatsappMessage->whatsappTemplate->message }}</p>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                @if ($whatsappMessage->user_selection_type == 'custom' && $selectedMembers->count() > 0)
                                    <div class="row mt-4">
                                        <div class="col-12">
                                            <div class="section-title">{{ __('Selected Members') }} ({{ $selectedMembers->count() }})</div>
                                            <div class="row">
                                                @foreach ($selectedMembers as $member)
                                                    <div class="col-md-3 mb-3">
                                                        <div class="card">
                                                            <div class="card-body text-center">
                                                                <img src="{{ $member->user->imageUrl ?? asset('uploads/website-images/default-user.png') }}" 
                                                                    alt="Member" class="rounded-circle mb-2" 
                                                                    style="width: 60px; height: 60px; object-fit: cover;">
                                                                <h6 class="mb-1">{{ $member->user->name ?? 'N/A' }}</h6>
                                                                <small class="text-muted d-block">{{ $member->member_id }}</small>
                                                                <small class="text-muted d-block">{{ $member->phone ?? $member->user->phone ?? 'N/A' }}</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

