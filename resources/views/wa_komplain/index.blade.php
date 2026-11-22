@extends('layouts.app')
@section('titlepage', 'CRM - Layanan Pengaduan Pelanggan')

@section('style')
<style>
    /* KPI Summary Cards */
    .kpi-card {
        border: 1px solid #e8ecf1;
        border-radius: 8px;
        background: #ffffff;
        text-decoration: none !important;
        transition: all 0.15s ease-in-out;
        display: block;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    .kpi-card:hover {
        border-color: #284c9a;
        box-shadow: 0 4px 14px rgba(40, 76, 154, 0.09);
        transform: translateY(-1px);
    }
    .kpi-card.active {
        border-color: #284c9a !important;
        border-width: 1.5px;
        box-shadow: 0 2px 8px rgba(40, 76, 154, 0.12);
    }

    /* Ticket Card */
    .ticket-card {
        border: 1px solid #e8ecf1;
        border-radius: 8px;
        background: #ffffff;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.03);
        transition: all 0.15s ease-in-out;
    }
    .ticket-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.06);
    }

    /* Clean Borders on Desktop */
    @media (min-width: 768px) {
        .col-divider {
            border-right: 1px solid #edf2f7;
        }
    }
</style>
@endsection

@section('content')
@section('navigasi')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-0 fw-semibold text-dark">Layanan Pengaduan Pelanggan (CRM)</h4>
            <span style="font-size: 13px; color: #475569;">Kelola pengaduan pelanggan dari WhatsApp dan web, koordinasikan penanganan cabang, dan catat solusinya.</span>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 13px">
                <li class="breadcrumb-item"><a href="#"><i class="ti ti-headset me-1 text-primary"></i>CRM</a></li>
                <li class="breadcrumb-item active text-primary fw-medium">Pengaduan</li>
            </ol>
        </nav>
    </div>
@endsection

{{-- KPI Summary Metric Cards --}}
<div class="row g-3 mb-3">
    {{-- Total Pengaduan --}}
    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('wa-komplain.index') }}" class="kpi-card p-3 {{ !request('status') ? 'active' : '' }}">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-dark small fw-semibold d-block mb-1">Total Pengaduan</span>
                    <h4 class="fw-bold mb-0 text-dark">{{ number_format($stats['total']) }}</h4>
                    <span class="text-primary fw-medium" style="font-size: 11px;">Semua tiket masuk</span>
                </div>
                <div class="avatar avatar-md">
                    <span class="avatar-initial rounded bg-label-primary">
                        <i class="ti ti-messages fs-4"></i>
                    </span>
                </div>
            </div>
        </a>
    </div>

    {{-- Komplain Baru --}}
    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('wa-komplain.index', ['status' => 'baru']) }}" class="kpi-card p-3 {{ request('status') == 'baru' ? 'active' : '' }}">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-dark small fw-semibold d-block mb-1">Komplain Baru</span>
                    <h4 class="fw-bold mb-0 text-danger">{{ number_format($stats['baru']) }}</h4>
                    <span class="text-danger fw-semibold" style="font-size: 11px;">Perlu ditindaklanjuti</span>
                </div>
                <div class="avatar avatar-md">
                    <span class="avatar-initial rounded bg-label-danger">
                        <i class="ti ti-alert-circle fs-4"></i>
                    </span>
                </div>
            </div>
        </a>
    </div>

    {{-- Sedang Diproses --}}
    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('wa-komplain.index', ['status' => 'diproses']) }}" class="kpi-card p-3 {{ request('status') == 'diproses' ? 'active' : '' }}">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-dark small fw-semibold d-block mb-1">Sedang Diproses</span>
                    <h4 class="fw-bold mb-0 text-warning">{{ number_format($stats['diproses']) }}</h4>
                    <span class="text-warning fw-semibold" style="font-size: 11px;">Dalam penanganan tim</span>
                </div>
                <div class="avatar avatar-md">
                    <span class="avatar-initial rounded bg-label-warning">
                        <i class="ti ti-clock-play fs-4"></i>
                    </span>
                </div>
            </div>
        </a>
    </div>

    {{-- Selesai Ditangani --}}
    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('wa-komplain.index', ['status' => 'selesai']) }}" class="kpi-card p-3 {{ request('status') == 'selesai' ? 'active' : '' }}">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-dark small fw-semibold d-block mb-1">Selesai Ditangani</span>
                    <h4 class="fw-bold mb-0 text-success">{{ number_format($stats['selesai']) }}</h4>
                    <span class="text-success fw-semibold" style="font-size: 11px;">Kasus terselesaikan</span>
                </div>
                <div class="avatar avatar-md">
                    <span class="avatar-initial rounded bg-label-success">
                        <i class="ti ti-circle-check fs-4"></i>
                    </span>
                </div>
            </div>
        </a>
    </div>
</div>

