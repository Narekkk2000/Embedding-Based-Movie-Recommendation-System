export function formatShortDate(isoDate: string | null | undefined): string {
    if (!isoDate) return 'No date'

    // Prevents the year/month/day being shifted by timezone offset
    // e.g. "2026-01-31" → Jan 30 in some timezones
    const safeDate = new Date(isoDate.replace(/-/g, '/'))

    return safeDate.toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
    })
}