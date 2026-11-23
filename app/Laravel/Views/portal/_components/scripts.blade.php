<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
</script>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('collapsed');
        document.getElementById('mainContent').classList.toggle('expanded');
    }
</script>

<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>

<script>
    (function() {
        var root = document.documentElement;
        var KEY = 'backoffice.sidebar.collapsed';
        var desktop = window.matchMedia('(min-width: 992px)');
        var toggleBtn = document.getElementById('sidebarToggle');
        var collapseBtn = document.getElementById('sidebarCollapseBtn');
        var backdrop = document.getElementById('sidebarBackdrop');
        var sidebar = document.getElementById('sidebar');
        var tips = [];

        function syncTooltips() {
            tips.forEach(function(t) {
                t.dispose();
            });
            tips = [];
            if (!window.bootstrap || !desktop.matches || !root.classList.contains('sidebar-collapsed')) return;
            sidebar.querySelectorAll('[data-label]').forEach(function(el) {
                tips.push(new bootstrap.Tooltip(el, {
                    title: el.getAttribute('data-label'),
                    placement: 'right',
                    trigger: 'hover'
                }));
            });
        }

        function syncAria() {
            if (!toggleBtn) return;
            var expanded = desktop.matches ?
                !root.classList.contains('sidebar-collapsed') :
                root.classList.contains('sidebar-open');
            toggleBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        }

        function toggleSidebar() {
            if (desktop.matches) {
                var collapsed = root.classList.toggle('sidebar-collapsed');
                try {
                    localStorage.setItem(KEY, collapsed ? '1' : '0');
                } catch (e) {}
                syncTooltips();
            } else {
                root.classList.toggle('sidebar-open');
            }
            syncAria();
        }

        function closeMobile() {
            root.classList.remove('sidebar-open');
            syncAria();
        }

        window.toggleSidebar = toggleSidebar;

        if (toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
        if (collapseBtn) collapseBtn.addEventListener('click', toggleSidebar);
        if (backdrop) backdrop.addEventListener('click', closeMobile);

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeMobile();
        });

        sidebar.addEventListener('click', function(e) {
            if (!desktop.matches && e.target.closest('a.nav-link')) closeMobile();
        });

        var onChange = function() {
            root.classList.remove('sidebar-open');
            syncTooltips();
            syncAria();
        };
        if (desktop.addEventListener) desktop.addEventListener('change', onChange);
        else desktop.addListener(onChange);

        syncTooltips();
        syncAria();

        requestAnimationFrame(function() {
            requestAnimationFrame(function() {
                root.classList.remove('no-transition');
            });
        });
    })();
</script>

<script>
    function togglePassword(id, btn) {
        var input = document.getElementById(id);
        if (!input) return;

        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';

        var icon = btn.querySelector('i');
        if (icon) {
            icon.classList.toggle('bi-eye', !show);
            icon.classList.toggle('bi-eye-slash', show);
        }
    }();
</script>
