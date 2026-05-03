export default function Spinner({ label = "Loading" }) {
    return (
        <span className="spinner-wrap" role="status" aria-live="polite">
            <span className="spinner" aria-hidden="true"></span>
            <span>{label}</span>
        </span>
    );
}
