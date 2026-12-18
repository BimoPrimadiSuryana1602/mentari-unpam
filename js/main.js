document.addEventListener('DOMContentLoaded', () => {
    const currentLocation = location.pathname.split("/").slice(-1)[0];
    const menuItems = document.querySelectorAll('.nav-item a');
    
    menuItems.forEach(item => {
        if (item.getAttribute('href') === currentLocation) {
            item.classList.add('active');
        }
    });
});