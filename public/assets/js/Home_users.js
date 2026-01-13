
const menuState = {
    profile: false,
    search: false,
    sidebar: false
  };

  const elements = {
    profile: {
      btn: document.getElementById('profileBtn'),
      menu: document.getElementById('profileMenu')
    },
    search: {
      btn: document.getElementById('searchMenuBtn'),
      menu: document.getElementById('searchMenu')
    },
    sidebar: {
      btn: document.getElementById('menuToggle'),
      menu: document.getElementById('sidebar'),
      overlay: document.getElementById('overlay')
    }
  };


  function closeMenu(menuType) {
    menuState[menuType] = false;
    if (menuType === 'sidebar') {
      elements.sidebar.menu.classList.remove('open');
      elements.sidebar.overlay.classList.remove('active');
    } else {
      elements[menuType].menu.classList.remove('active');
    }
  }


  function toggleProfileMenu() {
    if (menuState.sidebar) {
      menuState.profile = !menuState.profile;
      elements.profile.menu.classList.toggle('active', menuState.profile);
    } else {
      closeMenu('search');
      menuState.profile = !menuState.profile;
      elements.profile.menu.classList.toggle('active', menuState.profile);
    }
  }

  function toggleSearchMenu() {
    closeMenu('profile');
    menuState.search = !menuState.search;
    elements.search.menu.classList.toggle('active', menuState.search);
  }

  function toggleSidebar() {
    closeMenu('profile');
    menuState.sidebar = !menuState.sidebar;
    elements.sidebar.menu.classList.toggle('open', menuState.sidebar);
    elements.sidebar.overlay.classList.toggle('active', menuState.sidebar);
  }


  elements.profile.btn.addEventListener('click', (e) => {
    e.stopPropagation();
    toggleProfileMenu();
  });

  elements.search.btn.addEventListener('click', (e) => {
    e.stopPropagation();
    toggleSearchMenu();
  });

  elements.sidebar.btn.addEventListener('click', (e) => {
    e.stopPropagation();
    toggleSidebar();
  });


  document.addEventListener('click', (e) => {
    if (!e.target.closest('.profile-menu, .profile-btn, .search-menu, .search-menu-btn, .sidebar, .menu-toggle')) {
      closeMenu('profile');
      closeMenu('search');
    }
  });


  elements.sidebar.overlay.addEventListener('click', () => {
    closeMenu('sidebar');
    closeMenu('profile');
  });

  document.addEventListener('DOMContentLoaded', () => {
    elements.profile.menu.style.zIndex = '1002';
    elements.search.menu.style.zIndex = '1001';
    elements.sidebar.menu.style.zIndex = '1000';
    elements.sidebar.overlay.style.zIndex = '999';
  });
