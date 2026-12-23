document.querySelectorAll('.lp-dashboard').forEach(root => {
    const find = selector => root.querySelector(selector);
    const number = new Intl.NumberFormat(document.documentElement.lang || 'fr', { maximumFractionDigits: 1 });
    const dateFormat = options => new Intl.DateTimeFormat(document.documentElement.lang || 'fr', {
        timeZone: 'Europe/Paris', ...options
    });
    const date = { day: '2-digit', month: '2-digit' };
    const time = { hour: '2-digit', minute: '2-digit' };
    const tooltip = dateFormat({ ...date, ...time });
    let history;
    let chart;
    let days = 1;

    function draw() {
        const { points, end } = history;
        const cutoff = end - days * 86400;
        const data = points.filter(([x]) => x >= cutoff && x <= end).map(([x, y]) => ({ x, y }));
        const canvas = find('canvas');
        chart?.destroy();
        chart = null;
        canvas.hidden = !data.length;
        find('.lp-plot p').hidden = !!data.length;
        const range = find('[data-range]');
        range.textContent = '';
        const shortGap = 25 * 60;
        const maxGap = 65 * 60;
        find('[data-gaps]').hidden = !data.some((point, index) => {
            const gap = index && point.x - data[index - 1].x;
            return gap > shortGap && gap <= maxGap;
        });
        if (!data.length) return;

        // Frame the actual samples, including when collection only just started.
        const first = data[0].x;
        const last = data[data.length - 1].x;
        const start = first === last ? first - 900 : first;
        const stop = first === last ? last + 900 : last;
        const span = stop - start;
        range.textContent = tooltip.formatRange(first * 1000, last * 1000);

        const styles = getComputedStyle(root);
        const dark = root.closest('[data-bs-theme="dark"]');
        const accent = styles.getPropertyValue(dark ? '--bs-primary' : '--bs-primary-text-emphasis').trim();
        const tickColor = styles.color;
        const labels = span <= 86400 ? dateFormat(time) : span < 4 * 86400 ? tooltip : dateFormat(date);
        const gridColor = styles.getPropertyValue('--bs-border-color');
        const fill = canvas.getContext('2d').createLinearGradient(0, 0, 0, canvas.parentElement.clientHeight);
        fill.addColorStop(0, 'rgba(' + styles.getPropertyValue('--bs-primary-rgb') + ', .32)');
        fill.addColorStop(1, 'transparent');

        chart = new Chart(canvas, {
            type: 'line',
            data: { datasets: [{
                label: canvas.getAttribute('aria-label'), data,
                borderColor: accent, backgroundColor: fill, fill: true, borderWidth: 2,
                pointRadius: data.length < 5 ? 3 : 1, pointHoverRadius: 4,
                spanGaps: maxGap,
                segment: {
                    borderDash: ({ p0, p1 }) => p1.parsed.x - p0.parsed.x > shortGap ? [5, 4] : undefined
                }
            }] },
            options: {
                animation: false, maintainAspectRatio: false,
                interaction: { intersect: false, mode: 'nearest', axis: 'x' },
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { title: items => tooltip.format(items[0].parsed.x * 1000) } }
                },
                scales: {
                    x: {
                        type: 'linear', min: start, max: stop, grid: { display: false },
                        afterBuildTicks(scale) {
                            const intervals = [5, 10, 15, 30, 60, 120, 180, 240, 360, 480, 720, 1440, 2880, 4320, 7200];
                            const step = intervals.find(minutes => minutes * 60 >= span / 7) * 60;
                            scale.ticks = [];
                            for (let x = Math.ceil(start / step) * step; x <= stop; x += step) {
                                scale.ticks.push({ value: x });
                            }
                        },
                        ticks: {
                            color: tickColor, maxRotation: 0, maxTicksLimit: 7,
                            callback: x => labels.format(x * 1000)
                        }
                    },
                    y: {
                        beginAtZero: true, suggestedMax: 5, grid: { color: gridColor },
                        ticks: { color: tickColor, precision: 0, maxTicksLimit: 6 }
                    }
                }
            }
        });
    }

    const filters = root.querySelectorAll('[data-days]');
    filters.forEach(button => button.addEventListener('click', () => {
        days = Number(button.dataset.days);
        filters.forEach(item => item.setAttribute('aria-pressed', String(item === button)));
        draw();
    }));

    function update(data) {
        const online = data.players !== null;
        const status = find('.lp-server-status');
        status.classList.toggle('is-online', online);
        status.textContent = online ? status.dataset.online : status.dataset.offline;
        find('[data-population]').hidden = !online;
        find('[data-capacity]').hidden = !data.capacity;
        find('[data-count]').textContent = data.capacity ? data.players + ' / ' + data.capacity : data.players;
        find('[data-free]').textContent = data.available;
        find('.progress-bar').style.width = (data.capacity ? Math.min(100, data.players / data.capacity * 100) : 0) + '%';

        root.querySelectorAll('[data-stat]').forEach(node => {
            let value = data[node.dataset.stat];
            if (node.dataset.stat === 'registered') {
                const fallback = value == null;
                const card = node.parentElement;
                card.querySelector('i').className = fallback ? 'bi bi-graph-up-arrow' : 'bi bi-person-vcard';
                node.nextElementSibling.hidden = fallback;
                card.lastElementChild.hidden = !fallback;
                if (fallback) value = data.peak;
            }
            const collecting = node.dataset.stat === 'new' && data.collecting;
            node.classList.toggle('is-collecting', !!collecting);
            if (collecting) {
                node.textContent = find('.lp-metrics').dataset.collecting;
                return;
            }
            const prefix = node.dataset.stat === 'new' && value > 0 ? '+' : '';
            node.textContent = value == null ? '—' : prefix + number.format(value);
        });
        find('.lp-activity').hidden = false;
        find('.lp-chart').hidden = !window.Chart;
        if (data.points && window.Chart) {
            history = data;
            draw();
        }
    }

    async function refresh() {
        if (document.hidden) return;
        const url = new URL(root.dataset.url, location.href);
        if (history) url.searchParams.set('since', history.end);
        try {
            const response = await fetch(url, { headers: { Accept: 'application/json' }, signal: AbortSignal.timeout(15000) });
            if (!response.ok) throw new Error(response.status);
            update(await response.json());
            find('[data-stale]').hidden = true;
        } catch {
            find('[data-stale]').hidden = false;
        }
    }

    refresh();
    setInterval(refresh, 60000);
});
