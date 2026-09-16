@extends('layouts.app')

@section('title', 'Pelayanan Kategorial - GKI Betlehem')

@section('content')
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Pelayanan Kategorial</h1>
            <p class="hero-subtitle">Wadah Persekutuan Sesuai Kategori Usia dan Peran</p>
        </div>
    </section>

    <section class="section cat-section">
        <div class="container">

            @if($kategoricalList->isEmpty())
                <div style="text-align:center; padding: 60px 20px; color: #64748b;">
                    <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 16px; display:block; opacity:.4;"></i>
                    <p>Belum ada data pelayanan kategorial.</p>
                </div>
            @else
                <!-- Category Cards -->
                <div class="cat-grid">
                    @foreach($kategoricalList as $item)
                        <div class="cat-card">
                            <div class="cat-card-img-wrap">
                                @if($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}"
                                         alt="Logo {{ $item->nama_kategorial }}"
                                         class="cat-card-img">
                                @else
                                    <div class="cat-card-placeholder">
                                        <i class="fas fa-users"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="cat-card-body">
                                <h3 class="cat-card-title">{{ $item->nama_kategorial }}</h3>
                                @if($item->deskripsi)
                                    <p class="cat-card-desc">{{ $item->deskripsi }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </section>

@endsection