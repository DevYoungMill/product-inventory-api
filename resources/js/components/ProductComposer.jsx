import ProductForm from "./ProductForm";

export default function ProductComposer({
    errors,
    form,
    isOpen,
    onCancel,
    onChange,
    onOpen,
    onSubmit,
    saving,
}) {
    if (!isOpen) {
        return (
            <section className="panel-block product-composer">
                <div>
                    <h2>Products</h2>
                    <p>Use a focused form when you are ready to add inventory.</p>
                </div>
                <button
                    type="button"
                    className="primary-button"
                    onClick={onOpen}
                >
                    Add Product
                </button>
            </section>
        );
    }

    return (
        <ProductForm
            errors={errors}
            form={form}
            isAuthenticated
            onCancel={onCancel}
            onChange={onChange}
            onSubmit={onSubmit}
            saving={saving}
        />
    );
}
