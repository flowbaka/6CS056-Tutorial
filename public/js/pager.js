function setupPager(input, container, render) {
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
            container.replaceChildren();
            const box = document.createElement('div');
            box.className = 'col-span-full rounded-lg border border-red-200 bg-red-50 p-6 text-center text-sm text-red-800';
            const retry = document.createElement('button');
            retry.type = 'button';
            retry.textContent = 'Retry';
            retry.className = 'ml-2 inline-flex items-center rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700 cursor-pointer';
            retry.onclick = () => load(page);
            box.append('Unable to load results. ', retry);
            container.appendChild(box);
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
