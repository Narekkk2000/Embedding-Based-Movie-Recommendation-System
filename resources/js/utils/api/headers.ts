export const getCsrfTokenFromCookie = (): string | null => {
    const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);

    if (match && match[1]) {
        return decodeURIComponent(match[1]);
    }

    return null;
};


export const buildHeaders = (csrfToken: string | null ):HeadersInit => {
    const headers: Record<string, string> = {
        "Content-Type": "application/json",
        'Accept': 'application/json',
    };
    if (csrfToken) {
        headers["X-XSRF-TOKEN"] = csrfToken;
    }
    return headers;
}
