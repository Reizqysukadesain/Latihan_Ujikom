class ContactHeader extends HTMLElement {
  connectedCallback() {
    this.attachShadow({ mode: 'open' });
    this.shadowRoot.innerHTML = `
      <style>
        :host {
          display: block;
          width: 100%;
        }
        .header-container {
          background-color: white;
          padding: 1.5rem 0;
          border-bottom: 1px solid #e5e7eb;
        }
        .header-title {
          font-size: 1.875rem;
          line-height: 2.25rem;
          font-weight: 700;
          text-align: center;
          color: #111827;
          margin: 0;
        }
      </style>
      <div class="header-container">
        <h1 class="header-title">Contact Us</h1>
      </div>
    `;
  }
}

customElements.define('contact-header', ContactHeader);