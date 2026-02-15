const settingsMenuItems = document.querySelectorAll('.settings-menu-item');
const settingsSections = document.querySelectorAll('.settings-section');

settingsMenuItems.forEach(item => {
  item.addEventListener('click', (e) => {
    const targetSection = item.getAttribute('data-section');

    //if real link allow normal navigation
    if (!targetSection) return;

    e.preventDefault();
    history.pushState(null, '', '#' + targetSection);
    settingsMenuItems.forEach(menuItem => menuItem.classList.remove('active'));
    item.classList.add('active');
    settingsSections.forEach(section => section.classList.remove('active'));
    const section = document.getElementById(targetSection);
    if (section) section.classList.add('active');
  });
});



document.querySelectorAll('.form-switch .form-check-input').forEach(toggle => {
    toggle.addEventListener('change', () => {
        
        const label = toggle.nextElementSibling;
        const originalText = label.innerHTML;
        
        
        toggle.parentElement.style.opacity = '0.6';
        setTimeout(() => {
            toggle.parentElement.style.opacity = '1';
        }, 200);
    });
});

window.addEventListener('load', () => {
  requestAnimationFrame(() => {
    document.querySelector('.settings-content')?.scrollTo(0, 0);
    window.scrollTo(0, 0);
    history.replaceState(null, '', location.pathname + location.search);
  });
});