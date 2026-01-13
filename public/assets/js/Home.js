
const menuState = {
    search: false,
    sidebar: false
  };

  const elements = {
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
  function toggleSearchMenu() {
    menuState.search = !menuState.search;
    elements.search.menu.classList.toggle('active', menuState.search);
  }

  function toggleSidebar() {
    menuState.sidebar = !menuState.sidebar;
    elements.sidebar.menu.classList.toggle('open', menuState.sidebar);
    elements.sidebar.overlay.classList.toggle('active', menuState.sidebar);
  }

  elements.search.btn.addEventListener('click', (e) => {
    e.stopPropagation();
    toggleSearchMenu();
  });

  elements.sidebar.btn.addEventListener('click', (e) => {
    e.stopPropagation();
    toggleSidebar();
  });


  document.addEventListener('click', (e) => {
    if (!e.target.closest(' .search-menu, .search-menu-btn, .sidebar, .menu-toggle')) {
      closeMenu('search');
    }
  });


  elements.sidebar.overlay.addEventListener('click', () => {
    closeMenu('sidebar');
  });

  document.addEventListener('DOMContentLoaded', () => {
    elements.search.menu.style.zIndex = '1001';
    elements.sidebar.menu.style.zIndex = '1000';
    elements.sidebar.overlay.style.zIndex = '999';
  });
