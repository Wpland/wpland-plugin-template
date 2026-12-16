import { createRoot } from "react-dom/client";
import { App } from "./App";
import "./styles.css";

const root = document.getElementById("wpland-pt-admin");
const config = window.wplandPtAdmin;

if (root && config) {
  createRoot(root).render(<App config={config} />);
}
