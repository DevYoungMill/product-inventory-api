export default function ProductTableRow({
    isAuthenticated,
    onDelete,
    onEdit,
    product,
}) {
    return (
        <tr>
            <td>
                <strong>{product.name}</strong>
                <span>{product.description || "No description provided."}</span>
            </td>
            <td>${Number(product.price).toFixed(2)}</td>
            <td>
                <span className={product.in_stock ? "stock good" : "stock empty"}>
                    {product.stock}
                </span>
            </td>
            <td>{new Date(product.updated_at).toLocaleDateString()}</td>
            <td className="row-actions">
                <button
                    type="button"
                    onClick={() => onEdit(product)}
                    disabled={!isAuthenticated}
                >
                    Edit
                </button>
                <button
                    type="button"
                    onClick={() => onDelete(product)}
                    disabled={!isAuthenticated}
                >
                    Delete
                </button>
            </td>
        </tr>
    );
}
