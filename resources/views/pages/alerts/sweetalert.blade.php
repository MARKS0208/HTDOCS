@if(session('success'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            icon: 'success',
            title: '<strong>Success</strong>',
            html: `
                <div class="flex items-center">
                    <svg
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        fill="none"
                        class="h-5 w-5 flex-shrink-0 mr-2 text-green-600"
                        xmlns="http://www.w3.org/2000/svg"
                        aria-hidden="true">
                        <path
                            d="M13 16h-1v-4h1m0-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                            stroke-width="2"
                            stroke-linejoin="round"
                            stroke-linecap="round"
                        ></path>
                    </svg>
                    <p class="text-sm font-semibold text-green-900 dark:text-green-100">{{ session('success') }}</p>
                </div>
            `,
            showConfirmButton: false,
            timer: 3000,
            background: '#f0fdf4',
            customClass: {
                popup: 'border-l-4 border-green-500 dark:border-green-700 rounded-lg',
                container: 'aria-live',
            },
            toast: true,
            position: 'top-end'
        });
    });
</script>
@endif
@if(session('warning'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            icon: 'warning',
            title: '<strong>Warning</strong>',
            html: `
                <div class="flex items-center">
                    <svg
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        fill="none"
                        class="h-5 w-5 flex-shrink-0 mr-2 text-yellow-600"
                        xmlns="http://www.w3.org/2000/svg"
                        aria-hidden="true"
                    >
                        <path
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                            stroke-width="2"
                            stroke-linejoin="round"
                            stroke-linecap="round"
                        ></path>
                    </svg>
                    <p class="text-sm font-semibold text-yellow-900 dark:text-yellow-100">{{ session('warning') }}</p>
                </div>
            `,
            showConfirmButton: true,
            timer: 3000,
            background: '#fffbeb', // Light yellow background for warning
            customClass: {
                popup: 'border-l-4 border-yellow-500 dark:border-yellow-700 rounded-lg',
                container: 'aria-live',
            },
            toast: true,
            position: 'top-end'
        });
    });
</script>
@endif
@if(session('warning1'))
<script>
document.addEventListener("DOMContentLoaded", function() {
    Swal.fire({
        icon: 'warning',
        title: '<strong>Please Verify your account</strong>',


        showConfirmButton: true,
        confirmButtonText: 'Verify',
        timer: 3000,
        background: '#fffbeb', // Light yellow background for warning
        customClass: {
            popup: 'border-l-4 border-yellow-500 dark:border-yellow-700 rounded-lg',
            container: 'aria-live',
        },
        toast: true,
        position: 'top-end'
    }).then((result) => {
        if (result.isConfirmed) {
            // Redirect to the verification page
            window.location.href = 'http://127.0.0.1:8000/verify';
        }
    });
});
</script>
@endif
@if(session('delete'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            icon: 'error',
            title: '<strong>Deleted</strong>',
            html: `
                <div class="flex items-center">
                    <svg
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        fill="none"
                        class="h-5 w-5 flex-shrink-0 mr-2 text-red-600"
                        xmlns="http://www.w3.org/2000/svg"
                        aria-hidden="true"
                    >
                        <path
                            d="M6 18L18 6M6 6l12 12"
                            stroke-width="2"
                            stroke-linejoin="round"
                            stroke-linecap="round"
                        ></path>
                    </svg>
                    <p class="text-sm font-semibold text-red-900 dark:text-red-100">{{ session('delete') }}</p>
                </div>
            `,
            showConfirmButton: false,
            timer: 3000,
            background: '#fef2f2', // Light red background for delete
            customClass: {
                popup: 'border-l-4 border-red-500 dark:border-red-700 rounded-lg',
                container: 'aria-live',
            },
            toast: true,
            position: 'top-end'
        });
    });
</script>
@endif
@if(session('update'))
<script>
document.addEventListener("DOMContentLoaded", function() {
    Swal.fire({
        icon: 'info',
        title: '<strong>Updated</strong>',
        html: `
            <div class="flex items-center">
                <svg
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    fill="none"
                    class="h-5 w-5 flex-shrink-0 mr-2 text-blue-600"
                    xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true"
                >
                    <path
                        d="M12 4v8l4 4"
                        stroke-width="2"
                        stroke-linejoin="round"
                        stroke-linecap="round"
                    ></path>
                </svg>
                <p class="text-sm font-semibold text-blue-900 dark:text-blue-100">{{ session('update') }}</p>
            </div>
        `,
        showConfirmButton: false,
        timer: 3000,
        background: '#eef8ff', // Light blue background for update
        customClass: {
            popup: 'border-l-4 border-blue-500 dark:border-blue-700 rounded-lg',
            container: 'aria-live',
        },
        toast: true,
        position: 'top-end'
    });
});
</script>
@endif
@if(session('error'))
<script>
 document.addEventListener("DOMContentLoaded", function() {
     Swal.fire({
         icon: 'error',
         title: '<strong>Error</strong>',
         html: `
             <div class="flex items-center">
                 <svg
                     stroke="currentColor"
                     viewBox="0 0 24 24"
                     fill="none"
                     class="h-5 w-5 flex-shrink-0 mr-2 text-red-600"
                     xmlns="http://www.w3.org/2000/svg"
                     aria-hidden="true"
                 >
                     <path
                         d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                         stroke-width="2"
                         stroke-linejoin="round"
                         stroke-linecap="round"
                     ></path>
                 </svg>
                 <p class="text-sm font-semibold text-red-900 dark:text-red-100">{{ session('error') }}</p>
             </div>
         `,
         showConfirmButton: false,
         timer: 3000,
         background: '#fef2f2', // Light red background for error
         customClass: {
             popup: 'border-l-4 border-red-500 dark:border-red-700 rounded-lg',
             container: 'aria-live',
         },
         toast: true,
         position: 'top-end'
     });
 });
</script>
@endif
