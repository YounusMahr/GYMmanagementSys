@extends('admin.master_layout')
@section('title')
    <title>{{ __('WhatsApp Templates') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <div class="section-header-back">
                    <a href="{{ route('admin.settings') }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
                </div>
                <h1>{{ __('WhatsApp Templates') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item active"><a href="{{ route('admin.settings') }}">{{ __('Settings') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('WhatsApp Templates') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4>{{ __('WhatsApp Business API Templates') }}</h4>
                                <div>
                                    <a href="{{ route('admin.whatsapp-business-api.templates.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> {{ __('Add New Template') }}
                                    </a>
                                    <button type="button" class="btn btn-info" onclick="syncTemplates()">
                                        <i class="fas fa-sync"></i> {{ __('Sync from Meta') }}
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-info-circle"></i> {{ __('About WhatsApp Templates') }}</h6>
                                    <p class="mb-0">
                                        {{ __('WhatsApp templates must be approved by Meta before they can be used. Templates are created in Meta Business Manager and synced here for use in your campaigns.') }}
                                    </p>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th width="5%">{{ __('SN') }}</th>
                                                <th width="15%">{{ __('Template Name') }}</th>
                                                <th width="10%">{{ __('Category') }}</th>
                                                <th width="10%">{{ __('Language') }}</th>
                                                <th width="15%">{{ __('Status') }}</th>
                                                <th width="25%">{{ __('Preview') }}</th>
                                                <th width="20%">{{ __('Action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($templates as $index => $template)
                                                <tr>
                                                    <td>{{ $loop->index + 1 + ($templates->currentPage() - 1) * $templates->perPage() }}</td>
                                                    <td>
                                                        <strong>{{ $template->name }}</strong>
                                                        @if($template->is_local)
                                                            <span class="badge badge-secondary">{{ __('Local') }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-info">
                                                            {{ ucfirst($template->category ?? 'UTILITY') }}
                                                        </span>
                                                    </td>
                                                    <td>{{ strtoupper($template->language ?? 'en_US') }}</td>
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
                                                    <td>
                                                        <small class="text-muted">
                                                            {{ Str::limit($template->body ?? $template->content ?? 'N/A', 60) }}
                                                        </small>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group">
                                                            <a href="{{ route('admin.whatsapp-business-api.templates.show', $template->id) }}" 
                                                                class="btn btn-info btn-sm" title="{{ __('View') }}">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            @if($template->is_local)
                                                                <a href="{{ route('admin.whatsapp-business-api.templates.edit', $template->id) }}" 
                                                                    class="btn btn-warning btn-sm" title="{{ __('Edit') }}">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                                <a href="javascript:;" 
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#deleteModal"
                                                                    class="btn btn-danger btn-sm" 
                                                                    onclick="deleteData({{ $template->id }})"
                                                                    title="{{ __('Delete') }}">
                                                                    <i class="fas fa-trash"></i>
                                                                </a>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center">
                                                        <div class="py-4">
                                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                                            <p class="text-muted">{{ __('No WhatsApp templates found') }}</p>
                                                            <a href="{{ route('admin.whatsapp-business-api.templates.create') }}" class="btn btn-primary">
                                                                <i class="fas fa-plus"></i> {{ __('Create Your First Template') }}
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                @if($templates->hasPages())
                                    <div class="mt-3">
                                        {{ $templates->links() }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="modelTitleId"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('Delete Confirmation') }}</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    {{ __('Are you sure you want to delete this template? This action cannot be undone.') }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
                    <form id="deleteForm" action="" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">{{ __('Delete') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        function deleteData(id) {
            $("#deleteForm").attr("action", '{{ url("admin/whatsapp-business-api/templates/") }}/' + id);
        }

        function syncTemplates() {
            if (confirm("{{ __('This will sync templates from Meta. Continue?') }}")) {
                window.location.href = "{{ route('admin.whatsapp-business-api.templates.sync') }}";
            }
        }
    </script>
@endpush

