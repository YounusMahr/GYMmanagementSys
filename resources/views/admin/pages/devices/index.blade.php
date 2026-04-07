@extends('admin.master_layout')
@section('title')
    <title>{{ __('Device List') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('Hikvision Device List') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('Device List') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4>{{ __('Device List') }}</h4>
                                <div>
                                    <a href="{{ route('admin.devices.create') }}" class="btn btn-primary">
                                        <i class="fa fa-plus"></i> {{ __('Add New Device') }}
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th width="5%">{{ __('SN') }}</th>
                                                <th width="20%">{{ __('Name') }}</th>
                                                <th width="15%">{{ __('IP Address') }}</th>
                                                <th width="15%">{{ __('Username') }}</th>
                                                <th width="10%">{{ __('Port') }}</th>
                                                <th width="10%">{{ __('Status') }}</th>
                                                <th width="25%">{{ __('Action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($devices as $index => $device)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td>{{ $device->name }}</td>
                                                    <td>{{ $device->ip_address }}</td>
                                                    <td>{{ $device->username }}</td>
                                                    <td>{{ $device->port }}</td>
                                                    <td>
                                                        @if ($device->status)
                                                            <span class="badge badge-success">{{ __('Active') }}</span>
                                                        @else
                                                            <span class="badge badge-danger">{{ __('Inactive') }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="btn-group">
                                                            <a href="{{ route('admin.devices.edit', $device->id) }}"
                                                                class="btn btn-warning btn-sm me-2">
                                                                <i class="fa fa-edit"></i>
                                                            </a>
                                                            <button type="button" class="btn btn-info btn-sm me-2"
                                                                onclick="testConnection({{ $device->id }})">
                                                                <i class="fas fa-plug"></i> {{ __('Test') }}
                                                            </button>
                                                            <a href="javascript:;" data-bs-toggle="modal"
                                                                data-bs-target="#deleteModal"
                                                                class="btn btn-danger btn-sm"
                                                                onclick="deleteData({{ $device->id }})">
                                                                <i class="fa fa-trash"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center">
                                                        <p class="text-muted">{{ __('No devices found') }}</p>
                                                        <a href="{{ route('admin.devices.create') }}"
                                                            class="btn btn-primary btn-sm">
                                                            <i class="fa fa-plus"></i> {{ __('Add First Device') }}
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" tabindex="-1" role="dialog" id="deleteModal">
        <div class="modal-dialog" role="document">
            <form id="deleteForm" action="" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ __('Delete Device') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-danger">{{ __('Are you sure you want to delete this device?') }}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
                        <button type="submit" class="btn btn-danger">{{ __('Yes, Delete') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('js')
    <script>
        "use strict"

        function deleteData(id) {
            $("#deleteForm").attr("action", '{{ route('admin.devices.destroy', '') }}' + "/" + id)
        }

        function testConnection(id) {
            $.ajax({
                type: "GET",
                url: "{{ route('admin.devices.test-connection', '') }}/" + id,
                beforeSend: function() {
                    toastr.info('{{ __('Testing Connection...') }}');
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                    } else {
                        // Show detailed error message
                        let errorMsg = response.message || '{{ __('Failed to connect to device') }}';
                        if (response.error) {
                            errorMsg += '<br><small>' + response.error + '</small>';
                        }
                        if (response.http_code) {
                            errorMsg += '<br><small>HTTP Code: ' + response.http_code + '</small>';
                        }
                        if (response.url) {
                            errorMsg += '<br><small>URL: ' + response.url + '</small>';
                        }
                        toastr.error(errorMsg, '', {
                            timeOut: 10000,
                            extendedTimeOut: 10000
                        });
                    }
                },
                error: function(err) {
                    let errorMsg = '{{ __('Failed to connect to device') }}';
                    if (err.responseJSON && err.responseJSON.message) {
                        errorMsg = err.responseJSON.message;
                        if (err.responseJSON.error) {
                            errorMsg += '<br><small>' + err.responseJSON.error + '</small>';
                        }
                    } else if (err.statusText) {
                        errorMsg += '<br><small>' + err.statusText + '</small>';
                    }
                    toastr.error(errorMsg, '', {
                        timeOut: 10000,
                        extendedTimeOut: 10000
                    });
                }
            });
        }
    </script>
@endpush

