@extends('layouts.app')

@section('title', 'Formulir - GKI Betlehem')

@section('content')
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Formulir Gereja</h1>
            <p class="hero-subtitle">Unduh Formulir Pelayanan dan Administrasi</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="dl-form-list">
                @forelse($formulir as $form)
                    <div class="dl-form-item">
                        <div class="dl-form-info">
                            <h3 class="dl-form-title">{{ strtoupper($form->judul_konten) }}</h3>
                            @if($form->deskripsi)
                                <p class="dl-form-desc">{{ $form->deskripsi }}</p>
                            @endif
                        </div>
                        <div class="dl-form-action">
                            @if($form->dokumen)
                                <a href="{{ asset('storage/' . $form->dokumen) }}" target="_blank" class="btn-dl-download">
                                    <span>Unduh</span>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                </a>
                            @else
                                <button class="btn-dl-download btn-dl-disabled" disabled>Belum Ada</button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="dl-empty-state">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--text-muted); margin-bottom: 1rem;">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
                        </svg>
                        <p>Belum ada formulir yang dapat diunduh saat ini.</p>
                    </div>
                @endforelse
            </div>

            <div class="pagination-wrapper" style="margin-top: 2rem;">
                {{ $formulir->links() }}
            </div>
        </div>
    </section>
@endsection