/**
 * Shared utility functions for package-related operations
 */

export interface Package {
    id: number
    type?: number
    slug: string
    title: string
    icon?: string
    ribbon_color?: string
    short_description?: string
    description?: string
    price?: number
    currency?: string
}

/**
 * Check if icon is a valid SVG string
 */
export function isValidSvgIcon(icon: string | undefined | null): boolean {
    if (!icon || typeof icon !== 'string') {
        return false
    }
    const trimmedIcon = icon.trim()
    return trimmedIcon.includes('<svg') || trimmedIcon.includes('<SVG')
}

/**
 * Admin package SVG: render markup as stored; only ensure scaling when width/height is missing.
 */
export function preparePackageSvgIcon(icon: string | undefined | null): string {
    if (!icon || !isValidSvgIcon(icon)) {
        return ''
    }
    let s = icon.trim()
    if (!s.includes('width=') && !s.includes('width:')) {
        s = s.replace(/<svg/gi, '<svg width="100%" height="100%"')
    }
    return s
}

/**
 * Process SVG icon with a custom color (for outlined badges).
 */
export function processSvgIconWithColor(icon: string | undefined | null, color: string): string {
    if (!icon || !isValidSvgIcon(icon)) {
        return ''
    }
    const safeColor = color || 'currentColor'
    let processedIcon = icon
        .replace(/fill="[^"]*"/gi, `fill="${safeColor}"`)
        .replace(/fill='[^']*'/gi, `fill='${safeColor}'`)
        .replace(/fill:\s*[^;]*/gi, `fill: ${safeColor}`)

    if (!processedIcon.includes('fill=') && !processedIcon.includes('fill:')) {
        processedIcon = processedIcon.replace(/<path/gi, `<path fill="${safeColor}"`)
        processedIcon = processedIcon.replace(/<circle/gi, `<circle fill="${safeColor}"`)
        processedIcon = processedIcon.replace(/<rect/gi, `<rect fill="${safeColor}"`)
        processedIcon = processedIcon.replace(/<polygon/gi, `<polygon fill="${safeColor}"`)
    }

    processedIcon = processedIcon.replace(/stroke="[^"]*"/gi, `stroke="${safeColor}"`)
        .replace(/stroke='[^']*'/gi, `stroke='${safeColor}'`)
        .replace(/stroke:\s*[^;]*/gi, `stroke: ${safeColor}`)

    if (!processedIcon.includes('width=') && !processedIcon.includes('width:')) {
        processedIcon = processedIcon.replace(/<svg/gi, '<svg width="100%" height="100%"')
    }

    if (!processedIcon.includes('style=')) {
        processedIcon = processedIcon.replace(/<svg/gi, '<svg style="display: block; width: 100%; height: 100%;"')
    } else {
        processedIcon = processedIcon.replace(/style="([^"]*)"/gi, (match, styles) => {
            if (!styles.includes('display')) {
                return `style="${styles}; display: block; width: 100%; height: 100%;"`
            }
            if (!styles.includes('width')) {
                return `style="${styles}; width: 100%; height: 100%;"`
            }
            return match
        })
    }

    return processedIcon
}

/**
 * Process SVG icon to ensure it displays in white and has proper dimensions
 */
export function processSvgIcon(icon: string | undefined | null): string {
    if (!icon || !isValidSvgIcon(icon)) {
        return ''
    }
    let processedIcon = icon
        .replace(/fill="[^"]*"/gi, 'fill="white"')
        .replace(/fill='[^']*'/gi, "fill='white'")
        .replace(/fill:\s*[^;]*/gi, 'fill: white')

    if (!processedIcon.includes('fill=') && !processedIcon.includes('fill:')) {
        processedIcon = processedIcon.replace(/<path/gi, '<path fill="white"')
        processedIcon = processedIcon.replace(/<circle/gi, '<circle fill="white"')
        processedIcon = processedIcon.replace(/<rect/gi, '<rect fill="white"')
        processedIcon = processedIcon.replace(/<polygon/gi, '<polygon fill="white"')
    }

    processedIcon = processedIcon.replace(/stroke="[^"]*"/gi, 'stroke="white"')
        .replace(/stroke='[^']*'/gi, "stroke='white'")
        .replace(/stroke:\s*[^;]*/gi, 'stroke: white')

    if (!processedIcon.includes('width=') && !processedIcon.includes('width:')) {
        processedIcon = processedIcon.replace(/<svg/gi, '<svg width="100%" height="100%"')
    }

    if (!processedIcon.includes('style=')) {
        processedIcon = processedIcon.replace(/<svg/gi, '<svg style="display: block; width: 100%; height: 100%;"')
    } else {
        processedIcon = processedIcon.replace(/style="([^"]*)"/gi, (match, styles) => {
            if (!styles.includes('display')) {
                return `style="${styles}; display: block; width: 100%; height: 100%;"`
            }
            if (!styles.includes('width')) {
                return `style="${styles}; width: 100%; height: 100%;"`
            }
            return match
        })
    }

    return processedIcon
}

