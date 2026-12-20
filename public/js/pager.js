function setupPager(input, body, render) {
    const previous = document.getElementById('previous');
    const next = document.getElementById('next');
    const label = document.getElementById('page-label');
    let current = Number(label.dataset.page);
    let last = Number(label.dataset.last);
    let controller;
    let timer;

    function update(busy) {
        previous.disabled = busy || current <= 1;
        next.disabled = busy || current >= last;
        label.textContent = 'Page ' + current + ' of ' + last;
    }

    async function load(page = current) {
        controller?.abort();
        controller = new AbortController();
        const { signal } = controller;
        update(true);
        const params = new URLSearchParams({ search: input.value.trim(), page });
        try {
            const response = await fetch(location.pathname + '?' + params, {
                headers: { Accept: 'application/json' }, signal
            });
            if (!response.ok) throw new Error('HTTP ' + response.status);
            const result = await response.json();
            if (signal.aborted) return;
            // Deleting the final record on a page can reduce the page count.
            if (result.current_page > result.last_page) return load(result.last_page);
            current = result.current_page;
            last = result.last_page;
            render(result.data);
        } catch (error) {
            if (signal.aborted) return;
            body.replaceChildren();
            const cell = body.insertRow().insertCell();
            cell.colSpan = body.closest('table').tHead.rows[0].cells.length;
            const retry = document.createElement('button');
            retry.textContent = 'Retry';
            retry.onclick = () => load(page);
            cell.append('Unable to load results. ', retry);
        } finally {
            if (!signal.aborted) update(false);
        }
    }

    previous.onclick = () => load(current - 1);
    next.onclick = () => load(current + 1);
    input.addEventListener('input', () => {
        clearTimeout(timer);
        controller?.abort();
        update(true);
        timer = setTimeout(() => load(1), 300);
    });
    return load;
}
