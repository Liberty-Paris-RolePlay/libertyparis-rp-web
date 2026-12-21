(() => {
    const picker = document.querySelector('[data-lp-picker]');
    if (!picker) return;

    const root = document.documentElement;
    const hero = document.querySelector('.home-header, .lp-hero');
    const choices = { auto: 'Automatique', classic: 'Classique', christmas: 'Noël', halloween: 'Halloween', spring: 'Cerisiers' };
    const domain = /(^|\.)libertyparis-rp\.fr$/.test(location.hostname) ? '; Domain=libertyparis-rp.fr' : '';

    function read(key) {
        return document.cookie.split('; ').find(item => item.startsWith(key + '='))?.split('=')[1];
    }

    function save(key, value) {
        document.cookie = key + '=' + value + '; Path=/; Max-Age=31536000; SameSite=Lax' + domain
            + (location.protocol === 'https:' ? '; Secure' : '');
    }

    function calendar() {
        const month = Number(new Intl.DateTimeFormat('fr-FR', { timeZone: 'Europe/Paris', month: 'numeric' }).format());
        return { 3: 'spring', 4: 'spring', 10: 'halloween', 12: 'christmas' }[month] || 'classic';
    }

    const icons = { auto: 'calendar3', classic: 'palette', christmas: 'snow', halloween: 'moon-stars', spring: 'flower1' };
    picker.innerHTML = '<button type="button" class="lp-trigger" aria-expanded="false" aria-controls="lp-options">'
        + '<i class="bi bi-palette" aria-hidden="true"></i><span></span><i class="bi bi-chevron-down" aria-hidden="true"></i></button>'
        + '<div id="lp-options" role="group" aria-label="Ambiance du site" hidden></div>';
    const trigger = picker.querySelector('.lp-trigger');
    const panel = picker.querySelector('#lp-options');
    for (const [value, label] of Object.entries(choices)) {
        const option = document.createElement('button');
        option.type = 'button';
        option.value = value;
        option.innerHTML = '<i aria-hidden="true" class="bi bi-' + icons[value] + '"></i>' + label
            + '<i aria-hidden="true" class="bi bi-check-lg"></i>';
        option.onclick = () => {
            save('lp_season', value);
            apply(value);
            showOptions(false);
            trigger.focus();
        };
        panel.append(option);
    }

    function showOptions(open) {
        panel.hidden = !open;
        trigger.setAttribute('aria-expanded', String(open));
        if (open) {
            const rect = panel.getBoundingClientRect();
            const offset = Math.max(8 - rect.left, Math.min(0, root.clientWidth - 8 - rect.right));
            panel.style.translate = offset + 'px';
            panel.querySelector('[aria-pressed="true"]').focus({ preventScroll: true });
        } else {
            panel.style.translate = '';
        }
    }

    trigger.onclick = () => showOptions(panel.hidden);
    picker.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !panel.hidden) {
            showOptions(false);
            trigger.focus();
        } else if (['ArrowDown', 'ArrowUp'].includes(event.key)) {
            event.preventDefault();
            if (panel.hidden || event.target === trigger) return showOptions(true);
            const next = event.key === 'ArrowDown'
                ? event.target.nextElementSibling || panel.firstElementChild
                : event.target.previousElementSibling || panel.lastElementChild;
            next.focus();
        }
    });
    document.addEventListener('click', event => {
        if (!panel.hidden && !picker.contains(event.target)) showOptions(false);
    });
    picker.addEventListener('focusout', event => {
        if (event.relatedTarget && !picker.contains(event.relatedTarget)) showOptions(false);
    });
    window.addEventListener('resize', () => showOptions(false));

    // The ribbons tile at a fixed width so the ornaments keep their proportions.
    function ribbon(season) {
        const repeat = (count, draw) => Array.from({ length: count }, (_, i) => draw(i)).join('');
        if (season === 'halloween') {
            const threads = repeat(7, i => '<path transform="rotate(' + i * 15 + ')" d="M0 0H190"/>');
            const rings = repeat(5, i => {
                const r = 30 + i * 33;
                return repeat(6, j => '<path transform="rotate(' + j * 15 + ')" d="M' + r + ' 0 Q'
                    + r * .88 + ' ' + r * .11 + ' ' + r * .966 + ' ' + r * .259 + '"/>');
            });
            return '<svg viewBox="0 0 190 190" fill="none" stroke="currentColor">' + threads + rings + '</svg>';
        }
        const flowers = season === 'spring';
        const ornaments = repeat(10, i => {
            const x = 16 + i * 32;
            const y = 116 * (x / 320) * (1 - x / 320);
            const color = (flowers ? ['#fff0f8', '#ff96c6', '#ffd1e1'] : ['#ffd477', '#fe6868', '#88f4cf', '#fff0bd'])[i % (flowers ? 3 : 4)];
            const bulb = flowers
                ? repeat(5, j => '<ellipse rx="3.5" ry="5" cy="-4" transform="rotate(' + j * 72 + ')"/>')
                    + '<circle r="2.4" fill="#ffcc65"/>'
                : '<path d="M0 0v9" stroke="#79918e" stroke-width="2"/><circle cy="13" r="4.3"/>';
            return '<g transform="translate(' + x + ' ' + y + ')" style="color:' + color + ';animation-delay:-'
                + (i * 1.7 % 4) + 's" fill="currentColor">' + bulb + '</g>';
        });
        return '<svg width="320" height="56" viewBox="0 0 320 56"><path d="M0 0Q160 58 320 0" fill="none" stroke="'
            + (flowers ? '#84545e' : '#417769') + '" stroke-width="2"/>' + ornaments + '</svg>';
    }

    // Only animate while the banner is on screen.
    const visibility = new IntersectionObserver(entries => {
        for (const entry of entries) entry.target.classList.toggle('lp-offscreen', !entry.isIntersecting);
    });
    const resize = new ResizeObserver(entries => {
        for (const { target, contentRect } of entries) {
            const count = Math.ceil(contentRect.width / 320);
            while (target.children.length < count) target.append(target.firstElementChild.cloneNode(true));
            while (target.children.length > Math.max(1, count)) target.lastElementChild.remove();
        }
    });

    function decorate(season) {
        const scene = document.createElement('div');
        scene.className = 'lp-scene';
        scene.setAttribute('aria-hidden', 'true');
        const trim = document.createElement('div');
        trim.className = 'lp-trim';
        const bats = season === 'halloween';
        trim.innerHTML = ribbon(season).repeat(bats ? 2 : 1);
        if (!bats) resize.observe(trim);
        scene.append(trim);
        visibility.observe(scene);
        const count = bats ? 5 : season === 'spring' ? 22 : 42;
        for (let i = 0; i < count; i++) {
            const particle = document.createElement('i');
            const size = bats ? 32 + i * 5 : 3 + i % 6;
            particle.style.cssText = '--size:' + size + 'px;--x:' + (i * 37 % 100) + '%;--y:' + (6 + i * 19 % 28)
                + '%;animation-duration:' + (10 + i * 7 % 13) + 's;animation-delay:-' + (i * 3.73) + 's';
            scene.append(particle);
        }
        hero.prepend(scene);
        const pause = document.createElement('button');
        pause.type = 'button';
        pause.className = 'lp-motion';
        function setPaused(paused) {
            scene.classList.toggle('lp-paused', paused);
            pause.title = paused ? 'Reprendre les animations' : 'Suspendre les animations';
            pause.setAttribute('aria-label', pause.title);
            pause.innerHTML = '<i aria-hidden="true" class="bi bi-' + (paused ? 'play' : 'pause') + '-fill"></i>';
        }
        setPaused(read('lp_motion') === 'off');
        pause.onclick = () => {
            const paused = !scene.classList.contains('lp-paused');
            setPaused(paused);
            save('lp_motion', paused ? 'off' : 'on');
        };
        hero.append(pause);
    }

    function apply(preferred = read('lp_season')) {
        visibility.disconnect();
        resize.disconnect();
        const mode = Object.hasOwn(choices, preferred) ? preferred : 'auto';
        const season = mode === 'auto' ? calendar() : mode;
        const caption = mode === 'auto' ? 'Auto · ' + choices[season] : choices[season];
        trigger.querySelector('span').textContent = caption;
        trigger.setAttribute('aria-label', 'Ambiance du site · ' + caption);
        for (const option of panel.children) option.setAttribute('aria-pressed', String(option.value === mode));
        hero?.querySelectorAll('.lp-scene, .lp-motion').forEach(el => el.remove());
        if (season === 'classic') {
            delete root.dataset.lpSeason;
            return;
        }
        root.dataset.lpSeason = season;
        if (hero) decorate(season);
    }

    window.addEventListener('pageshow', event => { if (event.persisted) apply(); });
    apply();
})();
