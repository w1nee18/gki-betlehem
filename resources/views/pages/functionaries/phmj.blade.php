@extends('layouts.app')

@section('title', 'Fungsionaris PHMJ - GKI Betlehem')

@section('content')
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">PHMJ</h1>
            <p class="hero-subtitle">Pelaksana Harian Majelis Jemaat GKI Betlehem</p>
        </div>
    </section>


    <section class="section phmj-section">
        <div class="container">
            <div class="phmj-intro">
                <div class="phmj-intro-badge">
                    <i class="fas fa-cross"></i>
                    Periode Pelayanan 2021 – 2027
                </div>
                <h2 class="phmj-intro-title">Struktur Kepemimpinan</h2>
                <p class="phmj-intro-desc">
                    Majelis Jemaat dipilih dan dipercaya untuk memimpin pelayanan gereja demi terwujudnya
                    visi GKI Betlehem sebagai gereja yang hidup, bertumbuh, dan bermisi.
                </p>
            </div>

            @if($ketua)
                <div class="phmj-leader-wrap">
                    <div class="phmj-leader-card">
                        <div class="phmj-leader-avatar">
                            @if($ketua->foto)
                                <img src="{{ asset('storage/' . $ketua->foto) }}" alt="{{ $ketua->nama }}" class="phmj-img-profile">
                            @else
                                <img src="{{ $defaultLogo }}" alt="Default Profile" class="phmj-img-profile default">
                            @endif
                        </div>
                        <div class="phmj-leader-badge-role">{{ $ketua->jabatan->nama_jabatan }}</div>
                        <div class="phmj-leader-name">{{ $ketua->nama }}</div>
                        @if($ketua->deskripsi)
                            <div class="phmj-leader-contact">
                                <i class="fas fa-phone-alt"></i>
                                <span>{{ $ketua->deskripsi }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <div class="phmj-officers-grid">
                @foreach($officers as $officer)
                    <div class="phmj-leader-card" style="margin: 0 auto;">
                        <div class="phmj-leader-avatar">
                            @if($officer->foto)
                                <img src="{{ asset('storage/' . $officer->foto) }}" alt="{{ $officer->nama }}"
                                    class="phmj-img-profile">
                            @else
                                <img src="{{ $defaultLogo }}" alt="Default Profile" class="phmj-img-profile default">
                            @endif
                        </div>
                        <div class="phmj-leader-badge-role">{{ $officer->jabatan->nama_jabatan }}</div>
                        <div class="phmj-leader-name">{{ $officer->nama }}</div>
                        @if($officer->deskripsi)
                            <div class="phmj-leader-contact">
                                <i class="fas fa-phone-alt"></i>
                                <span>{{ $officer->deskripsi }}</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            @if($urusanMembers->count() > 0)
                <div class="phmj-urusan-section">
                    <div class="phmj-urusan-header">
                        <div class="phmj-urusan-label-wrap">
                            <span class="phmj-urusan-eyebrow">Bidang Pelayanan</span>
                            <h2 class="phmj-urusan-title">Urusan-Urusan</h2>
                            <p class="phmj-urusan-subtitle">Pendukung Pelayanan Majelis Jemaat</p>
                        </div>
                    </div>

                    <div class="phmj-urusan-grid">
                        @foreach($urusanMembers as $urusanName => $members)
                            <div class="phmj-urusan-card">
                                <div class="phmj-urusan-card-top">
                                    <div class="phmj-urusan-name-wrap">
                                        <div class="phmj-urusan-badge">Urusan {{ $urusanName }}</div>
                                        <p class="phmj-urusan-desc">{{ $urusanInfo[$urusanName] ?? 'Bidang Pelayanan Gereja' }}</p>
                                    </div>
                                </div>
                                <ul class="phmj-urusan-members">
                                    @foreach($members as $member)
                                        <li>
                                            {{ $member->nama }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection