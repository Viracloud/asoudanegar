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
    let timer;
    let animation;

    function schedule() {
        window.clearTimeout(timer);
        animation?.cancel();
        if (!playing || document.hidden || motion.matches) return;

        animation = progress?.animate?.({ transform: ['scaleX(0)', 'scaleX(1)'] }, interval);
        timer = window.setTimeout(() => {
            show(current + 1);
            schedule();
        }, interval);
    }

    function setPlaying(value) {
        playing = value && !motion.matches;
        if (playback) {
            playback.hidden = motion.matches;
            playback.textContent = playing ? playback.dataset.pause : playback.dataset.play;
        }
        schedule();
    }

    function show(index, announce = false) {
        const next = (index + slides.length) % slides.length;
        if (next === current) return;

        const slide = slides[next];
        const template = slide.querySelector('[data-hero-picture]');
        if (template) {
            const picture = template.content.cloneNode(true);
            picture.querySelector('img').loading = 'eager';
            template.replaceWith(picture);
        }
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

    hero.querySelector('[data-hero-previous]').addEventListener('click', () => navigate(current - 1));
    hero.querySelector('[data-hero-next]').addEventListener('click', () => navigate(current + 1));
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
        const destinations = { ArrowLeft: current - direction, ArrowRight: current + direction, Home: 0, End: slides.length - 1 };
        if (!Object.hasOwn(destinations, event.key)) return;

        event.preventDefault();
        navigate(destinations[event.key]);
    });
    document.addEventListener('visibilitychange', schedule);
    motion.addEventListener('change', () => setPlaying(false));

    controls.hidden = false;
    setPlaying(playing && !hero.matches(':hover') && !hero.contains(document.activeElement));
}
