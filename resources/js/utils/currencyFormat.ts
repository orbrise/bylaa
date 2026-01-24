/**
 * Format a number as currency
 * @param amount - The amount to format
 * @param currency - Currency code (e.g., 'USD', 'AED', 'EUR')
 * @param locale - Locale string (default: 'en-US')
 * @returns Formatted currency string
 */
export function formatCurrency(
    amount: number,
    currency: string = 'USD',
    locale: string = 'en-US'
): string {
    return new Intl.NumberFormat(locale, {
        style: 'currency',
        currency: currency || 'USD',
    }).format(amount);
}

/**
 * Format a number as currency with custom options
 * @param amount - The amount to format
 * @param currency - Currency code
 * @param options - Additional Intl.NumberFormatOptions
 * @returns Formatted currency string
 */
export function formatCurrencyWithOptions(
    amount: number,
    currency: string = 'USD',
    options?: Intl.NumberFormatOptions
): string {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: currency || 'USD',
        ...options,
    }).format(amount);
}

/**
 * Get currency symbol for a given currency code
 * @param currency - Currency code
 * @returns Currency symbol
 */
export function getCurrencySymbol(currency: string = 'USD'): string {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: currency || 'USD',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    })
        .format(0)
        .replace(/\d/g, '')
        .trim();
}

