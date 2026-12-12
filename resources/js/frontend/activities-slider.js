const slider = document.querySelector('[data-activities]');
const controls = slider?.querySelector('[data-activity-controls]');

if (controls) {
    const track = slider.querySelector('.activities-slider__track');
    const slides = [...track.children];
    const dots = [...controls.querySelectorAll('[data-activity-dot]')];
    let active = 0;
    let target = null;
    let autoplay = slides.length > 3;
    let timer;
    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');

    function update() {
        const bounds = track.getBoundingClientRect();
        const center = bounds.left + bounds.width / 2;
        let distance = Infinity;
        slides.forEach((slide, index) => {
            const rect = slide.getBoundingClientRect();
            const offset = Math.abs(rect.left + rect.width / 2 - center);
            if (offset < distance) {
                active = index;
                distance = offset;
            }
        });
        dots.forEach((dot, index) => {
            if (index === active) dot.setAttribute('aria-current', 'true');
            else dot.removeAttribute('aria-current');
            slides[index].classList.toggle('is-active', index === active);
        });
    }

    function go(index, behavior = 'auto') {
        target = (index + slides.length) % slides.length;
        const bounds = track.getBoundingClientRect();
        const rect = slides[target].getBoundingClientRect();
        track.scrollBy({ left: rect.left + rect.width / 2 - bounds.left - bounds.width / 2, behavior });
    }

    function schedule() {
        clearTimeout(timer);
        if (!autoplay || reducedMotion.matches || document.hidden || slider.matches(':hover, :focus-within')) return;
        timer = setTimeout(() => {
            go(active + 1);
            schedule();
        }, 6000);
    }

    function stopAutoplay() {
        autoplay = false;
        clearTimeout(timer);
    }

    dots.forEach((dot, index) => dot.addEventListener('click', () => {
        stopAutoplay();
        go(index);
    }));

    slider.addEventListener('pointerenter', schedule);
    slider.addEventListener('pointerleave', schedule);
    slider.addEventListener('focusin', stopAutoplay);
    track.addEventListener('pointerdown', stopAutoplay);
    track.addEventListener('wheel', event => {
        if (event.deltaX || event.shiftKey) stopAutoplay();
    }, { passive: true });
    document.addEventListener('visibilitychange', schedule);
    reducedMotion.addEventListener('change', schedule);

    slider.addEventListener('keydown', event => {
        if (!track.contains(event.target) && !controls.contains(event.target)) return;
        if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
        const rtl = getComputedStyle(track).direction === 'rtl';
        const step = (event.key === 'ArrowRight') !== rtl ? 1 : -1;
        event.preventDefault();
        go(event.key === 'Home' ? 0 : event.key === 'End' ? slides.length - 1 : (target ?? active) + step);
        if (track.contains(event.target) && event.target !== track) track.focus({ preventScroll: true });
    });

    track.addEventListener('scroll', update, { passive: true });
    track.addEventListener('scrollend', () => { target = null; });
    new ResizeObserver(update).observe(track);
    track.tabIndex = 0;
    controls.hidden = false;
    go(Math.floor((slides.length - 1) / 2), 'instant');
    target = null;
    update();
    schedule();
}
