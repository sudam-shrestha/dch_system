
@props(['position' => 'top-right'])

<div id="toast-container" 
     class="fixed z-[9999] w-full max-w-[90vw] sm:max-w-[400px] space-y-2 p-2 sm:p-3"
     style="{{ $position === 'top-left' ? 'top: 1rem; left: 1rem;' : ($position === 'top-right' ? 'top: 1rem; right: 1rem;' : ($position === 'bottom-left' ? 'bottom: 1rem; left: 1rem;' : ($position === 'bottom-right' ? 'bottom: 1rem; right: 1rem;' : 'top: 50%; left: 50%; transform: translate(-50%, -50%);'))) }}">
</div>

<script>
        window.addEventListener('show-flash-message', function(e) {
        const { type, message } = e.detail;
        showToast(type, message);
    });
    @if (session('errors_list'))
        $(document).ready(function () {
            let delay = 0; // Initial delay
            const delayIncrement = 500; // 500ms delay between toasts
            @foreach (session('errors_list') as $error)
                @if ($error['type'] === 'error')
                    setTimeout(function() {
                        showToast('error', '{{ addslashes($error['message']) }}');
                    }, delay);
                    delay += delayIncrement;
                @endif
            @endforeach
            @php session()->forget('errors_list'); @endphp
        });
    @endif
    // Initialize session-based toast if present
    @if ($message = session('success') ?? session('error') ?? session('warning') ?? session('info') ?? session('notice'))
        $(document).ready(function () {
            showToast('{{ session('success') ? 'success' : (session('error') ? 'error' : (session('warning') ? 'warning' : (session('info') ? 'info' : 'notice'))) }}', '{{ addslashes($message) }}');
            @php session()->forget(['success', 'error', 'warning', 'info', 'notice']); @endphp
        });
    @endif
</script>