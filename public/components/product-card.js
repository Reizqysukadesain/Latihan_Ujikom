class ProductCard extends HTMLElement {
    connectedCallback() {
        const img = this.getAttribute('img') || 'http://static.photos/red/640x360/1';
        const title = this.getAttribute('title') || 'Product Title';
        const description = this.getAttribute('description') || 'Product description';
        const price = this.getAttribute('price') || '$0.00';
        
        this.attachShadow({ mode: 'open' });
        this.shadowRoot.innerHTML = `
            <style>
                .product-card {
                    background: white;
                    border-radius: 0.5rem;
                    overflow: hidden;
                    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                    transition: transform 0.3s ease, box-shadow 0.3s ease;
                }
                .product-card:hover {
                    transform: translateY(-5px);
                    box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
                }
                .product-image {
                    width: 100%;
                    height: 200px;
                    object-fit: cover;
                }
                .product-content {
                    padding: 1.5rem;
                }
                .product-title {
                    font-size: 1.25rem;
                    font-weight: 600;
                    margin-bottom: 0.5rem;
                    color: #0F172A;
                }
                .product-description {
                    color: #64748B;
                    margin-bottom: 1rem;
                    font-size: 0.875rem;
                }
                .product-footer {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                }
                .product-price {
                    font-weight: 700;
                    color: #800020;
                    font-size: 1.25rem;
                }
                .add-to-cart {
                    background-color: #800020;
                    color: white;
                    border: none;
                    padding: 0.5rem 1rem;
                    border-radius: 0.25rem;
                    cursor: pointer;
                    transition: background-color 0.3s;
                }
                .add-to-cart:hover {
                    background-color: #600018;
                }
            </style>
            <div class="product-card">
                <img src="${img}" alt="${title}" class="product-image">
                <div class="product-content">
                    <h3 class="product-title">${title}</h3>
                    <p class="product-description">${description}</p>
                    <div class="product-footer">
                        <span class="product-price">${price}</span>
                        <button class="add-to-cart">Add to Cart</button>
                    </div>
                </div>
            </div>
        `;
        
        // Add event listener for the button
        this.shadowRoot.querySelector('.add-to-cart').addEventListener('click', () => {
            const event = new CustomEvent('add-to-cart', {
                detail: {
                    title: title,
                    price: price,
                    img: img
                },
                bubbles: true,
                composed: true
            });
            this.dispatchEvent(event);
        });
    }
}

customElements.define('product-card', ProductCard);