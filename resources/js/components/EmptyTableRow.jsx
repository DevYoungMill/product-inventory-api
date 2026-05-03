export default function EmptyTableRow({ children, colSpan = 1, message }) {
    return (
        <tr>
            <td colSpan={colSpan} className="empty-state">
                {children || message}
            </td>
        </tr>
    );
}
