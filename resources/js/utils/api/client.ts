import { getCsrfTokenFromCookie, buildHeaders } from './headers';

const API_URL = '';

export interface ApiClientOptions extends RequestInit {
    withCredentials?: boolean;
}

export const apiClient = async (url: string, options: ApiClientOptions = {}) => {
    const csrfToken = getCsrfTokenFromCookie();
    const headers = buildHeaders(csrfToken);

    // Build full URL
    let fullUrl: string;

    if (url.startsWith('/sanctum')) {
        // Sanctum routes are NOT under /api
        fullUrl = `${API_URL}${url}`;
    } else {
        // All other routes are under /api
        fullUrl = `${API_URL}/api${url.startsWith('/') ? url : `/${url}`}`;
    }

    console.log('Fetching:', fullUrl);

    return fetch(fullUrl, {
        ...options,
        headers: {
            ...headers,
            ...options.headers,
        },
        credentials: options.withCredentials ? "include" : "omit",
    });
};
