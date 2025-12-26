const menuBtn = document.getElementById('menuBtn');
const sidebar = document.getElementById('sidebar');
const sectionsAll = document.querySelectorAll('section');

// Toggle Sidebar
menuBtn.addEventListener('click', () => {
    sidebar.classList.toggle('show');

    // Optional: Ganti icon hamburger jadi silang saat aktif
    const icon = menuBtn.querySelector('i');
    if (sidebar.classList.contains('show')) {
        icon.classList.remove('fa-bars');
        icon.classList.add('fa-times');
    } else {
        icon.classList.remove('fa-times');
        icon.classList.add('fa-bars');
    }
});

// Close sidebar when clicking outside
document.addEventListener('click', (e) => {
    if (!sidebar.contains(e.target) && !menuBtn.contains(e.target)) {
        sidebar.classList.remove('show');
        const icon = menuBtn.querySelector('i');
        icon.classList.remove('fa-times');
        icon.classList.add('fa-bars');
    }
});
