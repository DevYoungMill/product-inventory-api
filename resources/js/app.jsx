import "./bootstrap";
import "../css/app.css";

import { createRoot } from "react-dom/client";
import ProductDashboard from "./components/ProductDashboard";

function App() {
    return (
        <ProductDashboard />
    );
}

createRoot(document.getElementById("root")).render(<App />);
