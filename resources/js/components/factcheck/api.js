export class ApiError extends Error {
    constructor(status, body, retryAfter) {
        super(body?.message || 'Terjadi kesalahan di server. Coba lagi sebentar.');
        this.status = status;
        this.errors = body?.errors || {};
        this.retryAfter = retryAfter;
    }
}

export const createApi = (csrf) => async (method, url, body, { signal } = {}) => {
    const response = await fetch(url, {
        method,
        signal,
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            ...(body ? { 'Content-Type': 'application/json' } : {}),
            ...(method !== 'GET' ? { 'X-CSRF-TOKEN': csrf } : {}),
        },
        body: body ? JSON.stringify(body) : undefined,
    });
    const json = await response.json().catch(() => null);
    if (!response.ok || !json) {
        throw new ApiError(response.status, json, Number(response.headers.get('Retry-After')) || null);
    }
    return json;
};

export const errorMessage = (error) => (error instanceof ApiError
    ? error.message
    : 'Tidak bisa terhubung ke server. Periksa koneksi lalu coba lagi.');

export const query = (params) => {
    const search = new URLSearchParams();
    Object.entries(params).forEach(([key, value]) => {
        if (value !== '' && value !== null && value !== undefined) search.set(key, value);
    });
    const text = search.toString();
    return text ? `?${text}` : '';
};
