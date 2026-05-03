export const TOKEN_STORAGE_KEY = "product_api_token";
export const USER_STORAGE_KEY = "product_api_user";

export const EMPTY_PRODUCT_FORM = {
    id: null,
    name: "",
    description: "",
    price: "",
    stock: "",
};

export const INITIAL_AUTH_FORM = {
    name: "",
    email: "manager@example.com",
    password: "password",
};

export const EMPTY_AUTH_FORM = {
    name: "",
    email: "",
    password: "",
};

export const INITIAL_PRODUCT_FILTERS = {
    search: "",
    min_price: "",
    max_price: "",
    in_stock: "",
    sort: "-created_at",
    per_page: 10,
    page: 1,
};
