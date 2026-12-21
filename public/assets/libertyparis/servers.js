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
        const start = end - days * 86400;
        const data = points.filter(([x]) => x >= start).map(([x, y]) => ({ x, y }));
        const canvas = find('canvas');
        chart?.destroy();
        chart = null;
        canvas.hidden = !data.length;
        find('.lp-plot p').hidden = !!data.length;
        if (!data.length) return;

        const styles = getComputedStyle(root);
        const dark = root.closest('[data-bs-theme="dark"]');
        const accent = styles.getPropertyValue(dark ? '--bs-primary' : '--bs-primary-text-emphasis').trim();
        const tickColor = styles.color;
        const labels = dateFormat(days === 1 ? time : date);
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
                spanGaps: 1500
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
                        type: 'linear', min: start, max: end, grid: { display: false },
                        afterBuildTicks(scale) {
                            const step = days === 1 ? 14400 : days === 7 ? 86400 : 432000;
                            scale.ticks = [];
                            for (let x = Math.ceil(start / step) * step; x <= end; x += step) {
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
            const value = data[node.dataset.stat];
            node.textContent = value == null ? '—' : number.format(value);
        });
        find('.lp-activity').hidden = false;
        find('.lp-city').hidden = !online || !data.city;
        if (data.city) {
            const minutes = Math.floor(data.uptime / 60);
            const fields = { ...data.city, map: data.map,
                uptime: data.uptime == null ? null : Math.floor(minutes / 60) + ' h ' + minutes % 60 + ' min' };
            root.querySelectorAll('[data-city]').forEach(node => {
                const value = fields[node.dataset.city];
                node.parentElement.hidden = value == null;
                node.textContent = value;
            });
        }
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
