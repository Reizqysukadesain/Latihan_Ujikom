document.addEventListener('DOMContentLoaded', function() {
    // Add blood splatter effect on form interaction
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.querySelector('svg').classList.add('animate-pulse');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.querySelector('svg').classList.remove('animate-pulse');
        });
    });
    
    // Form submission with bloody effect
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Create blood splatter effect
        const blood = document.createElement('div');
        blood.className = 'absolute w-4 h-4 bg-red-800 rounded-full opacity-80';
        blood.style.left = `${Math.random() * 100}%`;
        blood.style.top = `${Math.random() * 100}%`;
        document.body.appendChild(blood);
        
        // Remove after animation
        setTimeout(() => {
            blood.remove();
        }, 3000);
    });
});