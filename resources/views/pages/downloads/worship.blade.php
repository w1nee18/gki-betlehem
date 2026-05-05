@extends('layouts.app')

@section('title', 'Tata Ibadah - GKI Betlehem')

@section('content')
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Tata Ibadah</h1>
            <p class="hero-subtitle">Unduh Liturgi dan Panduan Ibadah Mingguan</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="grid-cols-1">
                <ul class="worship-list" style="list-style: none; padding: 0;">
                    @forelse($tataIbadah as $item)
                        <li class="worship-item" style="background: var(--bg-white); padding: 1.5rem 2rem; border-radius: 12px; margin-bottom: 1rem; box-shadow: var(--shadow-soft); display: flex; justify-content: space-between; align-items: center; transition: transform 0.2s ease;">
                            <div style="display: flex; align-items: center; gap: 1.5rem;">
                                <div style="width: 50px; height: 50px; background: var(--bg-medium); color: var(--primary-color); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                                    <i class="fas fa-book-open"></i>
                                </div>
                                <div>
                                    <h3 class="worship-item-title" style="margin-bottom: 0.25rem; font-size: 1.2rem; color: var(--text-dark);">{{ $item->judul_konten }}</h3>
                                    <p class="worship-item-subtitle" style="color: var(--text-muted); font-size: 0.9rem;">
                                        {{ \Carbon\Carbon::parse($item->tanggal_konten)->translatedFormat('l, d F Y') }}
                                    </p>
                                </div>
                            </div>
                            @if($item->dokumen)
                                <a href="{{ asset('storage/' . $item->dokumen) }}" target="_blank" class="btn btn-primary">
                                    <i class="fas fa-download"></i> Unduh
                                </a>
                            @else
                                <button class="btn btn-secondary" disabled>Belum Ada File</button>
                            @endif
                        </li>
                    @empty
                        <div style="text-align: center; padding: 4rem 2rem; background: var(--bg-light); border-radius: 16px;">
                            <i class="fas fa-book" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem; display: block;"></i>
                            <p style="color: var(--text-muted); font-size: 1.1rem;">Belum ada tata ibadah yang tersedia untuk diunduh.</p>
                        </div>
                    @endforelse
                </ul>
            </div>

            <div class="pagination-wrapper" style="margin-top: 3rem;">
                {{ $tataIbadah->links() }}
            </div>
        </div>
    </section>
@endsection