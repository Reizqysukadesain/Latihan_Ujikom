class CustomFooter extends HTMLElement {
  connectedCallback() {
    this.attachShadow({ mode: 'open' });
    this.shadowRoot.innerHTML = `
      <style>
        footer {
          background: linear-gradient(to right, #8B0000, #121212);
          color: rgba(255, 255, 255, 0.8);
          padding: 2rem;
          text-align: center;
          margin-top: 4rem;
          border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        .footer-content {
          max-width: 1200px;
          margin: 0 auto;
          display: grid;
          grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
          gap: 2rem;
          text-align: left;
        }
        .footer-section h3 {
          color: white;
          margin-bottom: 1rem;
          font-size: 1.1rem;
          display: flex;
          align-items: center;
          gap: 0.5rem;
        }
        .footer-section ul {
          list-style: none;
          padding: 0;
          margin: 0;
        }
        .footer-section li {
          margin-bottom: 0.5rem;
        }
        .footer-section a {
          color: rgba(255, 255, 255, 0.7);
          text-decoration: none;
          transition: color 0.3s;
          display: flex;
          align-items: center;
          gap: 0.5rem;
        }
        .footer-section a:hover {
          color: white;
        }
        .copyright {
          margin-top: 2rem;
          padding-top: 1rem;
          border-top: 1px solid rgba(255, 255, 255, 0.1);
          font-size: 0.9rem;
        }
        @media (max-width: 768px) {
          .footer-content {
            grid-template-columns: 1fr;
          }
          .footer-section {
            text-align: center;
          }
          .footer-section h3 {
            justify-content: center;
          }
        }
      </style>
      <footer>
        <div class="footer-content">
          <div class="footer-section">
            <h3><i data-feather="shopping-bag"></i> Shop</h3>
            <ul>
              <li><a href="#"><i data-feather="chevron-right"></i> All Products</a></li>
              <li><a href="#"><i data-feather="chevron-right"></i> New Arrivals</a></li>
              <li><a href="#"><i data-feather="chevron-right"></i> Featured</a></li>
            </ul>
          </div>
          <div class="footer-section">
            <h3><i data-feather="info"></i> Information</h3>
            <ul>
              <li><a href="#"><i data-feather="chevron-right"></i> About Us</a></li>
              <li><a href="#"><i data-feather="chevron-right"></i> Contact</a></li>
              <li><a href="#"><i data-feather="chevron-right"></i> Privacy Policy</a></li>
            </ul>
          </div>
          <div class="footer-section">
            <h3><i data-feather="headphones"></i> Support</h3>
            <ul>
              <li><a href="#"><i data-feather="chevron-right"></i> Help Center</a></li>
              <li><a href="#"><i data-feather="chevron-right"></i> Order Tracking</a></li>
              <li><a href="#"><i data-feather="chevron-right"></i> Returns</a></li>
            </ul>
          </div>
        </div>
        <div class="copyright">
          &copy; ${new Date().getFullYear()} LevItem. All rights reserved.
        </div>
      </footer>
    `;
  }
}
customElements.define('custom-footer', CustomFooter);