/*
 | Motion for the public website: endless sliders, counting numbers and content that appears on scroll.
 | Everything is visible and usable without this file, and nothing moves for visitors who ask for less motion.
 */
const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const AUTOPLAY_MS = 3000;

function startSlider(track) {
    const slides = [...track.children];

    if (slides.length < 2 || calm) return;

    // Copies after the last slide let the row continue without a visible jump back.
    const loopWidth = () => track.children[slides.length].offsetLeft - slides[0].offsetLeft;
    const addCopies = () => slides.forEach((slide) => {
        const copy = slide.cloneNode(true);
        copy.setAttribute('aria-hidden', 'true');
        copy.querySelectorAll('a, button').forEach((control) => control.setAttribute('tabindex', '-1'));
        track.append(copy);
    });

    addCopies();
    while (track.scrollWidth < loopWidth() + Math.max(track.clientWidth, window.screen.width)) addCopies();

    const rewind = () => {
        if (track.scrollLeft >= loopWidth() - 1) track.scrollLeft -= loopWidth();
    };

    let visible = false;
    let hovered = false;
    let paused = false;

    new IntersectionObserver(([entry]) => { visible = entry.isIntersecting }).observe(track);
    track.addEventListener('pointerenter', () => { hovered = true });
    track.addEventListener('pointerleave', () => { hovered = false });
    track.addEventListener('scrollend', rewind);

    const button = document.querySelector(`[data-slider-pause="${track.id}"]`);
    button?.addEventListener('click', () => {
        paused = ! paused;
        button.textContent = paused ? 'Play slides' : 'Pause slides';
    });
    if (button) button.hidden = false;

    setInterval(() => {
        if (! visible || hovered || paused || document.hidden || track.contains(document.activeElement)) return;

        rewind();
        // Slides can have different widths, so go to the next one instead of moving a fixed distance.
        const left = [...track.children].map((slide) => slide.offsetLeft - slides[0].offsetLeft).find((offset) => offset > track.scrollLeft + 5);
        track.scrollTo({ left, behavior: 'smooth' });
    }, AUTOPLAY_MS);
}

function countUp(element) {
    const target = Number(element.textContent);
    const start = performance.now();

    const step = (now) => {
        const progress = Math.min((now - start) / 1500, 1);
        element.textContent = Math.round(target * (1 - (1 - progress) ** 3));
        if (progress < 1) requestAnimationFrame(step);
    };

    if (target > 0) requestAnimationFrame(step);
}

// Letters slide in one by one. Screen readers get the whole sentence.
function splitHeading(heading) {
    const text = heading.textContent.trim().replace(/\s+/g, ' ');
    const spoken = Object.assign(document.createElement('span'), { className: 'sr-only', textContent: text });
    const shown = document.createElement('span');
    let index = 0;

    shown.setAttribute('aria-hidden', 'true');
    text.split(' ').forEach((word, position) => {
        const wrapper = Object.assign(document.createElement('span'), { className: 'inline-block whitespace-nowrap' });

        [...word].forEach((letter) => {
            const char = Object.assign(document.createElement('span'), { className: 'split-char', textContent: letter });
            char.style.setProperty('--char', index++);
            wrapper.append(char);
        });
        if (position) shown.append(' ');
        shown.append(wrapper);
    });
    heading.replaceChildren(spoken, shown);
}

function onceVisible(elements, action) {
    const observer = new IntersectionObserver((entries) => entries.forEach((entry) => {
        if (! entry.isIntersecting) return;
        observer.unobserve(entry.target);
        action(entry.target);
    }), { rootMargin: '0px 0px -8% 0px' });

    elements.forEach((element) => observer.observe(element));
}

document.querySelectorAll('[data-slider]').forEach(startSlider);

if (! calm) {
    // What is already on screen stays as it is, so nothing disappears after the page has loaded.
    const below = (selector) => [...document.querySelectorAll(selector)].filter((element) => element.getBoundingClientRect().top > window.innerHeight);
    const headings = below('[data-split]');
    const blocks = below('[data-reveal]');

    headings.forEach(splitHeading);
    blocks.forEach((block) => {
        block.classList.add('reveal');
        if (block.dataset.reveal === 'down') block.classList.add('reveal-down');
        block.style.setProperty('--reveal-delay', `${block.dataset.delay ?? 0}ms`);
    });

    onceVisible([...headings, ...blocks], (element) => element.classList.add('is-visible'));
    onceVisible(below('[data-count]'), countUp);
}
