@extends('layouts.admin')

@section('title', 'Manajemen Services')
@section('page_title', 'Manajemen Services')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Services</li>
@endsection

@section('content')
    {{-- Page Heading --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Data Services</h2>
            <p class="text-body-secondary small mb-0">Kelola kode tracking, status pengerjaan, dan estimasi biaya servis.</p>
        </div>
        <button type="button" class="btn btn-primary btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#createServiceModal">
            <i class="bi bi-plus-lg me-1"></i>Tambah Servis
        </button>
    </div>

    {{-- Filter & Search Bar --}}
    <div class="card-clean p-3 mb-3">
        <form action="{{ route('admin.services.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white text-body-secondary">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           class="form-control"
                           placeholder="Cari service code, pelanggan, atau unit...">
                </div>
            </div>

            <div class="col-6 col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="pending" @selected(request('status') === 'pending')>Menunggu</option>
                    <option value="in_progress" @selected(request('status') === 'in_progress')>Diproses</option>
                    <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Batal</option>
                </select>
            </div>

            <div class="col-6 col-md-4 d-flex gap-2 justify-content-md-end">
                <button type="submit" class="btn btn-dark btn-sm px-3">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                @if (request()->filled('q') || request()->filled('status'))
                    <a href="{{ route('admin.services.index') }}" class="btn btn-light border btn-sm px-3">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Services Table --}}
    <div class="card-clean overflow-hidden">
        <div class="table-responsive">
            <table class="table table-admin align-middle">
                <thead>
                    <tr>
                        <th>Service Code</th>
                        <th>Pelanggan</th>
                        <th>Unit &amp; Keluhan</th>
                        <th>Estimasi Biaya</th>
                        <th>Status</th>
                        <th>Update</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td>
                                <span class="code-chip">
                                    {{ $service->service_code }}
                                    <button type="button"
                                            class="btn-copy"
                                            data-copy-code="{{ $service->service_code }}"
                                            title="Salin kode tracking">
                                        <i class="bi bi-copy"></i>
                                    </button>
                                </span>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $service->customer_name }}</div>
                                <div class="text-body-secondary small tabular-nums">{{ $service->customer_phone }}</div>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $service->device_name }}</div>
                                <div class="text-body-secondary small text-truncate" style="max-width: 240px;">
                                    {{ $service->issue_description }}
                                </div>
                            </td>
                            <td class="text-nowrap tabular-nums fw-medium">
                                @if (!is_null($service->estimated_cost))
                                    Rp {{ number_format($service->estimated_cost, 0, ',', '.') }}
                                @else
                                    <span class="text-body-secondary fw-normal">&mdash;</span>
                                @endif
                            </td>
                            <td>
                                @include('admin.services._status_badge', ['status' => $service->status])
                            </td>
                            <td class="text-body-secondary small text-nowrap tabular-nums">
                                {{ optional($service->updated_at)->format('d M Y, H:i') }}
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button"
                                            class="btn btn-light btn-icon-sm border"
                                            title="Edit"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editServiceModal"
                                            data-action="{{ route('admin.services.update', $service) }}"
                                            data-code="{{ $service->service_code }}"
                                            data-customer-name="{{ $service->customer_name }}"
                                            data-customer-phone="{{ $service->customer_phone }}"
                                            data-device-name="{{ $service->device_name }}"
                                            data-issue-description="{{ $service->issue_description }}"
                                            data-status="{{ $service->status }}"
                                            data-estimated-cost="{{ $service->estimated_cost }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button"
                                            class="btn btn-light btn-icon-sm border text-danger"
                                            title="Hapus"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteConfirmModal"
                                            data-action="{{ route('admin.services.destroy', $service) }}"
                                            data-label="{{ $service->service_code }}">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-body-secondary">
                                <i class="bi bi-search fs-3 d-block mb-2 opacity-50"></i>
                                <div class="fw-medium text-body">Tidak ada data servis ditemukan</div>
                                <small>Coba ubah kata kunci pencarian atau tambah servis baru.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($services instanceof \Illuminate\Contracts\Pagination\Paginator && $services->hasPages())
            <div class="px-3 px-sm-4 py-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-body-secondary">
                    Menampilkan {{ $services->firstItem() }}&ndash;{{ $services->lastItem() }}
                    dari {{ $services->total() }} data
                </small>
                <div>
                    {{ $services->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>

    {{-- Create Service Modal --}}
    <div class="modal fade" id="createServiceModal" tabindex="-1" aria-labelledby="createServiceLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('admin.services.store') }}" method="POST">
                    @csrf
                    <div class="modal-header border-bottom">
                        <div>
                            <h5 class="modal-title fw-semibold mb-0" id="createServiceLabel">Tambah Servis Baru</h5>
                            <small class="text-body-secondary"><code>service_code</code> dibuat otomatis saat disimpan.</small>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">Nama Pelanggan</label>
                                <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}" placeholder="Contoh: Budi Santoso" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">No. HP / WhatsApp</label>
                                <input type="text" name="customer_phone" class="form-control" value="{{ old('customer_phone') }}" placeholder="0812xxxxxxxx" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-medium">Nama Unit / Perangkat</label>
                                <input type="text" name="device_name" class="form-control" value="{{ old('device_name') }}" placeholder="Contoh: Laptop Asus VivoBook 14" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-medium">Keluhan / Kerusakan</label>
                                <textarea name="issue_description" rows="2" class="form-control" placeholder="Deskripsikan kerusakan atau permintaan servis..." required>{{ old('issue_description') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">Status Awal</label>
                                <select name="status" class="form-select">
                                    <option value="pending" selected>Menunggu</option>
                                    <option value="in_progress">Diproses</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">Estimasi Biaya (Rp)</label>
                                <input type="number" name="estimated_cost" min="0" class="form-control" value="{{ old('estimated_cost') }}" placeholder="Opsional">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Servis</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Reusable Edit Service Modal --}}
    <div class="modal fade" id="editServiceModal" tabindex="-1" aria-labelledby="editServiceLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form id="editServiceForm" action="" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-bottom">
                        <div>
                            <h5 class="modal-title fw-semibold mb-0" id="editServiceLabel">Edit Servis</h5>
                            <small class="text-body-secondary font-monospace" id="editServiceCode"></small>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="editCustomerName" class="form-label small fw-medium">Nama Pelanggan</label>
                                <input type="text" id="editCustomerName" name="customer_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editCustomerPhone" class="form-label small fw-medium">No. HP / WhatsApp</label>
                                <input type="text" id="editCustomerPhone" name="customer_phone" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label for="editDeviceName" class="form-label small fw-medium">Nama Unit / Perangkat</label>
                                <input type="text" id="editDeviceName" name="device_name" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label for="editIssueDescription" class="form-label small fw-medium">Keluhan / Kerusakan</label>
                                <textarea id="editIssueDescription" name="issue_description" rows="2" class="form-control" required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="editStatus" class="form-label small fw-medium">Status</label>
                                <select id="editStatus" name="status" class="form-select" required>
                                    <option value="pending">Menunggu</option>
                                    <option value="in_progress">Diproses</option>
                                    <option value="completed">Selesai</option>
                                    <option value="cancelled">Batal</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="editEstimatedCost" class="form-label small fw-medium">Estimasi Biaya (Rp)</label>
                                <input type="number" id="editEstimatedCost" name="estimated_cost" min="0" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@if (request('create'))
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                new bootstrap.Modal(document.getElementById('createServiceModal')).show();
            });
        </script>
    @endpush
@endif
