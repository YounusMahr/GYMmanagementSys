@extends('admin.master_layout')
@section('title')
    <title>{{ __('View WhatsApp Template') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <div class="section-header-back">
                    <a href="{{ route('admin.whatsapp-business-api.templates.index') }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
                </div>
                <h1>{{ __('View WhatsApp Template') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item active"><a href="{{ route('admin.whatsapp-business-api.templates.index') }}">{{ __('WhatsApp Templates') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('View Template') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4><i class="fas fa-eye"></i> {{ __('Template Details') }}</h4>
                                <div>
                                    @if($template->is_local)
                                        <a href="{{ route('admin.whatsapp-business-api.templates.edit', $template->id) }}" class="btn btn-warning">
                                            <i class="fas fa-edit"></i> {{ __('Edit') }}
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.whatsapp-business-api.templates.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> {{ __('Back') }}
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-bordered">
                                            <tr>
                                                <th width="40%">{{ __('Template Name') }}</th>
                                                <td>
                                                    <strong>{{ $template->name }}</strong>
                                                    @if($template->is_local)
                                                        <span class="badge badge-secondary ml-2">{{ __('Local') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Category') }}</th>
                                                <td>
                                                    <span class="badge badge-info">
                                                        {{ ucfirst($template->category ?? 'UTILITY') }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Language') }}</th>
                                                <td>{{ strtoupper($template->language ?? 'en_US') }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Status') }}</th>
                                                <td>
                                                    @if($template->status == 'APPROVED')
                                                        <span class="badge badge-success">{{ __('Approved') }}</span>
                                                    @elseif($template->status == 'PENDING')
                                                        <span class="badge badge-warning">{{ __('Pending') }}</span>
                                                    @elseif($template->status == 'REJECTED')
                                                        <span class="badge badge-danger">{{ __('Rejected') }}</span>
                                                    @else
                                                        <span class="badge badge-secondary">{{ __('Unknown') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($template->header)
                                                <tr>
                                                    <th>{{ __('Header') }}</th>
                                                    <td>{{ $template->header }}</td>
                                                </tr>
                                            @endif
                                            @if($template->footer)
                                                <tr>
                                                    <th>{{ __('Footer') }}</th>
                                                    <td>{{ $template->footer }}</td>
                                                </tr>
                                            @endif
                                            @if($template->description)
                                                <tr>
                                                    <th>{{ __('Description') }}</th>
                                                    <td>{{ $template->description }}</td>
                                                </tr>
                                            @endif
                                            @if($template->created_at)
                                                <tr>
                                                    <th>{{ __('Created At') }}</th>
                                                    <td>{{ $template->created_at->format('Y-m-d H:i:s') }}</td>
                                                </tr>
                                            @endif
                                            @if($template->updated_at)
                                                <tr>
                                                    <th>{{ __('Updated At') }}</th>
                                                    <td>{{ $template->updated_at->format('Y-m-d H:i:s') }}</td>
                                                </tr>
                                            @endif
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-header">
                                                <h6>{{ __('Template Preview') }}</h6>
                                            </div>
                                            <div class="card-body">
                                                @if($template->header)
                                                    <strong>{{ $template->header }}</strong>
                                                    <hr>
                                                @endif
                                                <div class="template-body">
                                                    {!! nl2br(e($template->body ?? $template->content ?? 'N/A')) !!}
                                                </div>
                                                @if($template->footer)
                                                    <hr>
                                                    <small class="text-muted">{{ $template->footer }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @if($template->body || $template->content)
                                    <div class="mt-4">
                                        <h6>{{ __('Template Body (Raw)') }}</h6>
                                        <pre class="bg-light p-3 rounded">{{ $template->body ?? $template->content }}</pre>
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

