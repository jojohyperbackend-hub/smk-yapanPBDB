const menuBtn = document.getElementById('menuBtn');
const sidebar = document.getElementById('sidebar');
const closeBtn = document.getElementById('closeBtn');
const sectionsAll = document.querySelectorAll('section');

menuBtn.addEventListener('click', () => {
    sidebar.classList.add('show');
});

closeBtn.addEventListener('click', () => {
    sidebar.classList.remove('show');
});
