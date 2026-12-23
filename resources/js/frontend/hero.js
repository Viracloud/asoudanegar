const hero = document.querySelector('[data-hero-stage]')?.closest('.hero');

if (hero) {
    const slides = [...hero.querySelectorAll('[data-hero-slide]')];
    const indicators = [...hero.querySelectorAll('[data-hero-indicator]')];
    const controls = hero.querySelector('[data-hero-controls]');
    const progress = hero.querySelector('.hero__progress');
    const announcement = hero.querySelector('[data-hero-announcement]');
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const interval = Number(hero.dataset.interval) * 1000;
    let playing = hero.dataset.autoplay === '1' && !motion.matches;
    let current = 0;
    let request = 0;
    let timer;
    let animation;
    let typingSlide;
    let typingFrame;

    function stopTyping() {
        window.cancelAnimationFrame(typingFrame);
        CSS.highlights?.delete('hero-untyped');
        typingSlide?.classList.remove('is-typing', 'is-typing-description');
        typingSlide = undefined;
    }

    function typeCopy(slide) {
        stopTyping();
        slide.classList.remove('is-copy-complete');
        if (motion.matches || document.hidden || !CSS.highlights || !window.Highlight || !Intl.Segmenter) return;

        const segmenter = new Intl.Segmenter(document.documentElement.lang, { granularity: 'grapheme' });
        const fields = [slide.querySelector('.hero__headline'), slide.querySelector('.hero__description')]
            .filter(Boolean).map((element, index) => {
                const walker = document.createTreeWalker(element, NodeFilter.SHOW_TEXT);
                const boundaries = [];
                while (walker.nextNode()) {
                    const node = walker.currentNode;
                    for (const { index, segment } of segmenter.segment(node.data)) {
                        boundaries.push({ node, offset: index + segment.length });
                    }
                }
                const range = document.createRange();
                range.selectNodeContents(element);
                const duration = Math.min(index === 0 ? 1200 : 2200, boundaries.length * (index === 0 ? 65 : 24));
                return { range, boundaries, duration };
            });

        const highlight = new Highlight(...fields.map(field => field.range));
        CSS.highlights.set('hero-untyped', highlight);
        typingSlide = slide;
        slide.classList.add('is-typing');

        let fieldIndex = 0;
        let started;
        function reveal(now) {
            started ??= now;
            const field = fields[fieldIndex];
            const count = field.duration ? Math.min(field.boundaries.length, Math.floor((now - started) / field.duration * field.boundaries.length) + 1) : 0;
            if (count > 0) {
                const { node, offset } = field.boundaries[count - 1];
                field.range.setStart(node, offset);
            }

            if (count === field.boundaries.length) {
                highlight.delete(field.range);
                fieldIndex++;
                started = undefined;
                if (fieldIndex === fields.length) {
                    stopTyping();
                    slide.classList.add('is-copy-complete');
                    return;
                }
                slide.classList.add('is-typing-description');
            }
            typingFrame = window.requestAnimationFrame(reveal);
        }
        typingFrame = window.requestAnimationFrame(reveal);
    }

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
        slides[current].classList.remove('is-entering', 'is-copy-complete');
        slides[current].inert = true;
        slides[current].setAttribute('aria-hidden', 'true');
        indicators[current].removeAttribute('aria-current');
        slide.hidden = false;
        slide.classList.add('is-entering');
        slide.inert = false;
        slide.removeAttribute('aria-hidden');
        indicators[next].setAttribute('aria-current', 'true');
        current = next;
        typeCopy(slide);

        if (announce) {
            const position = indicators[current].getAttribute('aria-label');
            announcement.textContent = position + '. ' + slide.querySelector('.hero__headline').textContent;
        }
    }

    function navigate(index) {
        show(index, true);
        schedule();
    }

    indicators.forEach((indicator, index) => indicator.addEventListener('click', () => navigate(index)));
    controls?.addEventListener('keydown', event => {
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
    hero.addEventListener('focusin', stopTyping);
    document.addEventListener('keydown', event => {
        if (event.key === 'Tab') stopTyping();
    });
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) stopTyping();
        schedule();
    });
    motion.addEventListener('change', () => {
        stopTyping();
        schedule();
    });

    if (controls) controls.hidden = false;
    typeCopy(slides[0]);
    schedule();
}
