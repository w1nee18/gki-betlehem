@extends('layouts.admin')
@section('title', 'Data PHMJ')
@section('content')
    {{-- ===== TITLE ROW ===== --}}
    <div style="margin-bottom: 20px;">
        <h2 class="page-greeting" style="margin-bottom: 4px;">Daftar PHMJ</h2>
    </div>

    @livewire('phmj-list')
@endsection