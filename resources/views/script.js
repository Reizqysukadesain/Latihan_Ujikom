// Main application script
document.addEventListener('DOMContentLoaded', () => {
    // Initialize cart counter
    const cartCount = localStorage.getItem('cartCount') || 0;
    document.querySelectorAll('.cart-count').forEach(el => {
        el.textContent = cartCount;
    });

    // Mobile menu toggle
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if(mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Product interaction
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();
            let count = parseInt(localStorage.getItem('cartCount') || 0);
            count++;
            localStorage.setItem('cartCount', count);
            document.querySelectorAll('.cart-count').forEach(el => {
                el.textContent = count;
            });
            
            // Show notification
            const notification = document.createElement('div');
            notification.className = 'fixed bottom-4 right-4 bg-primary text-white px-4 py-2 rounded shadow-lg';
            notification.textContent = 'Item added to cart!';
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        });
    });
});

// Form submission handler
function handleSubscribe(e) {
    e.preventDefault();
    const email = e.target.querySelector('input[type="email"]').value;
    // Here you would typically send to backend
    alert(`Thanks for subscribing with ${email}! You'll hear from us soon.`);
    e.target.reset();
}