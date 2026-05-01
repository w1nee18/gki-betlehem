@extends('layouts.app')

@section('title', 'Persembahan dan Donasi - GKI Betlehem')

@section('content')
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Persembahan & Donasi</h1>
            <p class="hero-subtitle">Mendukung Pelayanan Pekerjaan Tuhan</p>
        </div>
    </section>

    <section class="section">
        <div class="container donation-container">
            <p class="donation-intro">
                Bagi Bapak/Ibu/Saudara/i yang ingin memberikan persembahan syukur, perpuluhan, atau donasi pembangunan,
                dapat menyalurkannya melalui rekening gereja berikut:
            </p>

            <div class="card donation-card">
                <div class="card-body">
                    <h3 class="card-title donation-card-title">Rekening Operasional Gereja</h3>
                    <hr class="donation-divider">
                    <div class="donation-account-wrapper">
                        <strong>Bank Papua</strong>
                        <p class="donation-account-number">00123456789</p>
                        <p>a.n GKI BETLEHEM JAYAPURA</p>
                    </div>
                </div>
            </div>

            <div class="card donation-card donation-card-mt">
                <div class="card-body">
                    <h3 class="card-title donation-card-title">Rekening Pembangunan</h3>
                    <hr class="donation-divider">
                    <div class="donation-account-wrapper">
                        <strong>Bank Mandiri</strong>
                        <p class="donation-account-number">154-00-9876543-2</p>
                        <p>a.n PANITIA PEMBANGUNAN GKI BETLEHEM</p>
                    </div>
                </div>
            </div>

            <p class="donation-note">
                *Mohon mencantumkan keterangan transfer (Perpuluhan/Syukur/Pembangunan). <br>
                Konfirmasi transfer dapat menghubungi Bendahara Jemaat: 0812-xxxx-xxxx
            </p>
        </div>
    </section>
@endsection