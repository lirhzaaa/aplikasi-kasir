document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('content');
    const sidebarCollapse = document.getElementById('sidebarCollapse');
    const sidebarToggleMobile = document.querySelector('.sidebar-toggle-mobile');

    if (sidebarCollapse) {
        sidebarCollapse.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            content.classList.toggle('active');

            if (window.innerWidth <= 768) {
                document.body.classList.toggle('sidebar-open');
            }

            if (window.innerWidth > 768) {
                if (sidebar.classList.contains('active')) {
                    localStorage.setItem('sidebarState', 'collapsed');
                } else {
                    localStorage.setItem('sidebarState', 'expanded');
                }
            }
        });
    }

    if (sidebarToggleMobile) {
        sidebarToggleMobile.addEventListener('click', function() {
            sidebar.classList.remove('active');
            document.body.classList.remove('sidebar-open');
        });
    }

    document.addEventListener('click', function(event) {
        const windowWidth = window.innerWidth;

        if (windowWidth <= 768 &&
            sidebar &&
            sidebar.classList.contains('active') &&
            !sidebar.contains(event.target) &&
            event.target !== sidebarCollapse) {

            sidebar.classList.remove('active');
            document.body.classList.remove('sidebar-open');
        }
    });

    if (window.innerWidth > 768) {
        const savedSidebarState = localStorage.getItem('sidebarState');
        if (savedSidebarState === 'collapsed') {
            sidebar.classList.add('active');
            content.classList.add('active');
        }
    }

    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            document.body.classList.remove('sidebar-open');
        }
    });
});
