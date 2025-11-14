class CustomNavbar extends HTMLElement {
    connectedCallback() {
        this.attachShadow({ mode: 'open' });
        
        const logoutUrl = this.getAttribute('logout-url') || '#';
        const contactUrl = this.getAttribute('contact-url') || '#';
        const userRole = this.getAttribute('user-role') || '';
        const userName = this.getAttribute('user-name') || '';

        // Tampilkan menu Dashboard hanya untuk admin & seller
        let dashboardLi = '';
        if (userRole === 'admin' || userRole === 'seller') {
            dashboardLi = `<li><a href="/dashboard"><i data-feather="home"></i> Dashboard</a></li>`;
        }

        this.shadowRoot.innerHTML = `
            <style>
                nav {
                color: white;
                    background-color: #0F172A;
                    padding: 1rem 2rem;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    position: relative;
                    z-index: 50;
                }
                .logo {
                    color: white;
                    font-weight: bold;
                    font-size: 1.5rem;
                    display: flex;
                    align-items: center;
                }
                .logo span {
                    color: #800020;
                }
                .nav-links {
                    display: flex;
                    gap: 2rem;
                    list-style: none;
                    margin: 0;
                    padding: 0;
                }
                .nav-links a {
                    color: white;
                    text-decoration: none;
                    font-weight: 500;
                    transition: color 0.3s;
                    display: flex;
                    align-items: center;
                    gap: 0.5rem;
                }
                .nav-links a:hover {
                    color: #800020;
                }
                .cart-icon {
                    position: relative;
                }
                .cart-count {
                    position: absolute;
                    top: -8px;
                    right: -8px;
                    background-color: #800020;
                    color: white;
                    border-radius: 50%;
                    width: 20px;
                    height: 20px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 0.75rem;
                }
                .mobile-menu-button {
                    display: none;
                }
                @media (max-width: 768px) {
                    .nav-links {
                        display: none;
                    }
                    .mobile-menu-button {
                        display: block;
                    }
                    .mobile-menu {
                        position: absolute;
                        top: 100%;
                        left: 0;
                        right: 0;
                        background-color: #0F172A;
                        padding: 1rem;
                        display: flex;
                        flex-direction: column;
                        gap: 1rem;
                    }
                }
            </style>

            <nav>
           

                <div class="logo">
                 
                    <span>Lev</span>Item
                    
                   
                </div>
                
                
                <button class="mobile-menu-button text-white md:hidden">
                    <i data-feather="menu"></i>
                </button>
                
                <ul class="nav-links hidden md:flex">
                <li>
               <div class="user-info text-white font-bold">
                 ${userName} | ${userRole}
                 </div>
                 </li>

                    ${dashboardLi}
                    
                    <li><a href="${contactUrl}" id="contact-link"><i data-feather="contact"></i> Contact</a></li>
                    <li><a href="${logoutUrl}" id="logout-link"><i data-feather="log-out"></i> Logout</a></li>
                    <li>
                        <a href="/cart.html" class="cart-icon">
                            <i data-feather="shopping-cart"></i>
                            <span class="cart-count">0</span>
                        </a>
                    </li>
                </ul>
            </nav>
        `;

        // Render feather icons setelah DOM dibuat
        if (window.feather) window.feather.replace();
    }
}

customElements.define('custom-navbar', CustomNavbar);
