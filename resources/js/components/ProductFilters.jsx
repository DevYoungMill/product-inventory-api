export default function ProductFilters({ filters, onApply, onChange }) {
    return (
        <div className="filters">
            <input
                placeholder="Search products"
                value={filters.search}
                onChange={(event) => onChange("search", event.target.value)}
            />
            <input
                type="number"
                min="0"
                placeholder="Min price"
                value={filters.min_price}
                onChange={(event) => onChange("min_price", event.target.value)}
            />
            <input
                type="number"
                min="0"
                placeholder="Max price"
                value={filters.max_price}
                onChange={(event) => onChange("max_price", event.target.value)}
            />
            <select
                value={filters.in_stock}
                onChange={(event) => onChange("in_stock", event.target.value)}
            >
                <option value="">All stock</option>
                <option value="1">In stock</option>
                <option value="0">Out of stock</option>
            </select>
            <select
                value={filters.sort}
                onChange={(event) => onChange("sort", event.target.value)}
            >
                <option value="-created_at">Newest</option>
                <option value="created_at">Oldest</option>
                <option value="price">Price low</option>
                <option value="-price">Price high</option>
            </select>
            <button
                type="button"
                className="primary-button compact"
                onClick={onApply}
            >
                Apply
            </button>
        </div>
    );
}
