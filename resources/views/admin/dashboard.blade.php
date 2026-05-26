@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    {{-- 1. Header & Greeting Row --}}
    <div class="dash-header-row">
        <div>
            <h2 class="dash-greeting-title"><span>Welcome,</span> {{ auth()->user()->nama }}!</h2>
        </div>
        <div class="dash-header-meta">
            <div class="dash-date-pill-modern">
                <i data-lucide="calendar-days"></i>
                <span>{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
            </div>
        </div>
    </div>

    {{-- 2. 4-Column Stats Grid --}}
    <div class="saas-stats-grid">
        {{-- Card 1: Total Pengguna --}}
        <div class="saas-stat-card">
            <div class="saas-icon-box users-bg">
                <i data-lucide="users"></i>
            </div>
            <div class="saas-stat-info">
                <span class="saas-stat-label">Total Pengguna</span>
                <span class="saas-stat-value">{{ number_format($statistik['total_users']) }}</span>
            </div>
        </div>

        {{-- Card 2: Publikasi Konten --}}
        <div class="saas-stat-card">
            <div class="saas-icon-box konten-bg">
                <i data-lucide="newspaper"></i>
            </div>
            <div class="saas-stat-info">
                <span class="saas-stat-label">Publikasi Konten</span>
                <span class="saas-stat-value">{{ number_format($statistik['total_konten']) }}</span>
            </div>
        </div>

        {{-- Card 3: Jadwal Kebaktian --}}
        <div class="saas-stat-card">
            <div class="saas-icon-box kebaktian-bg">
                <i data-lucide="calendar-days"></i>
            </div>
            <div class="saas-stat-info">
                <span class="saas-stat-label">Jadwal Kebaktian</span>
                <span class="saas-stat-value">{{ number_format($statistik['total_kebaktian']) }}</span>
            </div>
        </div>

        {{-- Card 4: Anggota PHMJ --}}
        <div class="saas-stat-card">
            <div class="saas-icon-box phmj-bg">
                <i data-lucide="contact"></i>
            </div>
            <div class="saas-stat-info">
                <span class="saas-stat-label">Anggota PHMJ</span>
                <span class="saas-stat-value">{{ number_format($statistik['total_phmj']) }}</span>
            </div>
        </div>
    </div>

    {{-- 3. Main Split Layout --}}
    <div class="saas-main-grid">
        
        {{-- LEFT COLUMN: Recent Publications --}}
        <div class="saas-panel-card">
            <div class="saas-panel-header">
                <div class="saas-panel-title-wrapper">
                    <div class="saas-panel-header-icon">
                        <i data-lucide="newspaper"></i>
                    </div>
                    <div>
                        <h3 class="saas-panel-title">Konten Terbaru</h3>
                        <p class="saas-panel-subtitle">5 publikasi terakhir yang ditambahkan</p>
                    </div>
                </div>
                <a href="{{ route('admin.konten.index') }}" class="saas-panel-action-btn">
                    Lihat Semua <i data-lucide="arrow-right"></i>
                </a>
            </div>

            @if($kontenTerbaru->count() > 0)
                <div class="saas-list-container">
                    @foreach($kontenTerbaru as $konten)
                        <div class="saas-list-row">
                            <div class="saas-dot-wrapper">
                                <div class="saas-list-dot" id="dot-konten-{{ $konten->id }}"
                                    style="{{ $konten->status == 'aktif' || $konten->status == 'publish' ? 'background-color:#10B981;' : 'background-color:#F59E0B;' }}">
                                </div>
                            </div>
                            
                            <div class="saas-list-content-wrapper">
                                <div class="saas-list-title" title="{{ $konten->judul_konten }}">{{ $konten->judul_konten }}</div>
                                <div class="saas-list-meta-info">
                                    <span class="saas-chip-pill">{{ $konten->jenis_konten }}</span>
                                    <span>
                                        <i data-lucide="calendar-days"></i>
                                        {{ \Carbon\Carbon::parse($konten->tanggal_konten)->format('d M Y') }}
                                    </span>
                                </div>
                            </div>
                            
                            @if(auth()->user()->role->nama_role === 'Sekretaris')
                                <select class="dash-status-select {{ $konten->status == 'aktif' || $konten->status == 'publish' ? 'published' : 'draft' }}" 
                                        onchange="updateDashboardKontenStatus(this, {{ $konten->id }})"
                                        data-original-val="{{ $konten->status == 'aktif' || $konten->status == 'publish' ? 'publish' : 'draft' }}">
                                    <option value="draft" {{ $konten->status == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="publish" {{ $konten->status == 'publish' || $konten->status == 'aktif' ? 'selected' : '' }}>Publish</option>
                                </select>
                            @else
                                <span class="dash-status-badge {{ $konten->status == 'aktif' || $konten->status == 'publish' ? 'published' : 'draft' }}">
                                    {{ $konten->status == 'aktif' || $konten->status == 'publish' ? 'Published' : 'Draft' }}
                                </span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="saas-empty-state">
                    <i data-lucide="inbox"></i>
                    <p>Belum ada konten publikasi.</p>
                </div>
            @endif
        </div>

        {{-- RIGHT COLUMN: Upcoming Worship Schedules --}}
        <div class="saas-panel-card">
            
            {{-- Upcoming Worship Panel --}}
            <div class="saas-panel-header">
                <div class="saas-panel-title-wrapper">
                    <div class="saas-panel-header-icon">
                        <i data-lucide="calendar-days"></i>
                    </div>
                    <div>
                        <h3 class="saas-panel-title">Kebaktian Terbaru</h3>
                        <p class="saas-panel-subtitle">Jadwal kebaktian terdekat</p>
                    </div>
                </div>
                <a href="{{ route('admin.kebaktian.index') }}" class="saas-panel-action-btn">
                    Kelola <i data-lucide="arrow-right"></i>
                </a>
            </div>

            @if($kebaktianTerdekat->count() > 0)
                <div class="saas-list-container">
                    @foreach($kebaktianTerdekat as $ibadah)
                        <div class="saas-list-row">
                            <div class="saas-date-badge-pill">
                                <span class="saas-date-day">{{ \Carbon\Carbon::parse($ibadah->tanggal_kebaktian)->format('d') }}</span>
                                <span class="saas-date-month">{{ \Carbon\Carbon::parse($ibadah->tanggal_kebaktian)->format('M') }}</span>
                            </div>
                            
                            <div class="saas-list-content-wrapper">
                                <div class="saas-list-title" style="font-size: 0.9rem; margin-bottom: 4px;">
                                    {{ $ibadah->kategorial->nama_kategorial ?? 'Ibadah Umum' }}
                                </div>
                                <div class="saas-list-meta-info" style="font-size: 0.74rem; gap: 12px;">
                                    <span>
                                        <i data-lucide="map-pin"></i> 
                                        {{ Str::limit($ibadah->tempat_kebaktian, 20) }}
                                    </span>
                                    @if($ibadah->sektor)
                                        <span class="saas-chip-pill" style="font-size: 0.65rem; padding: 2px 8px;">
                                            {{ $ibadah->sektor }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="saas-empty-state">
                    <i data-lucide="calendar-x"></i>
                    <p>Belum ada jadwal kebaktian.</p>
                </div>
            @endif
        </div>
        
    </div>

    <script>
        function updateDashboardKontenStatus(selectElement, id) {
            const originalValue = selectElement.getAttribute('data-original-val') || selectElement.value;
            const newValue = selectElement.value;
            
            if (!selectElement.getAttribute('data-original-val')) {
                selectElement.setAttribute('data-original-val', originalValue);
            }
            
            selectElement.disabled = true;
            
            fetch(`/admin/konten/${id}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    status: newValue
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Terjadi kesalahan jaringan.');
                }
                return response.json();
            })
            .then(data => {
                selectElement.disabled = false;
                if (data.success) {
                    selectElement.classList.remove('published', 'draft');
                    const dotElement = document.getElementById(`dot-konten-${id}`);
                    
                    if (data.status === 'publish') {
                        selectElement.classList.add('published');
                        if (dotElement) {
                            dotElement.style.backgroundColor = '#10B981';
                        }
                    } else {
                        selectElement.classList.add('draft');
                        if (dotElement) {
                            dotElement.style.backgroundColor = '#F59E0B';
                        }
                    }
                    
                    selectElement.setAttribute('data-original-val', data.status);
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        confirmButtonColor: '#8C643E',
                        timer: 2000,
                        timerProgressBar: true
                    });
                } else {
                    throw new Error(data.message || 'Gagal memperbarui status.');
                }
            })
            .catch(error => {
                selectElement.disabled = false;
                selectElement.value = selectElement.getAttribute('data-original-val');
                
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: error.message,
                    confirmButtonColor: '#8C643E'
                });
            });
        }
    </script>
@endsection