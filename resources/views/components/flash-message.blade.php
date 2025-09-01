
@props(['position' => 'top-right'])

<div id="toast-container"
     @class([
        'fixed z-[9999] w-full max-w-[90vw] sm:max-w-[400px] space-y-2 p-2 sm:p-3',
        'top-4 left-4' => $position === 'top-left',
        'top-4 right-4' => $position === 'top-right',
        'bottom-4 left-4' => $position === 'bottom-left',
        'bottom-4 right-4' => $position === 'bottom-right',
        'top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2' => $position === 'center',
     ])>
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