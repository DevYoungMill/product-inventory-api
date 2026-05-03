export async function apiRequest(path, options = {}) {
    const response = await fetch(path, options);
    const payload = await response.json().catch(() => ({}));

    if (!response.ok) {
        const message = payload.message || "The request could not be completed.";
        const requestError = new Error(message);
        requestError.payload = payload;
        throw requestError;
    }

    return payload;
}
