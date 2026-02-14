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


// redirect to section based on hash
function activateSection(sectionId) {
    settingsMenuItems.forEach(item => item.classList.remove('active'));
    settingsSections.forEach(sec => sec.classList.remove('active'));

    const menu = document.querySelector(`.settings-menu-item[data-sectionhighlight="${sectionId}"]`);
    const section = document.getElementById(sectionId);

    if (menu) {
        menu.classList.add('active');
    }
    if (section) {
        section.classList.add('active');
    }
    document.querySelector('.settings-content').scrollTop = 0;
}

window.addEventListener('load', () => {
    const hash = window.location.hash.replace('#', '');
    if (hash) {
        activateSection(hash);
    }
});