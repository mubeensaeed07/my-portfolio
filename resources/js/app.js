const root = document.documentElement;
const $ = (s) => document.querySelector(s);
const $$ = (s) => [...document.querySelectorAll(s)];
const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
const store = {
    get: () => { try { return localStorage.getItem('side'); } catch { return null; } },
    set: (v) => { try { localStorage.setItem('side', v); } catch { /* private browsing */ } },
};

/* Which side is showing. Sections can force one; the rest follow the visitor's choice. */
let choice = store.get() === 'air' ? 'air' : 'build';
let zone = 'choice';
const paint = () => {
    const mode = zone === 'choice' ? choice : zone;
    root.dataset.mode = mode;
    $$('[data-set]').forEach((b) => b.setAttribute('aria-pressed', b.dataset.set === choice));
};
/* The chosen side also comes first on the page and in the menu. The video section itself
   never moves, so its strip keeps its scroll position. */
const arrange = () => {
    root.dataset.side = choice;
    const social = $('#social');
    if (!social) return;
    const engineer = ['#work', '#experience', '#skills'].map($);
    const links = $('.nav nav');
    const link = links.querySelector('[href$="#social"]');
    if (choice === 'air') {
        social.after(...engineer);
        links.prepend(link);
    } else {
        social.before(...engineer);
        links.querySelector('[href$="#contact"]').before(link);
    }
};
const zones = new IntersectionObserver((entries) => {
    for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        zone = entry.target.dataset.zone;
        paint();
        $$('.nav nav a').forEach((a) => a.toggleAttribute('aria-current', !!entry.target.id && a.hash === `#${entry.target.id}`));
    }
}, { rootMargin: '-50% 0px -50% 0px' });
arrange();
paint();
$$('[data-zone]').forEach((s) => zones.observe(s));
$$('[data-set]').forEach((b) => b.addEventListener('click', () => { choice = b.dataset.set; store.set(choice); arrange(); paint(); }));

/* The hero portrait follows the mouse left and right, and rests when the mouse does. */
const figure = $('#figure');
if (figure && !still) {
    let x = 0, goal = 0, frame = 0;
    const move = () => {
        x += (goal - x) * 0.09;
        if (Math.abs(goal - x) < 0.2) x = goal;
        figure.style.setProperty('--x', `${x.toFixed(1)}px`);
        frame = x === goal ? 0 : requestAnimationFrame(move);
    };
    const aim = (to) => { goal = to; frame ||= requestAnimationFrame(move); };
    $('.hero').addEventListener('pointermove', (e) => {
        if (e.pointerType === 'mouse') aim((e.clientX / innerWidth - 0.5) * innerWidth * 0.12);
    }, { passive: true });
    document.documentElement.addEventListener('pointerleave', () => aim(0));
}

/* Size the name so it spans the screen on either side. */
const name = $('#name');
if (name) {
    const words = [...name.children];
    const fit = () => {
        const stacked = innerWidth <= 800;
        const ghost = name.cloneNode(true);
        ghost.removeAttribute('id');
        ghost.setAttribute('aria-hidden', 'true');
        ghost.style.cssText = 'position:absolute;visibility:hidden;font-size:100px;width:max-content;padding:0';
        document.body.append(ghost);
        const width = (first, last) => {
            [first, last].forEach((w, i) => {
                ghost.children[i].style.cssText = `transition:none;display:inline-block;letter-spacing:.004em;font-variation-settings:'wdth' ${w}`;
            });
            return stacked
                ? Math.max(...[...ghost.children].map((s) => s.getBoundingClientRect().width))
                : ghost.getBoundingClientRect().width;
        };
        const widest = Math.max(width(150, 72), width(72, 111));
        ghost.remove();
        const size = ((root.clientWidth - 32) / widest) * 100;
        name.style.fontSize = `${Math.min(size, innerHeight * (stacked ? 0.16 : 0.34))}px`;
    };
    document.fonts.load("800 20px 'Anybody Variable'").then(fit, fit);
    addEventListener('resize', fit);
    if (!still) words.forEach((w, i) => w.animate(
        [{ transform: 'translateY(110%)' }, { transform: 'none' }],
        { duration: 1100, delay: 120 + i * 110, easing: 'cubic-bezier(.2,.8,.2,1)', fill: 'backwards' },
    ));
}

/* About text lights up word by word as it is scrolled through. */
const abouts = still ? [] : $$('.about-text').map((about) => {
    const words = about.textContent.trim().split(/\s+/).map((t) =>
        Object.assign(document.createElement('span'), { className: 'w', textContent: t }));
    about.replaceChildren(...words.flatMap((w) => [w, ' ']));
    return { about, words };
});

