import { useProductInventory } from "../hooks/useProductInventory";
import AuthPanel from "./AuthPanel";
import Notice from "./Notice";
import Pagination from "./Pagination";
import ProductComposer from "./ProductComposer";
import ProductFilters from "./ProductFilters";
import ProductTable from "./ProductTable";
import StatusHeader from "./StatusHeader";

export default function ProductDashboard() {
    const {
        auth,
        authLoading,
        authMode,
        errors,
        filters,
        form,
        isAuthenticated,
        isProductFormOpen,
        links,
        loading,
        meta,
        notice,
        products,
        saving,
        user,
        actions,
    } = useProductInventory();

    return (
        <main className="app-shell">
            <StatusHeader
                productCount={meta?.total ?? products.length}
                isAuthenticated={isAuthenticated}
            />

            <Notice message={notice} />

            <section className="workspace">
                <aside className="side-panel">
                    <AuthPanel
                        auth={auth}
                        authMode={authMode}
                        isAuthenticated={isAuthenticated}
                        onAuthChange={actions.updateAuth}
                        onAuthModeChange={actions.setAuthMode}
                        onLogout={actions.logout}
                        onSubmit={actions.submitAuth}
                        isSubmitting={authLoading}
                        user={user}
                    />

                    {isAuthenticated && (
                        <ProductComposer
                            errors={errors}
                            form={form}
                            isOpen={isProductFormOpen}
                            onCancel={actions.resetForm}
                            onChange={actions.updateForm}
                            onOpen={actions.startProductForm}
                            onSubmit={actions.submitProduct}
                            saving={saving}
                        />
                    )}
                </aside>

                <section className="main-panel">
                    <ProductFilters
                        filters={filters}
                        onApply={() => actions.loadProducts(1)}
                        onChange={actions.updateFilter}
                    />

                    <ProductTable
                        isAuthenticated={isAuthenticated}
                        loading={loading}
                        onDelete={actions.deleteProduct}
                        onEdit={actions.editProduct}
                        products={products}
                    />

                    <Pagination
                        links={links}
                        meta={meta}
                        onPageChange={actions.loadProducts}
                    />
                </section>
            </section>
        </main>
    );
}
