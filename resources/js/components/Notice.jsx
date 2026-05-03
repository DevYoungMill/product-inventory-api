export default function Notice({ message }) {
    if (!message) {
        return null;
    }

    return <div className="notice">{message}</div>;
}
