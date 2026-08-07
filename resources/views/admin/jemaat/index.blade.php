@extends('layouts.admin')
@section('title', 'Data Jemaat')
@section('content')
    <div style="margin-bottom: 20px;">
        <h2 class="page-greeting" style="margin-bottom: 4px;">Data Jemaat</h2>
    </div>

    @livewire('jemaat-list')

    @push('scripts')
        <script>
            @if($errors->any())
                document.addEventListener('DOMContentLoaded', function () {
                    if (typeof window.openModal === 'function') {
                        // Buka modal create secara default jika ada error
                        window.openModal('modalTambahJemaat');
                    }
                });
            @endif
        </script>
    @endpush
@endsection
