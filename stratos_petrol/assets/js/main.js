// Main JS for STRATOS

console.log('STRATOS System Loaded');

// 1. Create Star Field Animation
document.addEventListener('DOMContentLoaded', () => {
    const starContainer = document.createElement('div');
    starContainer.className = 'stars';
    document.body.appendChild(starContainer);

    // Create 100 stars
    for (let i = 0; i < 100; i++) {
        const star = document.createElement('div');
        star.className = 'star';
        
        // Random Position
        const xy = getRandomPosition();
        star.style.top = xy[0] + 'px';
        star.style.left = xy[1] + 'px';
        
        // Random Size
        const size = Math.random() * 3;
        star.style.width = size + 'px';
        star.style.height = size + 'px';
        
        // Random Animation Duration
        const duration = 2 + Math.random() * 3;
        star.style.setProperty('--duration', duration + 's');
        
        // Random Opacity
        const opacity = 0.3 + Math.random() * 0.7;
        star.style.setProperty('--opacity', opacity);

        starContainer.appendChild(star);
    }
});

function getRandomPosition() {
    const y = window.innerWidth;
    const x = window.innerHeight;
    const randomX = Math.floor(Math.random() * x);
    const randomY = Math.floor(Math.random() * y);
    return [randomX, randomY];
}

// 2. Global Password Toggle Functionality
// Finds ALL buttons with id starting with 'toggle' and hooks them to previous input
document.addEventListener('click', function(e) {
    if (e.target.closest('.toggle-password-btn')) {
        const btn = e.target.closest('.toggle-password-btn');
        const input = btn.previousElementSibling;
        
        if (input && input.tagName === 'INPUT') {
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            
            const icon = btn.querySelector('i');
            icon.classList.toggle('bi-eye');
            icon.classList.toggle('bi-eye-slash');
        }
    }
});
