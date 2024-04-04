const sidebarContainer = document.getElementById('sidebar-container');
const toggleButton = document.getElementById('toggle-sidebar');
const toggleButtonSmall = document.getElementById('toggle-sidebar-small'); // The toggle button for small devices in the search page
const overlay = document.getElementById('overlay');
const dropdownToggle = document.querySelector('[data-collapse-toggle="dropdown-account"]');
const dropdownMenu = document.getElementById('dropdown-account');
const dropdownToggleSmall = document.querySelector('[data-collapse-toggle="dropdown-account-sm"]');
const dropdownMenuSmall = document.getElementById('dropdown-account-sm');

let savedScrollPosition = 0;

function disableScroll() {
  savedScrollPosition = window.scrollY;
  window.onscroll = function () {
    window.scrollTo(0, savedScrollPosition);
  };
}

function enableScroll() {
  window.onscroll = function () {};
}

function toggleSidebar() {
  sidebarContainer.classList.toggle('-translate-x-full');
  overlay.classList.toggle('hidden');

  if (!overlay.classList.contains('hidden')) {
    disableScroll();
  } else {
    enableScroll();
  }
}

function toggleDropdown() {
  dropdownMenu.classList.toggle('hidden');
}

function toggleDropdownSmall() {
  dropdownMenuSmall.classList.toggle('hidden');
}

toggleButton.addEventListener('click', toggleSidebar);
if (toggleButtonSmall !== null) {
  toggleButtonSmall.addEventListener('click', toggleSidebar);
}

overlay.addEventListener('click', toggleSidebar);

if (dropdownToggle !== null) {
  dropdownToggle.addEventListener('click', function(event) {
    event.stopPropagation(); // Prevents the sidebar toggle when clicking the dropdown toggle
    toggleDropdown();
  });
}

if (dropdownToggleSmall !== null) {
  dropdownToggleSmall.addEventListener('click', function(event) {
    event.stopPropagation(); // Prevents the sidebar toggle when clicking the dropdown toggle
    toggleDropdownSmall();
  });
}

document.addEventListener('click', (event) => {
  // Handling clicks outside the sidebar to close it
  if (!sidebarContainer.contains(event.target) && !toggleButton.contains(event.target) && (!toggleButtonSmall || !toggleButtonSmall.contains(event.target)) && !sidebarContainer.classList.contains('-translate-x-full')) {
    toggleSidebar();
  }

  // Handling clicks outside the dropdown to close it
  if (dropdownToggle && !dropdownToggle.contains(event.target) && dropdownMenu && !dropdownMenu.classList.contains('hidden')) {
    toggleDropdown();
  }

  // Handling clicks outside the dropdown to close it
  if (dropdownToggleSmall && !dropdownToggleSmall.contains(event.target) && dropdownMenuSmall && !dropdownMenuSmall.classList.contains('hidden')) {
    toggleDropdownSmall();
  }
});