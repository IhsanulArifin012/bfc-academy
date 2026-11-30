@extends('layouts.app')

@section('title', 'Dashboard — BFC Academy')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#e8f0fe;color:#2c5282;">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <div class="stat-value">{{ $total_players ?? 0 }}</div>
                <div class="stat-label">Total Pemain</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fce8e8;color:#c0392b;">
                <i class="bi bi-person-badge"></i>
            </div>
            <div>
                <div class="stat-value">{{ $total_coaches ?? 0 }}</div>
                <div class="stat-label">Total Pelatih</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#e8f8f0;color:#1e7e34;">
                <i class="bi bi-journal-text"></i>
            </div>
            <div>
                <div class="stat-value">{{ $active_programs ?? 0 }}</div>
                <div class="stat-label">Program Aktif</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fff8e1;color:#e67e22;">
                <i class="bi bi-cash-stack"></i>
            </div>
            <div>
                <div class="stat-value">Rp {{ number_format($monthly_revenue ?? 0, 0, ',', '.') }}</div>
                <div class="stat-label">Pendapatan Bulan Ini</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-4">
            <img src="{{ asset('images/bfc-logo.jpg') }}" alt="BFC Academy" style="width:76px;height:76px;border-radius:10px;object-fit:cover;box-shadow:0 2px 8px rgba(0,0,0,0.15);border:1px solid #1a2332;flex-shrink:0;">
            <div>
                <h5 style="font-weight:700;color:#1a2332;margin-bottom:6px;">Selamat Datang di BFC Academy Management System</h5>
                <p class="text-muted mb-0" style="font-size:.9rem;line-height:1.5;">
                    Sistem administrasi resmi <strong>BFC Academy</strong> (Est. 2010). Kelola database pemain futsal, tim pelatih, program pembinaan, dan pencatatan iuran pembayaran secara terintegrasi.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