/* Posts turn in 3D around the centre of the strip. */
const reels = $('#reels');
const reelCards = $$('.reel');
const turnReels = () => {
    const middle = innerWidth / 2;
    for (const card of reelCards) {
        const box = card.getBoundingClientRect();
        const off = Math.max(-2.5, Math.min(2.5, (box.left + box.width / 2 - middle) / box.width));
        card.firstElementChild.style.transform = still ? '' :
            `translateZ(${-Math.abs(off) * 70}px) rotateY(${off * -20}deg) rotateZ(${off * 1.5}deg)`;
    }
};
if (reels) {
    const step = () => reelCards[1] ? reelCards[1].offsetLeft - reelCards[0].offsetLeft : 0;
    reels.scrollLeft = step() * Math.floor(reelCards.length / 2);
    reels.addEventListener('scroll', turnReels, { passive: true });

    /* The centre video previews silently. Tapping plays it from the start with sound. */
    const calm = still || navigator.connection?.saveData;
    let inView = false, current = null, settle = 0;
    const quiet = (card) => {
        const video = card.querySelector('video');
        if (!video) return;
        video.pause(); video.muted = true;
        card.classList.remove('loud');
    };
    const pick = () => {
        const card = inView ? reelCards[Math.round(reels.scrollLeft / step())] : null;
        if (card === current) return;
        if (current) quiet(current);
        current = card;
        if (card && !calm) card.querySelector('video')?.play().catch(() => {});
    };
    reels.addEventListener('scroll', () => { clearTimeout(settle); settle = setTimeout(pick, 160); }, { passive: true });
    new IntersectionObserver(([entry]) => { inView = entry.isIntersecting; pick(); }, { threshold: 0.4 }).observe(reels);
    reelCards.forEach((card, i) => card.querySelector('.play')?.addEventListener('click', () => {
        const video = card.querySelector('video');
        if (card.classList.contains('loud')) return quiet(card);
        if (current && current !== card) quiet(current);
        current = card;
        card.classList.add('loud');
        video.muted = false; video.currentTime = 0;
        video.play().catch(() => quiet(card));
        reels.scrollTo({ left: step() * i, behavior: still ? 'auto' : 'smooth' });
    }));
    $$('[data-reel]').forEach((b) => b.addEventListener('click', () => {
        const at = Math.round(reels.scrollLeft / step()) + Number(b.dataset.reel);
        reels.scrollTo({ left: step() * ((at + reelCards.length) % reelCards.length), behavior: still ? 'auto' : 'smooth' });
    }));
    let from = null;
    reels.addEventListener('dragstart', (e) => e.preventDefault());
    reels.addEventListener('pointerdown', (e) => { if (e.pointerType === 'mouse' && e.button === 0) from = { x: e.clientX, left: reels.scrollLeft }; });
    addEventListener('pointermove', (e) => {
        if (!from) return;
        if (Math.abs(e.clientX - from.x) > 5) reels.classList.add('drag');
        reels.scrollLeft = from.left - (e.clientX - from.x);
    });
    const drop = () => {
        if (!from) return;
        from = null;
        if (!reels.classList.contains('drag')) return;
        reels.scrollTo({ left: Math.round(reels.scrollLeft / step()) * step(), behavior: still ? 'auto' : 'smooth' });
        setTimeout(() => reels.classList.remove('drag'), 450);
    };
    addEventListener('pointerup', drop);
    addEventListener('pointercancel', drop);
}

/* One scroll handler, one frame. */
const cards = $$('.card');
let queued = false;
const onScroll = () => {
    queued = false;
    for (const { about, words } of abouts) {
        const box = about.getBoundingClientRect();
        const done = (innerHeight * 0.85 - box.top) / (box.height + innerHeight * 0.3);
        words.forEach((w, i) => { w.style.opacity = done * words.length > i ? 1 : 0.25; });
    }
    if (!still) cards.forEach((card, i) => {
        const after = cards[i + 1];
        if (!after) return;
        const box = card.getBoundingClientRect();
        const covered = Math.max(0, Math.min(1, (box.bottom - after.getBoundingClientRect().top) / box.height));
        card.firstElementChild.style.scale = 1 - covered * 0.06;
    });
};
const queue = () => { if (!queued) { queued = true; requestAnimationFrame(onScroll); } };
addEventListener('scroll', queue, { passive: true });
addEventListener('resize', () => { queue(); turnReels(); });
onScroll();
turnReels();

/* Project screens lean toward the pointer. */
if (!still && matchMedia('(hover: hover)').matches) cards.forEach((card) => {
    const shot = card.querySelector('[data-tilt]');
    card.addEventListener('pointermove', (e) => {
        const box = card.getBoundingClientRect();
        shot.style.setProperty('--ry', `${((e.clientX - box.left) / box.width - 0.5) * 9}deg`);
        shot.style.setProperty('--rx', `${((e.clientY - box.top) / box.height - 0.5) * -9}deg`);
    });
    card.addEventListener('pointerleave', () => { shot.style.removeProperty('--ry'); shot.style.removeProperty('--rx'); });
});

/* Skills keyboard: hover, tap, focus, or type. */
const keys = $$('.key');
const press = (key) => {
    keys.forEach((k) => k.classList.toggle('on', k === key));
    $('#skill-text strong').textContent = key.textContent.trim();
    $('#skill-text span').textContent = key.dataset.use;
};
keys.forEach((key) => {
    key.addEventListener('click', () => press(key));
    key.addEventListener('focus', () => press(key));
    key.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') press(key); });
});
addEventListener('keydown', (e) => {
    if (!keys.length || e.ctrlKey || e.metaKey || e.altKey || e.target.closest('input, textarea') || !/^[a-z]$/i.test(e.key)) return;
    const box = $('.board').getBoundingClientRect();
    if (box.bottom < 0 || box.top > innerHeight) return;
    const matches = keys.filter((k) => k.textContent.trim().toLowerCase().startsWith(e.key.toLowerCase()));
    if (matches.length) press(matches[(matches.findIndex((k) => k.classList.contains('on')) + 1) % matches.length]);
});
