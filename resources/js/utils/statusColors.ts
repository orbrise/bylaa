/**
 * Get Tailwind CSS classes for transaction status
 * @param status - Transaction status (0: pending, 1: completed, 2: rejected)
 * @returns Object with background and text color classes
 */
export function getTransactionStatusColors(status: number): {
    bg: string;
    text: string;
} {
    switch (status) {
        case 0: // Pending
            return {
                bg: 'bg-yellow-100',
                text: 'text-yellow-800',
            };
        case 1: // Completed
            return {
                bg: 'bg-green-100',
                text: 'text-green-800',
            };
        case 2: // Rejected
            return {
                bg: 'bg-red-100',
                text: 'text-red-800',
            };
        default:
            return {
                bg: 'bg-gray-100',
                text: 'text-gray-800',
            };
    }
}

/**
 * Get Tailwind CSS classes for transaction type
 * @param type - Transaction type (0: general, 1: topup, 2: transfer, 3: withdraw)
 * @returns Object with background and text color classes
 */
export function getTransactionTypeColors(type: number): {
    bg: string;
    text: string;
} {
    switch (type) {
        case 0: // General
            return {
                bg: 'bg-gray-100',
                text: 'text-gray-800',
            };
        case 1: // Topup
            return {
                bg: 'bg-blue-100',
                text: 'text-blue-800',
            };
        case 2: // Transfer
            return {
                bg: 'bg-purple-100',
                text: 'text-purple-800',
            };
        case 3: // Withdraw
            return {
                bg: 'bg-orange-100',
                text: 'text-orange-800',
            };
        case 4: // Purchase
            return {
                bg: 'bg-red-100',
                text: 'text-red-800',
            };
        default:
            return {
                bg: 'bg-gray-100',
                text: 'text-gray-800',
            };
    }
}

/**
 * Get combined Tailwind CSS classes for transaction status
 * @param status - Transaction status
 * @returns String with combined classes
 */
export function getTransactionStatusClasses(status: number): string {
    const colors = getTransactionStatusColors(status);
    return `${colors.bg} ${colors.text}`;
}

/**
 * Get combined Tailwind CSS classes for transaction type
 * @param type - Transaction type
 * @returns String with combined classes
 */
export function getTransactionTypeClasses(type: number): string {
    const colors = getTransactionTypeColors(type);
    return `${colors.bg} ${colors.text}`;
}

/**
 * Get Tailwind CSS classes for transfer request status
 * @param status - Transfer request status (0: pending, 1: accepted, 2: rejected)
 * @returns Object with background and text color classes
 */
export function getTransferRequestStatusColors(status: number): {
    bg: string;
    text: string;
} {
    switch (status) {
        case 0: // Pending
            return {
                bg: 'bg-yellow-100',
                text: 'text-yellow-800',
            };
        case 1: // Accepted
            return {
                bg: 'bg-green-100',
                text: 'text-green-800',
            };
        case 2: // Rejected
            return {
                bg: 'bg-red-100',
                text: 'text-red-800',
            };
        default:
            return {
                bg: 'bg-gray-100',
                text: 'text-gray-800',
            };
    }
}

/**
 * Get combined Tailwind CSS classes for transfer request status
 * @param status - Transfer request status
 * @returns String with combined classes
 */
export function getTransferRequestStatusClasses(status: number): string {
    const colors = getTransferRequestStatusColors(status);
    return `${colors.bg} ${colors.text}`;
}

