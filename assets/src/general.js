/*==========   Site Header & Sidebar   ==========*/
document.addEventListener('DOMContentLoaded', function () {
    var header = document.getElementById('site-header');
    var sidebar = document.getElementById('site-sidebar');
    if (!header || !sidebar) return;

    var overlay = document.querySelector('.site-sidebar__overlay');
    var trigger = header.querySelector('.site-header__dots');

    // Shadow on scroll
    function onScroll() {
        header.classList.toggle('is-scrolled', window.scrollY > 10);
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // Open / close sidebar
    function setSidebar(open) {
        sidebar.classList.toggle('is-open', open);
        overlay.classList.toggle('is-open', open);
        document.body.classList.toggle('sidebar-open', open);
        sidebar.setAttribute('aria-hidden', open ? 'false' : 'true');
        trigger.setAttribute('aria-expanded', open ? 'true' : 'false');

        if (open) {
            sidebar.querySelector('.site-sidebar__close').focus();
        } else {
            trigger.focus();
        }
    }

    trigger.addEventListener('click', function () {
        setSidebar(!sidebar.classList.contains('is-open'));
    });

    document.querySelectorAll('[data-sidebar-close]').forEach(function (el) {
        el.addEventListener('click', function () {
            setSidebar(false);
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && sidebar.classList.contains('is-open')) {
            setSidebar(false);
        }
    });

    // Header menu dropdowns open on tap on mobile (hover is used on desktop)
    var mobileNav = window.matchMedia('(max-width: 991px)');
    var dropdownItems = header.querySelectorAll('.site-nav__item.has-dropdown');

    function closeDropdowns(except) {
        dropdownItems.forEach(function (item) {
            if (item !== except) item.classList.remove('is-open');
        });
    }

    dropdownItems.forEach(function (item) {
        item.querySelector('.site-nav__link').addEventListener('click', function (e) {
            if (!mobileNav.matches) return;
            e.preventDefault();
            closeDropdowns(item);
            item.classList.toggle('is-open');
        });
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.site-nav__item.has-dropdown')) closeDropdowns();
    });

    mobileNav.addEventListener('change', function () {
        closeDropdowns();
    });

    // Submenu toggles inside sidebar
    sidebar.querySelectorAll('.sidebar-nav__toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var expanded = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
        });
    });
});
