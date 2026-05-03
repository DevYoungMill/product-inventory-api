import { useCallback, useEffect, useMemo, useState } from "react";
import {
    EMPTY_PRODUCT_FORM,
    EMPTY_AUTH_FORM,
    INITIAL_AUTH_FORM,
    INITIAL_PRODUCT_FILTERS,
    TOKEN_STORAGE_KEY,
    USER_STORAGE_KEY,
} from "../constants/productDashboard";
import { apiRequest } from "../services/apiClient";

function getStoredUser() {
    try {
        return JSON.parse(localStorage.getItem(USER_STORAGE_KEY)) || null;
    } catch {
        return null;
    }
}

export function useProductInventory() {
    const [products, setProducts] = useState([]);
    const [meta, setMeta] = useState(null);
    const [links, setLinks] = useState(null);
    const [loading, setLoading] = useState(true);
    const [authLoading, setAuthLoading] = useState(false);
    const [saving, setSaving] = useState(false);
    const [notice, setNotice] = useState("");
    const [errors, setErrors] = useState({});
    const [form, setForm] = useState(EMPTY_PRODUCT_FORM);
    const [token, setToken] = useState(
        () => localStorage.getItem(TOKEN_STORAGE_KEY) || "",
    );
    const [user, setUser] = useState(getStoredUser);
    const [authMode, setAuthMode] = useState("login");
    const [auth, setAuth] = useState(INITIAL_AUTH_FORM);
    const [filters, setFilters] = useState(INITIAL_PRODUCT_FILTERS);
    const [isProductFormOpen, setIsProductFormOpen] = useState(false);

    const headers = useMemo(
        () => ({
            Accept: "application/json",
            "Content-Type": "application/json",
            ...(token ? { Authorization: `Bearer ${token}` } : {}),
        }),
        [token],
    );

    const request = useCallback(
        (path, options = {}) =>
            apiRequest(path, {
                ...options,
                headers: {
                    ...headers,
                    ...options.headers,
                },
            }),
        [headers],
    );

    const loadProducts = useCallback(
        async (page = filters.page) => {
            setLoading(true);
            const params = new URLSearchParams();

            Object.entries({ ...filters, page }).forEach(([key, value]) => {
                if (value !== "" && value !== null && value !== undefined) {
                    params.set(key, value);
                }
            });

            try {
                const payload = await request(
                    `/api/v1/products?${params.toString()}`,
                );
                setProducts(payload.data || []);
                setMeta(payload.meta || null);
                setLinks(payload.links || null);
                setFilters((current) => ({ ...current, page }));
            } finally {
                setLoading(false);
            }
        },
        [filters, request],
    );

    useEffect(() => {
        loadProducts(1).catch((error) => setNotice(error.message));
    }, []);

    useEffect(() => {
        if (!notice) {
            return undefined;
        }

        const timeout = window.setTimeout(() => setNotice(""), 3000);

        return () => window.clearTimeout(timeout);
    }, [notice]);

    function updateFilter(key, value) {
        setFilters((current) => ({ ...current, [key]: value, page: 1 }));
    }

    function updateAuth(key, value) {
        setAuth((current) => ({ ...current, [key]: value }));
    }

    function changeAuthMode(mode) {
        setAuthMode(mode);
        setErrors({});
        setAuth(mode === "register" ? EMPTY_AUTH_FORM : INITIAL_AUTH_FORM);
    }

    function updateForm(key, value) {
        setForm((current) => ({ ...current, [key]: value }));
    }

    function editProduct(product) {
        setErrors({});
        setIsProductFormOpen(true);
        setForm({
            id: product.id,
            name: product.name,
            description: product.description || "",
            price: product.price,
            stock: product.stock,
        });
    }

    async function submitProduct(event) {
        event.preventDefault();
        setSaving(true);
        setErrors({});
        setNotice("");

        const method = form.id ? "PUT" : "POST";
        const path = form.id
            ? `/api/v1/products/${form.id}`
            : "/api/v1/products";

        try {
            const payload = await request(path, {
                method,
                body: JSON.stringify({
                    name: form.name,
                    description: form.description,
                    price: form.price,
                    stock: form.stock,
                }),
            });
            setNotice(payload.message);
            setForm(EMPTY_PRODUCT_FORM);
            setIsProductFormOpen(false);
            await loadProducts(filters.page);
        } catch (error) {
            setNotice(error.message);
            setErrors(error.payload?.errors || {});
        } finally {
            setSaving(false);
        }
    }

    async function deleteProduct(product) {
        if (!confirm(`Delete ${product.name}?`)) {
            return;
        }

        try {
            const payload = await request(`/api/v1/products/${product.id}`, {
                method: "DELETE",
            });
            setNotice(payload.message);
            await loadProducts(filters.page);
        } catch (error) {
            setNotice(error.message);
        }
    }

    async function submitAuth(event) {
        event.preventDefault();
        setAuthLoading(true);
        setNotice("");
        setErrors({});

        const path =
            authMode === "register"
                ? "/api/v1/auth/register"
                : "/api/v1/auth/login";

        try {
            const payload = await request(path, {
                method: "POST",
                body: JSON.stringify(
                    authMode === "register"
                        ? auth
                        : {
                              email: auth.email,
                              password: auth.password,
                          },
                ),
            });
            localStorage.setItem(TOKEN_STORAGE_KEY, payload.token);
            localStorage.setItem(USER_STORAGE_KEY, JSON.stringify(payload.user));
            setToken(payload.token);
            setUser(payload.user);
            setNotice(payload.message);
        } catch (error) {
            setNotice(error.message);
            setErrors(error.payload?.errors || {});
        } finally {
            setAuthLoading(false);
        }
    }

    async function logout() {
        if (token) {
            await request("/api/v1/auth/logout", { method: "POST" }).catch(
                () => null,
            );
        }

        localStorage.removeItem(TOKEN_STORAGE_KEY);
        localStorage.removeItem(USER_STORAGE_KEY);
        setToken("");
        setUser(null);
        setIsProductFormOpen(false);
        setForm(EMPTY_PRODUCT_FORM);
        setNotice("Signed out locally.");
    }

    function startProductForm() {
        setErrors({});
        setForm(EMPTY_PRODUCT_FORM);
        setIsProductFormOpen(true);
    }

    function resetForm() {
        setErrors({});
        setForm(EMPTY_PRODUCT_FORM);
        setIsProductFormOpen(false);
    }

    return {
        auth,
        authLoading,
        authMode,
        errors,
        filters,
        form,
        isAuthenticated: Boolean(token),
        isProductFormOpen,
        links,
        loading,
        meta,
        notice,
        products,
        saving,
        user,
        actions: {
            deleteProduct,
            editProduct,
            loadProducts,
            logout,
            resetForm,
            setAuthMode: changeAuthMode,
            startProductForm,
            submitAuth,
            submitProduct,
            updateAuth,
            updateFilter,
            updateForm,
        },
    };
}
