/* ParaHelp unified hamburger menu controller (consistent across every page) */
document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.ph-nav-toggle');
    const navLinks = document.querySelector('.ph-nav-links');

    if (!toggle || !navLinks) return;

    // Create backdrop overlay if not already present
    let backdrop = document.querySelector('.ph-nav-backdrop');
    if (!backdrop) {
        backdrop = document.createElement('div');
        backdrop.className = 'ph-nav-backdrop';
        backdrop.setAttribute('aria-hidden', 'true');
        document.body.appendChild(backdrop);
    }

    function setMenuOpen(open) {
        navLinks.classList.toggle('open', open);
        backdrop.classList.toggle('open', open);
        toggle.setAttribute('aria-expanded', String(open));
        if (open) {
            const firstLink = navLinks.querySelector('a');
            if (firstLink) firstLink.focus();
        }
    }

    toggle.addEventListener('click', (e) => {
        e.stopPropagation();
        const willOpen = !navLinks.classList.contains('open');
        setMenuOpen(willOpen);
    });

    backdrop.addEventListener('click', () => setMenuOpen(false));

    navLinks.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setMenuOpen(false));
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && navLinks.classList.contains('open')) {
            setMenuOpen(false);
            toggle.focus();
        }
    });
});
