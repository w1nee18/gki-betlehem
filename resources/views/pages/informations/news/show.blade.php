@extends('layouts.app')

@section('title', $news->judul_konten . ' - GKI Betlehem')

@section('content')
    <section class="section news-detail-section">
        <div class="container news-detail-container">

            <h1 class="news-detail-title">{{ $news->judul_konten }}</h1>

            <div class="news-detail-date">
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
                <div class="news-detail-image-wrapper">
                    <img src="{{ asset('storage/' . $news->dokumen) }}" alt="{{ $news->judul_konten }}" class="news-detail-image">
                </div>
            @endif

            <div class="news-detail-body content-body">
                {!! $news->deskripsi !!}
            </div>

            @if($news->dokumen && !$isImage)
                <div class="news-detail-attachment">
                    <h4 class="news-detail-attachment-title">Dokumen Lampiran</h4>
                    <a href="{{ asset('storage/' . $news->dokumen) }}" target="_blank" class="btn-download-attachment">
                        <i class="fas fa-download"></i> Unduh Dokumen
                    </a>
                </div>
            @endif

            <div class="news-detail-footer">
                <a href="{{ route('informations.news') }}" class="news-detail-back-btn">
                    <i class="fas fa-arrow-left"></i> KEMBALI
                </a>
            </div>
        </div>
    </section>
@endsection
