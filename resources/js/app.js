import './bootstrap';

document.documentElement.classList.add('js');

const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

document.addEventListener('DOMContentLoaded', () => {
    // Stagger children of reveal groups (capped so long lists don't drag)
    document.querySelectorAll('[data-reveal-group]').forEach((group) => {
        Array.from(group.children).forEach((child, i) => {
            child.classList.add('reveal');
            child.style.setProperty('--reveal-delay', `${Math.min(i, 5) * 80}ms`);
        });
    });

    const targets = document.querySelectorAll('.reveal');
    if (reduced || !('IntersectionObserver' in window)) {
        targets.forEach((el) => el.classList.add('is-visible'));
    } else {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
        targets.forEach((el) => io.observe(el));
    }

    // Count-up for numeric stats (runs once, when visible)
    document.querySelectorAll('[data-count]').forEach((el) => {
        const end = parseInt(el.dataset.count, 10);
        if (Number.isNaN(end) || reduced || !('IntersectionObserver' in window)) return;
        const suffix = el.dataset.suffix || '';
        el.textContent = '0' + suffix;
        const obs = new IntersectionObserver((entries) => {
            if (!entries[0].isIntersecting) return;
            obs.disconnect();
            const start = performance.now();
            const dur = 1100;
            const tick = (now) => {
                const p = Math.min((now - start) / dur, 1);
                const eased = 1 - Math.pow(1 - p, 4);
                el.textContent = Math.round(end * eased) + suffix;
                if (p < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        }, { threshold: 0.6 });
        obs.observe(el);
    });

    // Scroll progress, nav depth, back-to-top
    const bar = document.getElementById('scroll-progress');
    const nav = document.querySelector('nav.sticky');
    const topBtn = document.getElementById('back-to-top');
    const hero = document.querySelector('[data-hero-bg]');
    let ticking = false;

    const update = () => {
        const y = window.scrollY;
        const max = document.documentElement.scrollHeight - window.innerHeight;
        if (bar) bar.style.transform = `scaleX(${max > 0 ? Math.min(y / max, 1) : 0})`;
        if (nav) nav.classList.toggle('nav-scrolled', y > 8);
        if (topBtn) topBtn.classList.toggle('is-shown', y > 600);
        if (hero && !reduced && window.innerWidth >= 768 && y < 900) {
            hero.style.backgroundPositionY = `calc(50% + ${Math.round(y * 0.15)}px)`;
        }
        ticking = false;
    };
    window.addEventListener('scroll', () => {
        if (!ticking) { ticking = true; requestAnimationFrame(update); }
    }, { passive: true });
    update();

    if (topBtn) {
        topBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
        });
    }

    // Copy citation with visible confirmation
    document.querySelectorAll('[data-copy]').forEach((btn) => {
        const label = btn.textContent;
        btn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(btn.dataset.copy);
                btn.textContent = 'Copied!';
            } catch (e) {
                btn.textContent = 'Press Ctrl/Cmd+C to copy';
            }
            setTimeout(() => { btn.textContent = label; }, 1800);
        });
    });
});
