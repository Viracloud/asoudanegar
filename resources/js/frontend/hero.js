const hero = document.querySelector('[data-hero]');

if (hero) {
    const slides = [...hero.querySelectorAll('[data-hero-slide]')];
    const indicators = [...hero.querySelectorAll('[data-hero-indicator]')];
    const controls = hero.querySelector('[data-hero-controls]');
    const playback = hero.querySelector('[data-hero-playback]');
    const progress = hero.querySelector('.hero__progress');
    const announcement = hero.querySelector('[data-hero-announcement]');
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const interval = Number(hero.dataset.interval) * 1000;
    let playing = hero.dataset.autoplay === '1' && !motion.matches;
    let current = 0;
    let request = 0;
    let timer;
    let animation;

    function schedule() {
        window.clearTimeout(timer);
        timer = undefined;
        animation?.cancel();
        if (!playing || document.hidden || motion.matches) return;

        animation = progress?.animate?.({ transform: ['scaleX(0)', 'scaleX(1)'] }, interval);
        const scheduled = window.setTimeout(async () => {
            await show(current + 1, false, scheduled);
            if (timer === scheduled) schedule();
        }, interval);
        timer = scheduled;
    }

    function setPlaying(value) {
        playing = value && !motion.matches;
        if (playback) {
            playback.hidden = motion.matches;
            playback.textContent = playing ? playback.dataset.pause : playback.dataset.play;
        }
        schedule();
    }

    async function show(index, announce = false, playbackTimer = null) {
        const requested = ++request;
        const next = (index + slides.length) % slides.length;
        if (next === current) return;

        const slide = slides[next];
        const template = slide.querySelector('[data-hero-picture]');
        if (template) {
            const picture = template.content.cloneNode(true);
            picture.querySelector('img').loading = 'eager';
            template.replaceWith(picture);
        }
        await slide.querySelector('.hero__picture img').decode().catch(() => {});
        if (requested !== request || (playbackTimer !== null && timer !== playbackTimer)) return;

        slides[current].hidden = true;
        slides[current].classList.remove('is-entering');
        slides[current].inert = true;
        slides[current].setAttribute('aria-hidden', 'true');
        indicators[current].removeAttribute('aria-current');
        slide.hidden = false;
        slide.classList.add('is-entering');
        slide.inert = false;
        slide.removeAttribute('aria-hidden');
        indicators[next].setAttribute('aria-current', 'true');
        current = next;

        if (announce) {
            const position = indicators[current].getAttribute('aria-label');
            announcement.textContent = position + '. ' + slide.querySelector('.hero__headline').textContent;
        }
    }

    function navigate(index) {
        setPlaying(false);
        show(index, true);
    }

    indicators.forEach((indicator, index) => indicator.addEventListener('click', () => navigate(index)));
    playback?.addEventListener('click', () => setPlaying(!playing));
    hero.addEventListener('pointerenter', event => {
        if (event.pointerType !== 'touch') setPlaying(false);
    });
    hero.addEventListener('focusin', event => {
        if (event.target !== playback || playback.matches(':focus-visible')) setPlaying(false);
    });
    controls.addEventListener('keydown', event => {
        const direction = document.documentElement.dir === 'rtl' ? -1 : 1;
        const index = indicators.indexOf(event.target);
        if (index === -1) return;

        const destinations = {
            ArrowLeft: index - direction, ArrowRight: index + direction,
            ArrowUp: index - 1, ArrowDown: index + 1, Home: 0, End: slides.length - 1,
        };
        if (!Object.hasOwn(destinations, event.key)) return;

        event.preventDefault();
        const next = (destinations[event.key] + slides.length) % slides.length;
        indicators[next].focus();
        navigate(next);
    });
    document.addEventListener('visibilitychange', schedule);
    motion.addEventListener('change', () => setPlaying(false));

    controls.hidden = false;
    setPlaying(playing && !hero.matches(':hover') && !hero.contains(document.activeElement));
}
