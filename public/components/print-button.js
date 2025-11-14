class PrintButton extends HTMLElement {
    connectedCallback() {
        this.attachShadow({ mode: 'open' });
        this.shadowRoot.innerHTML = `
            <style>
                button {
                    background-color: #2563eb;
                    color: white;
                    font-weight: 500;
                    padding: 0.5rem 1.5rem;
                    border-radius: 9999px;
                    display: flex;
                    align-items: center;
                    transition: all 0.2s;
                    border: none;
                    cursor: pointer;
                }
                button:hover {
                    background-color: #1d4ed8;
                    transform: translateY(-1px);
                    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                }
                i {
                    margin-right: 0.5rem;
                }
            </style>
            <button id="print-btn">
                <i data-feather="printer"></i>
                Print Receipt
            </button>
        `;

        this.shadowRoot.getElementById('print-btn').addEventListener('click', () => {
            window.print();
        });

        // Initialize feather icons
        if (window.feather) {
            window.feather.replace();
        }
    }
}

customElements.define('print-button', PrintButton);