{{-- Clean Filter Bar --}}
<div class="card mb-3" style="border: 1px solid #e8ecf1; border-radius: 8px;">
    <div class="card-body p-3">
        <form action="{{ route('wa-komplain.index') }}" method="GET" id="formFilter">
            <div class="row g-2 align-items-center">
                {{-- Search Box --}}
                <div class="col-lg-4 col-md-12">
                    <div class="input-group input-group-merge">
                        <span class="input-group-text bg-white border-end-0 text-primary"><i class="ti ti-search"></i></span>
                        <input type="text" name="keyword" class="form-control border-start-0" 
                            placeholder="Cari no. tiket, nama pelanggan, no. WA..." 
                            value="{{ request('keyword') }}">
                    </div>
                </div>

                {{-- Status Filter --}}
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <select name="status" class="form-select bg-white" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="baru" {{ request('status') == 'baru' ? 'selected' : '' }}>🔴 Baru</option>
                        <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>🟡 Sedang Diproses</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>🟢 Selesai</option>
                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>⚪ Ditolak</option>
                    </select>
                </div>

                {{-- Cabang Filter --}}
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <select name="kode_cabang" class="form-select bg-white" onchange="this.form.submit()">
                        <option value="">Semua Cabang</option>
                        @foreach($cabangs as $c)
                            <option value="{{ $c->kode_cabang }}" {{ request('kode_cabang') == $c->kode_cabang ? 'selected' : '' }}>
                                {{ $c->nama_cabang }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Buttons --}}
                <div class="col-lg-2 col-md-4 col-sm-12 d-flex gap-1">
                    <button type="submit" class="btn btn-primary w-100" style="background-color: #284c9a; border-color: #284c9a;">
                        <i class="ti ti-filter me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['keyword', 'status', 'kode_cabang']))
                        <a href="{{ route('wa-komplain.index') }}" class="btn btn-outline-danger" title="Reset Filter">
                            <i class="ti ti-rotate"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Section Title --}}
<div class="d-flex justify-content-between align-items-center mb-2 px-1">
    <div class="d-flex align-items-center gap-2">
        <h6 class="fw-semibold text-dark mb-0">Daftar Tiket Pengaduan</h6>
        <span class="badge bg-label-primary font-monospace fw-semibold" style="font-size: 11px;">
            {{ number_format($komplains->total()) }} Tiket
        </span>
    </div>
</div>

