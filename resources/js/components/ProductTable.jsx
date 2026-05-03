import EmptyTableRow from "./EmptyTableRow";
import ProductTableRow from "./ProductTableRow";
import Spinner from "./Spinner";

export default function ProductTable({
    isAuthenticated,
    loading,
    onDelete,
    onEdit,
    products,
}) {
    return (
        <div className="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Updated</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <ProductRows
                        isAuthenticated={isAuthenticated}
                        loading={loading}
                        onDelete={onDelete}
                        onEdit={onEdit}
                        products={products}
                    />
                </tbody>
            </table>
        </div>
    );
}

function ProductRows({
    isAuthenticated,
    loading,
    onDelete,
    onEdit,
    products,
}) {
    if (loading) {
        return (
            <EmptyTableRow colSpan="5">
                <Spinner label="Loading products" />
            </EmptyTableRow>
        );
    }

    if (products.length === 0) {
        return (
            <EmptyTableRow
                colSpan="5"
                message="No products match the current filters."
            />
        );
    }

    return products.map((product) => (
        <ProductTableRow
            key={product.id}
            isAuthenticated={isAuthenticated}
            onDelete={onDelete}
            onEdit={onEdit}
            product={product}
        />
    ));
}
