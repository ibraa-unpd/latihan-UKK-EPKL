@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard-hero">
    <h2 class="fade-in-up">Sistem Informasi PKL</h2>
    <p class="fade-in-up delay-1 text-muted">Kelola data siswa, perusahaan, dan kompetensi keahlian dengan mudah</p>
</div>

<div class="dashboard-grid">
    <a href="{{ route('siswa.index') }}" class="dashboard-card card-siswa fade-in-up delay-1">
        <div class="card-icon">🎓</div>
        <h4>Data Siswa</h4>
        <p>Kelola data siswa PKL</p>
    </a>

    <a href="{{ route('perusahaan.index') }}" class="dashboard-card card-perusahaan fade-in-up delay-2">
        <div class="card-icon">🏢</div>
        <h4>Data Perusahaan</h4>
        <p>Kelola data perusahaan mitra</p>
    </a>

    <a href="{{ route('kompetensi.index') }}" class="dashboard-card card-kompetensi fade-in-up delay-3">
        <div class="card-icon">📘</div>
        <h4>Data Kompetensi</h4>
        <p>Kelola data kompetensi keahlian</p>
    </a>
</div>

<style>
.dashboard-hero {
    text-align: center;
    padding: 40px 20px 20px;
}

.dashboard-hero h2 {
    font-weight: 700;
    font-size: 2rem;
}

.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 24px;
    padding: 20px;
    max-width: 1000px;
    margin: 0 auto;
}

.dashboard-card {
    display: block;
    text-decoration: none;
    color: white;
    border-radius: 16px;
    padding: 32px 24px;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    opacity: 0;
}

.dashboard-card:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 12px 24px rgba(0,0,0,0.25);
    color: white;
}

.card-icon {
    font-size: 2.8rem;
    margin-bottom: 12px;
    transition: transform 0.25s ease;
}

.dashboard-card:hover .card-icon {
    transform: scale(1.2) rotate(-5deg);
}

.dashboard-card h4 {
    font-weight: 600;
    margin-bottom: 6px;
}

.dashboard-card p {
    font-size: 0.9rem;
    opacity: 0.9;
    margin-bottom: 0;
}

.card-siswa {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.card-perusahaan {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
}

.card-kompetensi {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.fade-in-up {
    animation: fadeInUp 0.6s ease forwards;
}

.delay-1 { animation-delay: 0.1s; }
.delay-2 { animation-delay: 0.25s; }
.delay-3 { animation-delay: 0.4s; }
</style>
@endsection