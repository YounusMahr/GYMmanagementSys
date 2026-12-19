@extends('admin.master_layout')
@section('title')
    <title>{{ __('WhatsApp AI Bot QR') }}</title>
@endsection

@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('OmniPulse WhatsApp AI Bot') }}</h1>
            </div>

            <div class="section-body">
                <div class="row">
                    {{-- 1. Evolution API Link-Device QR --}}
                    <div class="col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-header bg-dark text-white">
                                <h4 class="text-white mb-0">
                                    <i class="fas fa-link mr-2"></i>{{ __('1. Link WhatsApp Device (Evolution API)') }}
                                </h4>
                            </div>
                            <div class="card-body text-center py-4">
                                <p class="text-muted mb-3">
                                    {{ __('Open WhatsApp on your phone -> Linked Devices -> Link a Device, and scan this QR code.') }}
                                </p>

                                @if ($connectionState === 'open')
                                    <div class="alert alert-success py-4">
                                        <i class="fas fa-check-circle fa-3x mb-2"></i>
                                        <h5 class="mb-1">{{ __('WhatsApp Connected!') }}</h5>
                                        <p class="mb-0">Instance <strong>{{ $instance }}</strong> is active and ready.</p>
                                    </div>
                                @elseif (!empty($evolutionQrBase64))
                                    <div class="p-3 bg-white d-inline-block border rounded shadow-sm mb-3">
                                        <img src="{{ $evolutionQrBase64 }}"
                                             alt="Evolution API Link QR"
                                             style="width: 280px; height: 280px;">
                                    </div>
                                    <div>
                                        <span class="badge badge-warning px-3 py-2">
                                            Status: {{ strtoupper($connectionState) }} — Scan to Connect
                                        </span>
                                    </div>
                                @else
                                    <div class="alert alert-danger">
                                        {{ $errorMsg ?? __('Unable to load Evolution API QR code.') }}
                                    </div>
                                @endif

                                <div class="mt-4">
                                    <a href="{{ route('admin.whatsapp-bot-qr') }}" class="btn btn-primary">
                                        <i class="fas fa-sync-alt mr-1"></i> {{ __('Refresh Status / QR') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Customer / Standee Chat QR --}}
                    <div class="col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h4 class="text-white mb-0">
                                    <i class="fab fa-whatsapp mr-2"></i>{{ __('2. Customer / Standee Chat QR') }}
                                </h4>
                            </div>
                            <div class="card-body text-center py-4">
                                <p class="text-muted mb-3">
                                    {{ __('Customers scan this QR code to open WhatsApp chat with the OmniPulse OS AI Assistant.') }}
                                </p>

                                <div class="p-3 bg-white d-inline-block border rounded shadow-sm mb-3">
                                    <img src="{{ asset('uploads/omnipulse-whatsapp-qr.png') }}"
                                         alt="OmniPulse WhatsApp QR Code"
                                         style="width: 280px; height: 280px;">
                                </div>

                                <div class="mb-3">
                                    <span class="badge badge-info px-3 py-2">
                                        <i class="fas fa-phone mr-1"></i> +923267073002
                                    </span>
                                </div>

                                <div class="mt-4">
                                    <a href="https://wa.me/923267073002?text=Hi%20OmniPulse"
                                       target="_blank"
                                       class="btn btn-success mr-2">
                                        <i class="fab fa-whatsapp mr-1"></i> {{ __('Open Chat') }}
                                    </a>
                                    <a href="{{ asset('uploads/omnipulse-whatsapp-qr.png') }}"
                                       download="omnipulse-whatsapp-qr.png"
                                       class="btn btn-primary">
                                        <i class="fas fa-download mr-1"></i> {{ __('Download QR') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
