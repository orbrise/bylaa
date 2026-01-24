import Swal from 'sweetalert2'

export interface SweetAlertOptions {
    title?: string
    text?: string
    html?: string
    icon?: 'success' | 'error' | 'warning' | 'info' | 'question'
    confirmButtonText?: string
    cancelButtonText?: string
    showCancelButton?: boolean
    showConfirmButton?: boolean
    timer?: number
    timerProgressBar?: boolean
    allowOutsideClick?: boolean
    allowEscapeKey?: boolean
    didOpen?: () => void
    didClose?: () => void
    willClose?: () => void
    confirmButtonColor?: string
    cancelButtonColor?: string
}

const defaultOptions: Partial<SweetAlertOptions> = {
    confirmButtonText: 'OK',
    cancelButtonText: 'Cancel',
    showCancelButton: false,
    showConfirmButton: true,
    allowOutsideClick: true,
    allowEscapeKey: true,
    confirmButtonColor: '#3b82f6', // brand-500
    cancelButtonColor: '#6b7280', // gray-500
}

export function useSweetAlert() {
    /**
     * Show success alert
     */
    const success = (message: string, title: string = 'Success!', options?: Partial<SweetAlertOptions>) => {
        return Swal.fire({
            ...defaultOptions,
            ...options,
            title,
            ...(options?.html ? { html: options.html } : { text: message }),
            icon: 'success',
            confirmButtonColor: '#10b981', // success-500
        })
    }

    /**
     * Show error alert
     */
    const error = (message: string, title: string = 'Error!', options?: Partial<SweetAlertOptions>) => {
        return Swal.fire({
            ...defaultOptions,
            ...options,
            title,
            ...(options?.html ? { html: options.html } : { text: message }),
            icon: 'error',
            confirmButtonColor: '#ef4444', // red-500
        })
    }

    /**
     * Show warning alert
     */
    const warning = (message: string, title: string = 'Warning!', options?: Partial<SweetAlertOptions>) => {
        return Swal.fire({
            ...defaultOptions,
            ...options,
            title,
            ...(options?.html ? { html: options.html } : { text: message }),
            icon: 'warning',
            confirmButtonColor: '#f59e0b', // amber-500
        })
    }

    /**
     * Show info alert
     */
    const info = (message: string, title: string = 'Info', options?: Partial<SweetAlertOptions>) => {
        return Swal.fire({
            ...defaultOptions,
            ...options,
            title,
            ...(options?.html ? { html: options.html } : { text: message }),
            icon: 'info',
            confirmButtonColor: '#3b82f6', // brand-500
        })
    }

    /**
     * Show confirmation dialog
     */
    const confirm = (
        message: string,
        title: string = 'Are you sure?',
        options?: Partial<SweetAlertOptions>
    ): Promise<{ isConfirmed: boolean; isDismissed: boolean }> => {
        return Swal.fire({
            ...defaultOptions,
            ...options,
            title,
            text: message,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3b82f6',
            cancelButtonColor: '#6b7280',
        })
    }

    /**
     * Show toast notification
     */
    const toast = (
        message: string,
        icon: 'success' | 'error' | 'warning' | 'info' = 'success',
        options?: Partial<SweetAlertOptions>
    ) => {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
                // Ensure toast appears above header (z-index: 100001)
                const toastElement = toast as HTMLElement
                if (toastElement) {
                    toastElement.style.zIndex = '100001'
                }
                // Also set z-index on the container
                const container = document.querySelector('.swal2-container')
                if (container) {
                    (container as HTMLElement).style.zIndex = '100001'
                }
            },
        })

        return Toast.fire({
            icon,
            title: message,
            ...options,
        })
    }

    /**
     * Show loading alert
     */
    const loading = (message: string = 'Loading...', title?: string) => {
        return Swal.fire({
            title: title || 'Please wait...',
            text: message,
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading()
            },
        })
    }

    /**
     * Close current alert
     */
    const close = () => {
        Swal.close()
    }

    /**
     * Handle Inertia flash messages
     */
    const handleFlashMessages = (flash: {
        success?: string
        error?: string
        warning?: string
        info?: string
    }) => {
        if (flash.success) {
            success(flash.success)
        }
        if (flash.error) {
            error(flash.error)
        }
        if (flash.warning) {
            warning(flash.warning)
        }
        if (flash.info) {
            info(flash.info)
        }
    }

    return {
        success,
        error,
        warning,
        info,
        confirm,
        toast,
        loading,
        close,
        handleFlashMessages,
    }
}

