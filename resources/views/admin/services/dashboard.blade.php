@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Ringkasan</li>
@endsection

@section('content')
    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Selamat datang, {{ auth()->user()->name ?? 'Admin' }}</h2>
            <p class="text-body-secondary small mb-0">Pantau ringkasan servis dan status tracking terbaru hari ini.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.services.index') }}" class="btn btn-light border btn-sm px-3 py-2">
                <i class="bi bi-list-ul me-1"></i>Lihat Semua
            </a>
            <a href="{{ route('admin.services.index', ['create' => 1]) }}" class="btn btn-primary btn-sm px-3 py-2">
                <i class="bi bi-plus-lg me-1"></i>Tambah Servis
            </a>
        </div>
    </div>

    {{-- KPI Stat Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card-clean stat-card h-100">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="stat-label mb-1">Total Servis</div>
                        <div class="stat-value tabular-nums">{{ number_format($stats['total'] ?? 0) }}</div>
                        <div class="small text-success mt-2">
                            <i class="bi bi-arrow-up-right"></i> +12% bulan ini
                        </div>
                    </div>
                    <span class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-clipboard2-data"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card-clean stat-card h-100">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="stat-label mb-1">Menunggu</div>
                        <div class="stat-value tabular-nums">{{ number_format($stats['pending'] ?? 0) }}</div>
                        <div class="small text-body-secondary mt-2">Perlu pengecekan awal</div>
                    </div>
                    <span class="stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-clock-history"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card-clean stat-card h-100">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="stat-label mb-1">Sedang Diproses</div>
                        <div class="stat-value tabular-nums">{{ number_format($stats['in_progress'] ?? 0) }}</div>
                        <div class="small text-body-secondary mt-2">Dalam pengerjaan teknisi</div>
                    </div>
                    <span class="stat-icon bg-info-subtle text-info">
                        <i class="bi bi-gear-wide-connected"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card-clean stat-card h-100">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="stat-label mb-1">Selesai</div>
                        <div class="stat-value tabular-nums">{{ number_format($stats['completed'] ?? 0) }}</div>
                        <div class="small text-body-secondary mt-2">Siap diambil / lunas</div>
                    </div>
                    <span class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-check2-circle"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart Ringan + Ringkasan Status --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card-clean p-3 p-sm-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h3 class="h6 fw-semibold mb-0">Servis Masuk 7 Hari Terakhir</h3>
                        <small class="text-body-secondary">Grafik ringan tanpa library tambahan</small>
                    </div>
                    <span class="badge bg-light text-body border fw-normal">Minggu Ini</span>
                </div>

                @php
                    $chartData = $weeklyChart ?? [
                        ['label' => 'Sen', 'value' => 8],
                        ['label' => 'Sel', 'value' => 14],
                        ['label' => 'Rab', 'value' => 11],
                        ['label' => 'Kam', 'value' => 18],
                        ['label' => 'Jum', 'value' => 15],
                        ['label' => 'Sab', 'value' => 22],
                        ['label' => 'Min', 'value' => 9],
                    ];
                    $maxVal = max(1, collect($chartData)->max('value'));
                @endphp

                <div class="mini-bar-chart" role="img" aria-label="Grafik batang servis masuk 7 hari terakhir">
                    @foreach ($chartData as $bar)
                        @php $pct = round(($bar['value'] / $maxVal) * 100); @endphp
                        <div class="mini-bar-col">
                            <span class="small fw-semibold tabular-nums text-body-secondary">{{ $bar['value'] }}</span>
                            <div class="mini-bar-track">
                                <div class="mini-bar-fill" style="height: {{ $pct }}%;" title="{{ $bar['label'] }}: {{ $bar['value'] }} servis"></div>
                            </div>
                            <span class="mini-bar-label">{{ $bar['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-clean p-3 p-sm-4 h-100 d-flex flex-column">
                <h3 class="h6 fw-semibold mb-1">Komposisi Status</h3>
                <small class="text-body-secondary mb-3">Persentase berdasarkan total servis</small>

                @php
                    $total = max(1, $stats['total'] ?? 1);
                    $rows = [
                        ['label' => 'Menunggu', 'count' => $stats['pending'] ?? 0, 'color' => 'bg-warning'],
                        ['label' => 'Diproses', 'count' => $stats['in_progress'] ?? 0, 'color' => 'bg-primary'],
                        ['label' => 'Selesai',  'count' => $stats['completed'] ?? 0, 'color' => 'bg-success'],
                        ['label' => 'Batal',    'count' => $stats['cancelled'] ?? 0, 'color' => 'bg-danger'],
                    ];
                @endphp

                <div class="vstack gap-3 my-auto">
                    @foreach ($rows as $row)
                        @php $percent = ($stats['total'] ?? 0) > 0 ? round(($row['count'] / $total) * 100) : 0; @endphp
                        <div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-medium">{{ $row['label'] }}</span>
                                <span class="text-body-secondary tabular-nums">{{ $row['count'] }} ({{ $percent }}%)</span>
                            </div>
                            <div class="progress" style="height: 7px;">
                                <div class="progress-bar {{ $row['color'] }}"
                                     role="progressbar"
                                     style="width: {{ $percent }}%;"
                                     aria-valuenow="{{ $percent }}"
                                     aria-valuemin="0"
                                     aria-valuemax="100"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Services Table --}}
    <div class="card-clean overflow-hidden">
        <div class="px-3 px-sm-4 py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h3 class="h6 fw-semibold mb-0">Servis Terbaru</h3>
                <small class="text-body-secondary">5 data servis terakhir yang masuk</small>
            </div>
            <a href="{{ route('admin.services.index') }}" class="btn btn-link btn-sm text-decoration-none p-0 fw-medium">
                Kelola semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-admin align-middle">
                <thead>
                    <tr>
                        <th>Service Code</th>
                        <th>Pelanggan</th>
                        <th>Unit / Layanan</th>
                        <th>Status</th>
                        <th>Masuk</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentServices ?? [] as $service)
                        <tr>
                            <td>
                                <span class="code-chip">
                                    {{ $service->service_code }}
                                    <button type="button"
                                            class="btn-copy"
                                            data-copy-code="{{ $service->service_code }}"
                                            title="Salin kode">
                                        <i class="bi bi-copy"></i>
                                    </button>
                                </span>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $service->customer_name }}</div>
                                <div class="text-body-secondary small">{{ $service->customer_phone }}</div>
                            </td>
                            <td>
                                <div>{{ $service->device_name }}</div>
                                <div class="text-body-secondary small text-truncate" style="max-width: 240px;">
                                    {{ $service->issue_description }}
                                </div>
                            </td>
                            <td>
                                @include('admin.services._status_badge', ['status' => $service->status])
                            </td>
                            <td class="text-body-secondary small text-nowrap tabular-nums">
                                {{ optional($service->created_at)->format('d M Y') }}
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.services.index', ['q' => $service->service_code]) }}"
                                   class="btn btn-light btn-icon-sm border"
                                   title="Lihat detail">
                                    <i class="bi bi-arrow-up-right"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-body-secondary">
                                <i class="bi bi-inbox fs-3 d-block mb-2 opacity-50"></i>
                                Belum ada data servis terbaru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
