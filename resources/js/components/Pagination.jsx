export default function Pagination({ links, meta, onPageChange }) {
    if (!meta) {
        return null;
    }

    return (
        <div className="pagination">
            <button
                disabled={!links?.prev}
                onClick={() => onPageChange(meta.current_page - 1)}
            >
                Previous
            </button>
            <span>
                Page {meta.current_page} of {meta.last_page}
            </span>
            <button
                disabled={!links?.next}
                onClick={() => onPageChange(meta.current_page + 1)}
            >
                Next
            </button>
        </div>
    );
}
