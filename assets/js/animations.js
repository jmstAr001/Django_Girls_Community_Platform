(() => {
    const body = document.body;
    const loader = document.querySelector('.page-loader');

    body.classList.add('motion-ready');
    loader?.setAttribute('aria-hidden', 'false');

    const hideLoader = () => {
        if (!loader || loader.classList.contains('is-hidden')) return;
        loader.classList.add('is-hidden');
        loader.setAttribute('aria-hidden', 'true');
    };

    if (document.readyState === 'complete') {
        window.setTimeout(hideLoader, 250);
    } else {
        window.addEventListener('load', () => window.setTimeout(hideLoader, 250), { once: true });
        window.setTimeout(hideLoader, 3500);
    }

    const revealItems = document.querySelectorAll(
        'main > section, main > .panel, main > .page-heading, main > .alert, .feature-card, .resource-card, .event-card, .discussion-card, .member-card, .stat'
    );

    if (!('IntersectionObserver' in window)) {
        revealItems.forEach((item) => item.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-visible');
            currentObserver.unobserve(entry.target);
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -35px 0px' });

    revealItems.forEach((item, index) => {
        item.classList.add('reveal');
        item.style.setProperty('--reveal-delay', `${(index % 6) * 55}ms`);
        observer.observe(item);
    });
})();
