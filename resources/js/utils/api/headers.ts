export const getCsrfTokenFromCookie = (): string | null => {
    const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);

    if (match && match[1]) {
        return decodeURIComponent(match[1]);
    }

    return null;
};


export const buildHeaders = (
    csrfToken: string | null,
    body?: BodyInit | null
): HeadersInit => {

    const headers: Record<string, string> = {
        Accept: 'application/json',
    };

    // ✅ Only set JSON header if NOT FormData
    if (!(body instanceof FormData)) {
        headers["Content-Type"] = "application/json";
    }

    if (csrfToken) {
        headers["X-XSRF-TOKEN"] = csrfToken;
    }

    return headers;
};

