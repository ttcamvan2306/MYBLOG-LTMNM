{{-- Thông báo flash (success / error / status) + lỗi validate tổng quát --}}
@php
    $flashMsg = session('success') ?? session('status');
    $flashErr = session('error');
@endphp
@if ($flashMsg || $flashErr)
    <div id="flash-toast" class="fixed bottom-6 right-6 z-[100] max-w-sm flex items-start gap-3 px-4 py-3 rounded-xl shadow-lg text-sm {{ $flashErr ? 'bg-error-container text-on-error-container' : 'bg-inverse-surface text-inverse-on-surface' }}">
        <span class="material-symbols-outlined text-[20px] {{ $flashErr ? 'text-error' : 'text-tertiary-fixed' }}">{{ $flashErr ? 'error' : 'check_circle' }}</span>
        <span class="flex-1">{{ $flashErr ?? $flashMsg }}</span>
        <button type="button" onclick="this.parentElement.remove()" class="opacity-70 hover:opacity-100">
            <span class="material-symbols-outlined text-[18px]">close</span>
        </button>
    </div>
    <script>setTimeout(() => document.getElementById('flash-toast')?.remove(), 5000);</script>
@endif
