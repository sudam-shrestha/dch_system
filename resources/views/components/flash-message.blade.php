@props([
    'position' => 'top-right'
])

@props(['position' => 'top-right'])

<div id="toast-container" 
     class="fixed z-[9999] w-full max-w-[400px]"
     style="{{ $position === 'top-left' ? 'top: 1rem; left: 1rem;' : ($position === 'top-right' ? 'top: 1rem; right: 1rem;' : ($position === 'bottom-left' ? 'bottom: 1rem; left: 1rem;' : ($position === 'bottom-right' ? 'bottom: 1rem; right: 1rem;' : 'top: 50%; left: 50%; transform: translate(-50%, -50%);'))) }}">
</div>

<script>
    // Initialize session-based toast if present
    @if ($message = session('success') ?? session('error') ?? session('warning') ?? session('info') ?? session('notice'))
        $(document).ready(function () {
            showToast('{{ session('success') ? 'success' : (session('error') ? 'error' : (session('warning') ? 'warning' : (session('info') ? 'info' : 'notice'))) }}', '{{ addslashes($message) }}');
            @php session()->forget(['success', 'error', 'warning', 'info', 'notice']); @endphp
        });
    @endif
</script>