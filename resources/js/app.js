import './bootstrap';
import Alpine from 'alpinejs';
// import ClassicEditor from '@ckeditor/ckeditor5-build-classic/build/ckeditor';




window.Alpine = Alpine;

Alpine.start();



// window.ClassicEditor = ClassicEditor;


// // Alpine.js component logic for the global modal
// function confirmModal() {
//     return {
//         show: false,
//         title: '',
//         message: '',
//         confirmText: 'Confirm',
//         cancelText: 'Cancel',
//         confirmClass: 'bg-red-600 hover:bg-red-700',
//         iconHtml: '',
//         onConfirm: () => {},
//         onCancel: () => {},

//         icons: {
//             warning: `<div class="bg-red-100 flex-shrink-0 flex items-center justify-center h-full w-full rounded-full"><svg class="h-6 w-6 text-red-600" stroke="currentColor" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg></div>`,
//             question: `<div class="bg-blue-100 flex-shrink-0 flex items-center justify-center h-full w-full rounded-full"><svg class="h-6 w-6 text-blue-600" stroke="currentColor" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>`,
//         },

//         // Method to open the modal and set its content
//         open(detail) {
//             this.title = detail.title || 'Are you sure?';
//             this.message = detail.message || 'This action cannot be undone.';
//             this.confirmText = detail.confirmText || 'Confirm';
//             this.cancelText = detail.cancelText || 'Cancel';
//             this.confirmClass = detail.confirmClass || 'bg-red-600 hover:bg-red-700';
//             this.iconHtml = this.icons[detail.icon] || this.icons['warning'];
//             this.onConfirm = detail.onConfirm;
//             this.onCancel = detail.onCancel;
//             this.show = true;
//         },

//         // Method to handle the confirmation action
//         confirm() {
//             if (this.onConfirm) {
//                 this.onConfirm();
//             }
//             this.show = false;
//         },
        
//         // Method to handle the cancellation action
//         close() {
//             if (this.onCancel) {
//                 this.onCancel();
//             }
//             this.show = false;
//         }
//     }
// }

// /**
//  * A promise-based helper function to show the confirmation modal.
//  * This makes it easy to use with async/await or .then().
//  */
// const showConfirm = (detail) => {
//     return new Promise((resolve, reject) => {
//         // Add our promise resolvers to the callbacks
//         detail.onConfirm = () => resolve(true);
//         detail.onCancel = () => reject(false);

//         // Dispatch the event to open the global modal
//         window.dispatchEvent(new CustomEvent('confirm-modal', { detail }));
//     });
// }



   
     
     