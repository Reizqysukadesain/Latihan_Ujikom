class CustomNavbar extends HTMLElement {
  connectedCallback() {
    this.attachShadow({ mode: 'open' });
    this.shadowRoot.innerHTML = `
      <style>
        nav {
          background: linear-gradient(to right, #121212, #8B0000);
          padding: 1rem 2rem;
          display: flex;
          justify-content: space-between;
          align-items: center;
          box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .logo {
          color: white;
          font-weight: bold;
          font-size: 1.5rem;
          display: flex;
          align-items: center;
          gap: 0.5rem;
        }
        .logo-icon {
          color: #FF4444;
        }
        ul {
          display: flex;
          gap: 1.5rem;
          list-style: none;
          margin: 0;
          padding: 0;
        }
        a {
          color: white;
          text-decoration: none;
          font-weight: 500;
          transition: all 0.3s ease;
          display: flex;
          align-items: center;
          gap: 0.25rem;
        }
        a:hover {
          color: #FFAAAA;
          transform: translateY(-1px);
        }
        @media (max-width: 768px) {
          nav {
            flex-direction: column;
            gap: 1rem;
            padding: 1rem;
          }
          ul {
            width: 100%;
            justify-content: space-around;
          }
        }
      </style>
      <nav>
        <a href="/" class="logo">
          <i data-feather="zap" class="logo-icon"></i>
          LevItem
        </a>
        <ul>
          <li><a href="beranda"><i data-feather="home"></i> Home</a></li>
          <li><a href="#"><i data-feather="shopping-cart"></i> Cart</a></li>
          <li><a href="#"><i data-feather="user"></i> Account</a></li>
        </ul>
      </nav>
    `;
  }
}
customElements.define('custom-navbar', CustomNavbar);