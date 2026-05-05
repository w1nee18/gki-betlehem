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
            <div class="grid-cols-3">

                @forelse($formulir as $form)
                    <div class="donation-card" style="text-align: center;">
                        <div class="donation-icon-wrapper" style="margin: 0 auto 1.5rem; background: var(--bg-medium); color: var(--primary-color);">
                            <i class="fas fa-file-contract"></i>
                        </div>
                        <h3 class="donation-card-title">{{ $form->judul_konten }}</h3>
                        <p class="donation-card-text" style="min-height: 60px;">
                            {{ $form->deskripsi ?: 'Silakan unduh formulir ini untuk keperluan administrasi dan pelayanan jemaat.' }}
                        </p>
                        @if($form->dokumen)
                            <a href="{{ asset('storage/' . $form->dokumen) }}" target="_blank" class="btn btn-primary">
                                <i class="fas fa-download"></i> Unduh
                            </a>
                        @else
                            <button class="btn btn-secondary" disabled>File Belum Tersedia</button>
                        @endif
                    </div>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; padding: 4rem 2rem; background: var(--bg-light); border-radius: 16px;">
                        <i class="fas fa-file-invoice" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem; display: block;"></i>
                        <p style="color: var(--text-muted); font-size: 1.1rem;">Belum ada formulir yang dapat diunduh saat ini.</p>
                    </div>
                @endforelse

            </div>
            
            <div class="pagination-wrapper" style="margin-top: 3rem;">
                {{ $formulir->links() }}
            </div>
        </div>
    </section>
@endsection