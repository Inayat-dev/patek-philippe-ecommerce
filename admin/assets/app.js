document.getElementById('toggleSidebar').onclick = ()=> document.getElementById('sidebar').classList.toggle('collapsed');


function setActiveMenu(menuId) {
    // Get all menu items
    const menuItems = document.querySelectorAll('.menu-item');

    // Remove 'active' class from all menu items
    menuItems.forEach(item => item.classList.remove('active'));

    // Add 'active' class to the selected menu item
    const selectedItem = document.getElementById(menuId);
    if (selectedItem) {
      selectedItem.classList.add('active');
    }
  }