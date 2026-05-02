@extends('admin.master_layout')
@section('title')
    <title>{{ __('WhatsApp Messages') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('WhatsApp Messages') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('WhatsApp Messages') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="mt-4 row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4>{{ __('WhatsApp Message Campaigns') }}</h4>
                                <div>
                                    @adminCan('member.create')
                                        <a href="{{ route('admin.whatsapp-messages.create') }}" class="btn btn-primary"><i
                                                class="fa fa-plus"></i> {{ __('Add New') }}</a>
                                    @endadminCan
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th width="5%">{{ __('SN') }}</th>
                                                <th width="16%">{{ __('Campaign Name') }}</th>
                                                <th width="12%">{{ __('Template') }}</th>
                                                <th width="10%">{{ __('User Selection') }}</th>
                                                <th width="8%">{{ __('Messages') }}</th>
                                                <th width="8%">{{ __('Days Before Expiry') }}</th>
                                                <th width="8%">{{ __('Status') }}</th>
                                                <th width="8%">{{ __('Cron Path') }}</th>
                                                <th width="18%">{{ __('Action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($whatsappMessages as $index => $message)
                                                <tr>
                                                    <td>{{ $loop->index + 1 + ($whatsappMessages->currentPage() - 1) * $whatsappMessages->perPage() }}</td>
                                                    <td>{{ $message->name }}</td>
                                                    <td>
                                                        <span class="badge badge-info">
                                                            {{ ucwords(str_replace('_', ' ', $message->whatsappTemplate->name ?? 'N/A')) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if ($message->user_selection_type == 'all')
                                                            <span class="badge badge-primary">{{ __('All Users') }}</span>
                                                        @elseif ($message->user_selection_type == 'new')
                                                            <span class="badge badge-success">{{ __('New Users') }}</span>
                                                        @else
                                                            <span class="badge badge-warning text-dark">
                                                                {{ __('Custom') }} ({{ count($message->selected_user_ids ?? []) }})
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $message->number_of_messages }}</td>
                                                    <td>
                                                        @if ($message->days_before_expiry)
                                                            {{ $message->days_before_expiry }} {{ __('days') }}
                                                        @else
                                                            <span class="text-muted">{{ __('N/A') }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($message->status == 'active')
                                                            <span class="badge badge-success">{{ __('Active') }}</span>
                                                        @elseif ($message->status == 'completed')
                                                            <span class="badge badge-info">{{ __('Completed') }}</span>
                                                        @elseif ($message->status == 'cancelled')
                                                            <span class="badge badge-danger">{{ __('Cancelled') }}</span>
                                                        @else
                                                            <span class="badge badge-warning text-dark">{{ __('Pending') }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @php
                                                            $cronCommand = 'cd ' . base_path() . ' && php artisan whatsapp:send-campaign ' . $message->id;
                                                        @endphp
                                                        <button type="button" class="btn btn-sm btn-outline-secondary copy-cron-path" data-cron-path="{{ $cronCommand }}" title="{{ __('Copy cron path') }}">
                                                            <i class="fa fa-copy"></i> {{ __('Copy') }}
                                                        </button>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group">
                                                            @adminCan('member.view')
                                                                <a href="{{ route('admin.whatsapp-messages.show', $message->id) }}"
                                                                    class="btn btn-info btn-sm me-2"><i class="fas fa-eye"></i></a>
                                                            @endadminCan
                                                            @adminCan('member.edit')
                                                                <a href="{{ route('admin.whatsapp-messages.edit', $message->id) }}"
                                                                    class="btn btn-warning btn-sm me-2"><i class="fa fa-edit"></i></a>
                                                            @endadminCan
                                                            @adminCan('member.delete')
                                                                <a href="javascript:;" data-bs-toggle="modal"
                                                                    data-bs-target="#deleteModal"
                                                                    class="btn btn-danger btn-sm"
                                                                    onclick="deleteData({{ $message->id }})"><i
                                                                        class="fa fa-trash"></i></a>
                                                            @endadminCan
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="9" class="text-center">{{ __('No WhatsApp message campaigns found') }}</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-3">
                                    {{ $whatsappMessages->links() }}
                                </div>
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
                    {{ __('Are you sure you want to delete this WhatsApp message campaign?') }}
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
            $("#deleteForm").attr("action", '{{ url("admin/whatsapp-messages/") }}/' + id);
        }

        $(document).ready(function() {
            $('.copy-cron-path').on('click', function() {
                var path = $(this).data('cron-path');
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(path).then(function() {
                        alert('{{ __("Cron path copied to clipboard.") }}');
                    }).catch(function() {
                        fallbackCopy(path);
                    });
                } else {
                    fallbackCopy(path);
                }
            });

            function fallbackCopy(text) {
                var ta = document.createElement('textarea');
                ta.value = text;
                ta.style.position = 'fixed';
                ta.style.left = '-9999px';
                document.body.appendChild(ta);
                ta.select();
                try {
                    document.execCommand('copy');
                    alert('{{ __("Cron path copied to clipboard.") }}');
                } catch (e) {
                    alert('{{ __("Copy failed. Please select and copy manually.") }}');
                }
                document.body.removeChild(ta);
            }
        });
    </script>
@endpush

