@extends('layouts.app')
@section('titlepage', 'CRM - Detail Pengaduan #' . $komplain->no_komplain)

@section('style')
<style>
    /* Minimalist Status Pills */
    .status-pill {
        font-size: 12px;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        letter-spacing: 0.2px;
    }
    .status-pill-baru {
        background-color: #fee2e2;
        color: #dc2626;
    }
    .status-pill-diproses {
        background-color: #fef3c7;
        color: #d97706;
    }
    .status-pill-selesai {
        background-color: #dcfce7;
        color: #16a34a;
    }
    .status-pill-ditolak {
        background-color: #f1f5f9;
        color: #64748b;
    }

    .avatar-circle-md {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 15px;
        color: #ffffff;
        background: linear-gradient(135deg, #1e3a8a 0%, #284c9a 100%);
        flex-shrink: 0;
    }

    /* Foto Bukti */
    .bukti-foto-box {
        background: #ffffff;
        border-radius: 10px;
        text-align: center;
    }
    .bukti-foto-img {
        max-width: 100%;
        max-height: 460px;
        object-fit: contain;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .btn-pacific {
        background: #284c9a;
        border-color: #284c9a;
        color: #ffffff;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .btn-pacific:hover {
        background: #1e3a8a;
        border-color: #1e3a8a;
        color: #ffffff;
    }
</style>
@endsection

@section('content')
@section('navigasi')
    <div class="d-flex justify-content-between align-items-center mb-1">
        <div class="d-flex align-items-center gap-2.5">
            <a href="{{ route('wa-komplain.index') }}" class="btn btn-sm btn-light border-0 rounded-circle" title="Kembali ke Daftar">
                <i class="ti ti-arrow-left fs-5"></i>
            </a>
            <div>
                <h4 class="mb-0 fw-bold text-dark">Pengaduan #{{ $komplain->no_komplain }}</h4>
                <small class="text-muted">Kelola data komplain pelanggan, foto bukti, dan penyelesaian tiket.</small>
            </div>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 13px">
                <li class="breadcrumb-item"><a href="{{ route('wa-komplain.index') }}"><i class="ti ti-headset me-1 text-primary"></i>CRM</a></li>
                <li class="breadcrumb-item active">Detail</li>
            </ol>
        </nav>
    </div>
@endsection

{{-- Alert Success --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 d-flex align-items-center mt-3" role="alert" style="border-radius: 10px;">
        <i class="ti ti-circle-check fs-4 me-2"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Header Banner Card (Borderless & Clean) --}}
<div class="card border-0 shadow-sm mt-3 mb-3" style="border-radius: 12px;">
    <div class="card-body p-3 px-md-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="fw-bold text-dark font-monospace fs-5">#{{ $komplain->no_komplain }}</span>
                    @if($komplain->status == 'baru')
                        <span class="status-pill status-pill-baru">Baru</span>
                    @elseif($komplain->status == 'diproses')
                        <span class="status-pill status-pill-diproses">Sedang Diproses</span>
                    @elseif($komplain->status == 'selesai')
                        <span class="status-pill status-pill-selesai">Selesai</span>
                    @else
                        <span class="status-pill status-pill-ditolak">Ditolak</span>
                    @endif
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2 text-muted small" style="font-size: 12px;">
                    <span>Tanggal: <strong>{{ $komplain->tanggal_komplain ? $komplain->tanggal_komplain->translatedFormat('d F Y') : '-' }}</strong></span>
                    <span>•</span>
                    <span>Cabang: <strong>{{ $komplain->cabang ? $komplain->cabang->nama_cabang : '-' }}</strong></span>
                    @if($komplain->kategori_ai)
                        <span>•</span>
                        <span class="text-primary fw-medium">{{ $komplain->kategori_ai }}</span>
                    @endif
                </div>
            </div>

            @php
                $cleanPhone = preg_replace('/[^0-9]/', '', $komplain->wa_number);
                if (substr($cleanPhone, 0, 1) === '0') {
                    $cleanPhone = '62' . substr($cleanPhone, 1);
                }
            @endphp
            <div class="d-flex gap-2">
                <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="btn btn-sm btn-success border-0 px-3 py-2 d-inline-flex align-items-center" style="border-radius: 8px;">
                    <i class="ti ti-brand-whatsapp me-1.5 fs-5"></i> Chat Pelanggan
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Left Column: Data Pengaduan & Foto Bukti --}}
    <div class="col-lg-8">
        {{-- Card: Data Formulir Pengaduan --}}
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-dark mb-0">Rincian Pengaduan Formulir</h6>
                    <span class="badge bg-light text-muted px-2 py-1" style="font-size: 11px;">Web Form</span>
                </div>

                <div class="mb-3">
                    <span class="text-muted small d-block mb-1">Kategori Masalah:</span>
                    <span class="badge bg-light text-dark px-2.5 py-1.5 fw-semibold" style="font-size: 12.5px; border-radius: 6px;">
                        {{ $komplain->kategori_ai ?? 'Keluhan Umum' }}
                    </span>
                </div>

                <div>
                    <span class="text-muted small d-block mb-1">Kronologi / Penjelasan Keluhan:</span>
                    <div class="p-3 rounded-3 bg-light text-dark" style="white-space: pre-wrap; font-size: 13.5px; line-height: 1.6;">
                        {{ $komplain->isi_komplain }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Card: Foto Bukti & Lampiran --}}
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-dark mb-0">Foto Bukti & Lampiran Struk</h6>
                    @if($komplain->foto_url)
                        <span class="badge bg-label-success px-2 py-1" style="font-size: 11px;">Tersedia Foto</span>
                    @else
                        <span class="text-muted small">Tidak Ada Foto</span>
                    @endif
                </div>

                @if($komplain->foto_url)
                    <div class="bukti-foto-box">
                        <img src="{{ $komplain->foto_url }}" alt="Foto Bukti Komplain" class="bukti-foto-img mb-3">
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ $komplain->foto_url }}" target="_blank" class="btn btn-sm btn-pacific px-3 py-1.5">
                                <i class="ti ti-external-link me-1"></i> Buka Ukuran Penuh
                            </a>
                            <a href="{{ $komplain->foto_url }}" download class="btn btn-sm btn-outline-secondary px-3 py-1.5" style="border-radius: 8px;">
                                <i class="ti ti-download me-1"></i> Unduh
                            </a>
                        </div>
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="ti ti-photo-off fs-1 d-block mb-1 text-muted"></i>
                        <span class="small">Pelanggan tidak menyertakan foto bukti saat mengisi formulir.</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Right Column: Pelanggan Profile, Penugasan User & Solusi Status --}}
    <div class="col-lg-4">
        {{-- Profile Pelanggan --}}
        @php
            $words = explode(' ', trim($komplain->nama_pelanggan));
            $initials = strtoupper(substr($words[0], 0, 1));
            if (count($words) > 1) {
                $initials .= strtoupper(substr($words[1], 0, 1));
            }
        @endphp
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px;">
            <div class="card-body p-3 px-4">
                <h6 class="fw-bold text-dark mb-3">Profil Pelanggan</h6>
                <div class="d-flex align-items-center gap-2.5 mb-3">
                    <div class="avatar-circle-md">
                        {{ $initials }}
                    </div>
                    <div class="overflow-hidden">
                        <div class="fw-bold text-dark text-truncate">{{ $komplain->nama_pelanggan }}</div>
                        @if($komplain->kode_pelanggan)
                            <span class="badge bg-light text-dark px-1.5 py-0 small">{{ $komplain->kode_pelanggan }}</span>
                        @else
                            <span class="text-muted small">Non-Member</span>
                        @endif
                    </div>
                </div>

                <div class="d-flex flex-column gap-2 small">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Nomor WA:</span>
                        <strong class="text-dark">{{ $komplain->wa_number }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Cabang:</span>
                        <strong class="text-dark">{{ $komplain->cabang ? $komplain->cabang->nama_cabang : '-' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Waktu Masuk:</span>
                        <span class="text-dark">{{ $komplain->created_at ? $komplain->created_at->format('d/m/Y H:i') : '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Penugasan ke User / Tim Terkait --}}
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px;">
            <div class="card-body p-3 px-4">
                <h6 class="fw-bold text-dark mb-3">Penugasan Tim Terkait</h6>
                
                @if($komplain->user)
                    <div class="mb-3 p-2 rounded-2 bg-light d-flex align-items-center gap-2">
                        <i class="ti ti-check text-success fs-5"></i>
                        <small class="text-dark">Ditugaskan ke: <strong>{{ $komplain->user->name }}</strong></small>
                    </div>
                @else
                    <div class="mb-3 p-2 rounded-2 bg-light d-flex align-items-center gap-2">
                        <i class="ti ti-alert-circle text-muted fs-5"></i>
                        <small class="text-muted">Belum ditugaskan ke staf manapun.</small>
                    </div>
                @endif

                <form action="{{ route('wa-komplain.assign', $komplain->id) }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label text-muted small mb-1">Pilih User / Staf Penanggung Jawab</label>
                        <select name="user_id" class="form-select bg-white" required>
                            <option value="">-- Pilih Staf Terkait --</option>
                            @foreach($csUsers as $user)
                                <option value="{{ $user->id }}" {{ $komplain->ditangani_oleh == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-sm btn-outline-primary w-100 mt-2" style="border-radius: 8px;">
                        <i class="ti ti-user-check me-1"></i> Teruskan ke Staf
                    </button>
                </form>
            </div>
        </div>

        {{-- Tindakan & Solusi Penyelesaian --}}
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px;">
            <div class="card-body p-3 px-4">
                <h6 class="fw-bold text-dark mb-3">Tindakan & Solusi Penyelesaian</h6>
                <form action="{{ route('wa-komplain.status', $komplain->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-muted small mb-1">Status Tiket</label>
                        <select name="status" class="form-select bg-white">
                            <option value="baru" {{ $komplain->status == 'baru' ? 'selected' : '' }}>🔴 Baru (Belum Ditangani)</option>
                            <option value="diproses" {{ $komplain->status == 'diproses' ? 'selected' : '' }}>🟡 Sedang Diproses</option>
                            <option value="selesai" {{ $komplain->status == 'selesai' ? 'selected' : '' }}>🟢 Selesai</option>
                            <option value="ditolak" {{ $komplain->status == 'ditolak' ? 'selected' : '' }}>⚪ Ditolak</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small mb-1">Catatan Tindakan / Solusi</label>
                        <textarea name="catatan_cs" class="form-control bg-white" rows="4" 
                            placeholder="Catatan penanganan atau solusi untuk pelanggan...">{{ $komplain->catatan_cs }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-pacific w-100 py-2">
                        Simpan Solusi & Selesaikan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
