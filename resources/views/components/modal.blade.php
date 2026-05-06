@props(['id', 'title', 'maxWidth' => ''])

<div class="modal-overlay" id="{{ $id }}" role="dialog" aria-modal="true">
    <div class="modal-box" @if($maxWidth) style="max-width: {{ $maxWidth }};" @endif>
        <div class="modal-header">
            <h3>{{ $title }}</h3>
            <button type="button" class="modal-close-btn" aria-label="Tutup"
                onclick="closeModal(this.closest('.modal-overlay'))">
                <i class="fas fa-times"></i>
            </button>
        </div>
        {{ $slot }}
    </div>
</div>