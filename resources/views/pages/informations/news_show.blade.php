@extends('layouts.app')

@section('title', $news->judul_konten . ' - GKI Betlehem')

@section('content')
    <section class="section" style="padding-top: 4rem;">
        <div class="container" style="max-width: 900px; margin: 0 auto;">
            
            <h1 style="font-size: 2.25rem; color: var(--text-dark); margin-bottom: 0.25rem; font-weight: 700;">
                {{ $news->judul_konten }}
            </h1>

            <div style="color: var(--primary-color); font-size: 1rem; margin-bottom: 2rem; font-weight: 600;">
                {{ \Carbon\Carbon::parse($news->tanggal_konten)->format('d/m/Y') }}
            </div>

            @php
                $isImage = false;
                if ($news->dokumen) {
                    $ext = strtolower(pathinfo($news->dokumen, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                        $isImage = true;
                    }
                }
            @endphp

            @if($isImage)
                <div style="margin-bottom: 2.5rem;">
                    <img src="{{ asset('storage/' . $news->dokumen) }}" alt="{{ $news->judul_konten }}" style="width: 100%; height: auto; display: block;">
                </div>
            @endif

            <div class="content-body" style="color: #4a5568; font-size: 1.1rem; line-height: 1.8; margin-bottom: 3rem;">
                {!! $news->deskripsi !!}
            </div>

            @if($news->dokumen && !$isImage)
                <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #e2e8f0;">
                    <h4 style="margin-bottom: 1rem; color: var(--text-dark);">Dokumen Lampiran</h4>
                    <a href="{{ asset('storage/' . $news->dokumen) }}" target="_blank" class="btn" style="background: var(--primary-color); color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 600;">
                        <i class="fas fa-download"></i> Unduh Dokumen
                    </a>
                </div>
            @endif

            <div style="margin-top: 4rem; display: flex; justify-content: space-between; border-top: 2px solid #e2e8f0; padding-top: 1rem;">
                <!-- Jika ada fitur prev/next, bisa ditambahkan di sini. Untuk sekarang, kembali ke list -->
                <a href="{{ route('informations.news') }}" style="color: #4a5568; font-weight: bold; text-decoration: none; font-size: 0.9rem; text-transform: uppercase;">
                    <i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> KEMBALI
                </a>
            </div>
        </div>
    </section>
@endsection
