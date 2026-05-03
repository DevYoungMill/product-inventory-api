export default function ProductForm({
    errors,
    form,
    isAuthenticated,
    onCancel,
    onChange,
    onSubmit,
    saving,
}) {
    return (
        <form onSubmit={onSubmit} className="panel-block">
            <div className="panel-heading">
                <h2>{form.id ? "Edit Product" : "New Product"}</h2>
                {onCancel && (
                    <button
                        type="button"
                        className="ghost-button"
                        onClick={onCancel}
                    >
                        {form.id ? "Clear" : "Close"}
                    </button>
                )}
            </div>

            <label>
                Name
                <input
                    value={form.name}
                    onChange={(event) => onChange("name", event.target.value)}
                />
            </label>
            {errors.name && <p className="field-error">{errors.name[0]}</p>}

            <label>
                Description
                <textarea
                    value={form.description}
                    onChange={(event) =>
                        onChange("description", event.target.value)
                    }
                />
            </label>

            <div className="field-grid">
                <label>
                    Price
                    <input
                        type="number"
                        min="0"
                        step="0.01"
                        value={form.price}
                        onChange={(event) =>
                            onChange("price", event.target.value)
                        }
                    />
                </label>
                <label>
                    Stock
                    <input
                        type="number"
                        min="0"
                        value={form.stock}
                        onChange={(event) =>
                            onChange("stock", event.target.value)
                        }
                    />
                </label>
            </div>

            {(errors.price || errors.stock) && (
                <p className="field-error">
                    {errors.price?.[0] || errors.stock?.[0]}
                </p>
            )}

            <button
                className="primary-button"
                type="submit"
                disabled={saving || !isAuthenticated}
            >
                {saving
                    ? "Saving..."
                    : form.id
                      ? "Update Product"
                      : "Create Product"}
            </button>
        </form>
    );
}