{{-- Complaints List --}}
<div class="complaints-list mb-3">
    @forelse($komplains as $k)
        @php
            $words = explode(' ', trim($k->nama_pelanggan));
            $initials = strtoupper(substr($words[0], 0, 1));
            if (count($words) > 1) {
                $initials .= strtoupper(substr(end($words), 0, 1));
            }
            
            $cleanPhone = preg_replace('/[^0-9]/', '', $k->wa_number);
            if (substr($cleanPhone, 0, 1) === '0') {
                $cleanPhone = '62' . substr($cleanPhone, 1);
            }
        @endphp

        <div class="card ticket-card mb-3">
            {{-- Header Meta Bar (Pure White & Crisp) --}}
            <div class="card-header bg-white py-2.5 px-3 px-md-4 d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom" style="border-color: #edf2f7 !important;">
                <div class="d-flex align-items-center flex-wrap gap-2.5">
                    <span class="fw-bold font-monospace text-primary" style="font-size: 13px;">
                        #{{ $k->no_komplain }}
                    </span>
                    <span class="text-primary-subtle" style="font-size: 11px;">•</span>
                    <span class="text-dark small d-inline-flex align-items-center" style="font-size: 12px; color: #475569;">
                        <i class="ti ti-calendar me-1.5 text-primary"></i>{{ $k->tanggal_komplain ? $k->tanggal_komplain->translatedFormat('d M Y') : ($k->created_at ? $k->created_at->translatedFormat('d M Y') : '-') }}
                    </span>
                    @if($k->cabang)
                        <span class="text-primary-subtle" style="font-size: 11px;">•</span>
                        <span class="badge bg-label-primary px-2 py-0.5" style="font-size: 11px;">
                            <i class="ti ti-building me-1"></i>{{ $k->cabang->nama_cabang }}
                        </span>
                    @endif
                    @if($k->kategori_ai)
                        <span class="badge bg-label-info px-2 py-0.5" style="font-size: 11px;">
                            {{ $k->kategori_ai }}
                        </span>
                    @endif
                </div>

                {{-- Status Badge --}}
                <div>
                    @if($k->status == 'baru')
                        <span class="badge bg-label-danger fw-semibold px-2.5 py-1" style="font-size: 11.5px;">Baru</span>
                    @elseif($k->status == 'diproses')
                        <span class="badge bg-label-warning fw-semibold px-2.5 py-1" style="font-size: 11.5px;">Diproses</span>
                    @elseif($k->status == 'selesai')
                        <span class="badge bg-label-success fw-semibold px-2.5 py-1" style="font-size: 11.5px;">Selesai</span>
                    @else
                        <span class="badge bg-label-secondary fw-semibold px-2.5 py-1" style="font-size: 11.5px;">Ditolak</span>
                    @endif
                </div>
            </div>

            {{-- Body Content --}}
            <div class="card-body py-3.5 px-3 px-md-4">
                <div class="row align-items-center g-3">
                    {{-- Kolom 1: Profil Pelanggan (34%) --}}
                    <div class="col-lg-4 col-md-4 col-divider pe-md-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="flex-shrink-0 d-flex align-items-center justify-content-center text-white fw-bold" 
                                 style="width: 44px; height: 44px; border-radius: 8px; background-color: #284c9a; font-size: 14px; letter-spacing: 0.5px;">
                                {{ $initials }}
                            </div>
                            <div class="overflow-hidden flex-grow-1">
                                <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                                    <span class="fw-bold text-dark text-truncate" title="{{ $k->nama_pelanggan }}" style="font-size: 14px;">
                                        {{ $k->nama_pelanggan }}
                                    </span>
                                    @if($k->kode_pelanggan)
                                        <span class="badge bg-label-info font-monospace px-1.5 py-0.5" style="font-size: 10px;">{{ $k->kode_pelanggan }}</span>
                                    @else
                                        <span class="badge bg-label-warning px-1.5 py-0.5" style="font-size: 10px;">Non-Member</span>
                                    @endif
                                </div>
                                <div>
                                    <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="text-success text-decoration-none fw-semibold small d-inline-flex align-items-center" style="font-size: 12.5px;">
                                        <i class="ti ti-brand-whatsapp me-1.5 fs-5"></i>{{ $k->wa_number }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Kolom 2: Kronologi & Foto Bukti (42%) --}}
                    <div class="col-lg-5 col-md-5 col-divider px-md-3">
                        <div class="d-flex align-items-start gap-3">
                            {{-- Foto Bukti jika ada --}}
                            @if($k->foto_url)
                                <a href="{{ $k->foto_url }}" target="_blank" class="flex-shrink-0" title="Buka Foto Bukti">
                                    <img src="{{ $k->foto_url }}" alt="Bukti" style="width: 52px; height: 52px; object-fit: cover; border-radius: 6px; border: 1px solid #e8ecf1;">
                                </a>
                            @endif

                            <div class="flex-grow-1 overflow-hidden">
                                <div class="text-dark small fw-semibold mb-1.5" style="font-size: 11.5px; color: #334155;">
                                    <i class="ti ti-message-report text-primary me-1"></i>Rincian Komplain:
                                </div>
                                <p class="mb-0 text-dark" style="font-size: 13px; line-height: 1.55; color: #1e293b; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;" title="{{ strip_tags($k->isi_komplain) }}">
                                    {{ strip_tags($k->isi_komplain) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Kolom 3: Petugas & Aksi (24%) --}}
                    <div class="col-lg-3 col-md-3 ps-md-3">
                        <div class="d-flex flex-column gap-2 text-md-end">
                            <div>
                                <span class="d-block small fw-medium text-dark" style="font-size: 11.5px;">Petugas Penanganan:</span>
                                @if($k->user)
                                    <span class="badge bg-label-primary px-2 py-0.5 mt-0.5" style="font-size: 11px;">
                                        <i class="ti ti-user-check me-1"></i>{{ $k->user->name }}
                                    </span>
                                @else
                                    <span class="badge bg-label-warning px-2 py-0.5 mt-0.5" style="font-size: 11px;">
                                        Belum Ditugaskan
                                    </span>
                                @endif
                            </div>

                            <div class="d-flex align-items-center justify-content-md-end gap-1.5 mt-1">
                                <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="btn btn-sm btn-outline-success px-2 py-1" title="Hubungi via WhatsApp">
                                    <i class="ti ti-brand-whatsapp fs-5"></i>
                                </a>
                                <a href="{{ route('wa-komplain.show', $k->id) }}" class="btn btn-sm btn-primary px-2.5 py-1" style="background-color: #284c9a; border-color: #284c9a;">
                                    <span>Kelola Tiket</span>
                                    <i class="ti ti-chevron-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="card border text-center py-5" style="border-radius: 8px; border-color: #e8ecf1 !important;">
            <div class="card-body py-4">
                <i class="ti ti-inbox fs-1 text-primary d-block mb-2"></i>
                <h6 class="fw-semibold text-dark mb-1">Tidak Ada Komplain Ditemukan</h6>
                <p class="small mb-3" style="color: #64748b;">Tidak ada data komplain pelanggan yang cocok dengan filter saat ini.</p>
                @if(request()->hasAny(['keyword', 'status', 'kode_cabang']))
                    <a href="{{ route('wa-komplain.index') }}" class="btn btn-sm btn-outline-primary px-3">
                        <i class="ti ti-rotate me-1"></i>Reset Filter
                    </a>
                @endif
            </div>
        </div>
    @endforelse
</div>

{{-- Pagination --}}
@if($komplains->hasPages())
    <div class="card" style="border: 1px solid #e8ecf1; border-radius: 8px;">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center py-2.5 px-3">
            <span class="text-dark small" style="font-size: 12px;">
                Menampilkan <strong class="text-dark">{{ $komplains->firstItem() ?? 0 }}</strong> - <strong class="text-dark">{{ $komplains->lastItem() ?? 0 }}</strong> dari <strong class="text-primary">{{ number_format($komplains->total()) }}</strong> data
            </span>
            <div>
                {{ $komplains->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endif

@endsection
