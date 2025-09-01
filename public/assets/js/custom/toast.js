 const showToast = (type, message) => {
        // Create a unique ID for this toast
        const toastId = `toast-${Date.now()}`;

        // Map types to their Tailwind CSS classes
        const typeToClassMap = {
            success: 'bg-green-100 border-l-4 border-green-500 text-green-700',
            error: 'bg-red-100 border-l-4 border-red-500 text-red-700',
            warning: 'bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700',
            info: 'bg-blue-100 border-l-4 border-blue-500 text-blue-700',
            notice: 'bg-gray-100 border-l-4 border-gray-500 text-gray-700'
        };

        // Map types to their SVG icons
        const icons = {
            success: `<svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>`,
            error: `<svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>`,
            warning: `<svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>`,
            info: `<svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`,
            notice: `<svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>`
        };

        // Build the toast's HTML
        const toastHtml = `
            <div id="${toastId}" 
                 class="p-3 sm:p-4 rounded-lg shadow-lg flex items-center justify-between w-full max-w-full opacity-0 scale-95 transform transition-all duration-300 ease-out ${typeToClassMap[type] || typeToClassMap['notice']}">
                <div class="flex items-center flex-1 pr-4">
                    ${icons[type] || ''}
                    <p class="text-sm sm:text-base leading-tight">${message}</p>
                </div>
                <button class="toast-close-btn text-gray-500 hover:text-gray-700 flex-shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        `;

        // Add the toast to the container and animate it in
        const $toast = $(toastHtml).appendTo('#toast-container');
        setTimeout(() => {
            $toast.removeClass('opacity-0 scale-95');
        }, 10);

        // Function to remove the toast with an animation
        const removeToast = () => {
            $toast.addClass('opacity-0 scale-95');
            $toast.on('transitionend', function() {
                $(this).remove();
            });
        };

        // Set timer to automatically remove the toast
        const timer = setTimeout(removeToast, 3000);

        // Make the close button work
        $toast.find('.toast-close-btn').on('click', function() {
            clearTimeout(timer);
            removeToast();
        });
    };