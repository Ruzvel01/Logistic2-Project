// SIDEBAR TOGGLE
let sidebarOpen = false;
const sidebar = document.getElementById('sidebar');

function openSidebar() {
  if (!sidebarOpen) {
    sidebar.classList.add('sidebar-responsive');
    sidebarOpen = true;
  }
}

function closeSidebar() {
  if (sidebarOpen) {
    sidebar.classList.remove('sidebar-responsive');
    sidebarOpen = false;
  }
}

document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
    toggle.addEventListener('click', e => {
        e.preventDefault();
        const submenu = toggle.parentElement.querySelector('.sidebar-submenu');

        toggle.classList.toggle('active');
        if (submenu) {
            submenu.style.display =
                submenu.style.display === 'block' ? 'none' : 'block';
        }

        // ✅ realtime breadcrumb for MANAGEMENT / SETTINGS
        const breadcrumb = document.getElementById('breadcrumb');
        if (breadcrumb) {
            breadcrumb.innerHTML = `
                <span>Dashboard</span>
                <span>${toggle.textContent.trim()}</span>
            `;
        }
    });
});



document.addEventListener("DOMContentLoaded", () => {
    const currentUrl = window.location.href;

    document.querySelectorAll('.sidebar-submenu a').forEach(link => {
        if (currentUrl.includes(link.getAttribute('href'))) {

            const submenu = link.closest('.sidebar-submenu');
            const toggle = submenu.previousElementSibling;

            // open submenu
            submenu.style.display = 'block';

            // rotate arrow
            toggle.classList.add('active');

            // optional active style
            link.classList.add('active');
        }
    });
});

document.addEventListener("DOMContentLoaded", () => {
    const currentUrl = window.location.href;

    // Update page header and active links
    document.querySelectorAll('.sidebar-list a, .sidebar-submenu a').forEach(link => {
        const href = link.getAttribute('href');

        if (currentUrl.includes(href)) {
            link.classList.add('active');

            // Open parent submenu if exists
            const submenu = link.closest('.sidebar-submenu');
            if (submenu) {
                submenu.style.display = 'block';
                const parentToggle = submenu.previousElementSibling;
                parentToggle.classList.add('active');
            }

            // Update page header
            const pageTitle = document.getElementById('pageTitle');
            const pageSubtitle = document.getElementById('pageSubtitle');

            if (pageTitle && pageSubtitle) {
                const title = link.dataset.title || link.textContent.trim();
                const subtitle = link.dataset.subtitle || `Manage ${title.toLowerCase()}`;

                pageTitle.textContent = title;
                pageSubtitle.textContent = subtitle;
            }
        }
    });
});




function initMap(id) {
    const map = new google.maps.Map(document.getElementById('map'+id), {
        zoom: 10,
        center: { lat: 14.5995, lng: 120.9842 }
    });

    const directionsService = new google.maps.DirectionsService();
    const directionsRenderer = new google.maps.DirectionsRenderer();
    directionsRenderer.setMap(map);

    // call directionsService.route(...)
}


  const loader = document.getElementById('page-loader');

    // Hide loader when page fully loads
    window.addEventListener('load', () => {
        if (loader) {
            loader.style.opacity = '0';
            setTimeout(() => {
                loader.style.display = 'none';
                loader.style.opacity = '1';
            }, 300);
        }
    });

    // Show loader ONLY for real navigation
    document.addEventListener('click', e => {
        const link = e.target.closest('a');

        if (!link) return;

        // ❌ ignore dropdown & fake links
        if (
            link.getAttribute('href') === '#' ||
            link.classList.contains('dropdown-toggle') ||
            link.hasAttribute('download') ||
            link.hasAttribute('target')
        ) {
            return;
        }

        // ✅ real page navigation
        loader.style.display = 'flex';
    });

    // Show loader on form submit
    document.addEventListener('submit', () => {
        loader.style.display = 'flex';
    });