/**
 * Darken a color by reducing RGB values
 */
export function darkenColor(color: string): string {
    if (!color || typeof color !== 'string') {
        return '#000000'
    }
    const hex = color.replace('#', '').trim()
    if (hex.length !== 6) {
        console.warn('Invalid color format:', color)
        return color
    }
    try {
        const r = parseInt(hex.substr(0, 2), 16)
        const g = parseInt(hex.substr(2, 2), 16)
        const b = parseInt(hex.substr(4, 2), 16)

        if (isNaN(r) || isNaN(g) || isNaN(b)) {
            console.warn('Invalid color values:', color)
            return color
        }

        const darkenedR = Math.max(0, r - 30)
        const darkenedG = Math.max(0, g - 30)
        const darkenedB = Math.max(0, b - 30)

        return `#${darkenedR.toString(16).padStart(2, '0')}${darkenedG.toString(16).padStart(2, '0')}${darkenedB.toString(16).padStart(2, '0')}`
    } catch (e) {
        console.warn('Error darkening color:', color, e)
        return color
    }
}

/**
 * Generate gradient from ribbon_color for border
 */
export function getSimplePackageGradient(pkg: Package | { ribbon_color?: string }): string {
    const ribbonColor = pkg?.ribbon_color
    if (ribbonColor && typeof ribbonColor === 'string' && ribbonColor.trim() !== '') {
        try {
            return `linear-gradient(180deg, ${ribbonColor} 0%, #D9D9D9 100%)`
        } catch (e) {
            console.warn('Error processing ribbon_color for gradient:', e, pkg)
        }
    }
    return '#e5e7eb'
}

/**
 * Generate gradient background for icon
 */
export function getSimplePackageIconBackground(pkg: Package | { ribbon_color?: string }): string {
    const ribbonColor = pkg?.ribbon_color
    if (ribbonColor && typeof ribbonColor === 'string' && ribbonColor.trim() !== '') {
        try {
            const darkenedColor = darkenColor(ribbonColor)
            return `linear-gradient(135deg, ${ribbonColor} 100%, ${darkenedColor} 1%)`
        } catch (e) {
            console.warn('Error processing ribbon_color for icon background:', e, pkg)
        }
    }
    return '#9ca3af'
}

/**
 * Get package button border color
 */
export function getPackageBorderColor(pkg: Package | { ribbon_color?: string }, index: number, fallbackColors: string[] = ['#f97316', '#60a5fa', '#a855f7', '#4ade80']): string {
    return pkg.ribbon_color || fallbackColors[index % fallbackColors.length]
}

/**
 * Get package button style
 */
export function getPackageButtonStyle(pkg: Package | { ribbon_color?: string }, index: number, fallbackColors: string[] = ['#f97316', '#60a5fa', '#a855f7', '#4ade80']) {
    const borderColor = getPackageBorderColor(pkg, index, fallbackColors)
    return {
        borderColor: borderColor,
    }
}

/**
 * Get package icon style
 */
export function getPackageIconStyle(pkg: Package | { ribbon_color?: string }, index: number, fallbackColors: string[] = ['#f97316', '#60a5fa', '#a855f7', '#4ade80']) {
    const backgroundColor = getPackageBorderColor(pkg, index, fallbackColors)
    return {
        backgroundColor: backgroundColor,
        color: '#ffffff',
    }
}

/**
 * Convert hex color to rgba with opacity
 */
export function hexToRgba(hex: string, alpha: number): string {
    let c: any;
    if (/^#([A-Fa-f0-9]{3}){1,2}$/.test(hex)) {
        c = hex.substring(1).split('');
        if (c.length === 3) {
            c = [c[0], c[0], c[1], c[1], c[2], c[2]];
        }
        c = '0x' + c.join('');
        return 'rgba(' + [(c >> 16) & 255, (c >> 8) & 255, c & 255].join(',') + ',' + alpha + ')';
    }
    return hex; // Return original if not valid hex
}

