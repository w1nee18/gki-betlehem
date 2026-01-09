@extends('layouts.app')

@section('title', 'Gallery - Church Community')

@section('content')
    <section class="section">
        <div class="container">
            <h1 class="page-title">Gallery</h1>
            
            <div class="gallery-grid">
                <div class="gallery-item">
                    <img src="/images/church-1.jpg" alt="Church exterior" class="gallery-image">
                    <p class="gallery-caption">Church Building</p>
                </div>
                
                <div class="gallery-item">
                    <img src="/images/worship-1.jpg" alt="Sunday worship service" class="gallery-image">
                    <p class="gallery-caption">Sunday Worship</p>
                </div>
                
                <div class="gallery-item">
                    <img src="/images/community-1.jpg" alt="Community event" class="gallery-image">
                    <p class="gallery-caption">Community Event</p>
                </div>
                
                <div class="gallery-item">
                    <img src="/images/youth-1.jpg" alt="Youth ministry" class="gallery-image">
                    <p class="gallery-caption">Youth Fellowship</p>
                </div>
                
                <div class="gallery-item">
                    <img src="/images/choir-1.jpg" alt="Church choir" class="gallery-image">
                    <p class="gallery-caption">Choir Performance</p>
                </div>
                
                <div class="gallery-item">
                    <img src="/images/prayer-1.jpg" alt="Prayer session" class="gallery-image">
                    <p class="gallery-caption">Prayer Meeting</p>
                </div>
            </div>
            
            <a href="{{ route('home') }}" class="btn btn-secondary">Back to Home</a>
        </div>
    </section>
@endsection
