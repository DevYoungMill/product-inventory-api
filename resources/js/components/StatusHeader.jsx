export default function StatusHeader({ productCount, isAuthenticated }) {
    return (
        <section className="topbar">
            <div>
                <p className="eyebrow">Product Inventory API</p>
                <h1>Inventory Control</h1>
            </div>
            <div className="status-strip">
                <span>{productCount} products</span>
                <span>{isAuthenticated ? "Assessed" : "Read-only"}</span>
            </div>
        </section>
    );
}
