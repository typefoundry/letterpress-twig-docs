(() => {
    // The light and dark look, chosen before the paint by the <head>
    const paint = () => document.querySelectorAll('[data-ui-icon]').forEach((icon) => icon.hidden = icon.dataset.uiIcon !== document.documentElement.dataset.ui);
    paint();
    document.querySelector('[data-ui-toggle]').addEventListener('click', () => {
        const next = 'dark' === document.documentElement.dataset.ui ? 'light' : 'dark';
        document.documentElement.dataset.ui = next;
        try { localStorage.setItem('letterpress-docs:ui', next); } catch (e) {}
        paint();
    });

    // On a phone the sidebar is a drawer
    const menu = (open) => {
        document.documentElement.classList.toggle('menu-open', open);
        document.querySelector('[data-menu]').setAttribute('aria-expanded', String(open));
    };
    document.querySelector('[data-menu]').addEventListener('click', () => menu(true));
    document.querySelector('[data-menu-close]').addEventListener('click', () => menu(false));
    document.querySelector('.sidebar').addEventListener('click', (event) => { if (event.target.closest('a')) menu(false); });

    // The outline follows the reading: the last heading above the top of the page
    const main = document.querySelector('[data-docs]');
    const toc = document.querySelector('[data-toc]');
    const links = [...toc.querySelectorAll('a[data-for]')];
    const headings = links.map((link) => document.getElementById(link.dataset.for)).filter(Boolean);
    const reading = document.querySelector('[data-reading]');
    let last = null;
    const follow = () => {
        const top = main.scrollTop + 96;
        let current = headings[0];
        for (const heading of headings) {
            if (heading.offsetTop <= top) current = heading;
        }
        links.forEach((link) => link.classList.toggle('current', link.dataset.for === current?.id));
        const active = links.find((link) => link.classList.contains('current'));
        toc.querySelectorAll('[data-group]').forEach((group) => group.classList.toggle('open', group.contains(active)));
        // The list moves only when another section begins, and not at all while it is on the screen
        const here = active ?? toc.querySelector('.current');
        if (here !== last) here?.scrollIntoView({ block: 'nearest', behavior: 'instant' });
        last = here;
        reading.style.width = Math.min(100, main.scrollTop / Math.max(1, main.scrollHeight - main.clientHeight) * 100) + '%';
    };
    main.addEventListener('scroll', () => requestAnimationFrame(follow), { passive: true });
    follow();

    // The list fades where there is more of it
    const outline = document.querySelector('[data-outline]');
    const fade = () => {
        outline.classList.toggle('more-up', outline.scrollTop > 4);
        outline.classList.toggle('more-down', outline.scrollHeight - outline.clientHeight - outline.scrollTop > 4);
    };
    outline.addEventListener('scroll', fade, { passive: true });
    new ResizeObserver(fade).observe(outline);
    new ResizeObserver(fade).observe(toc);

    // The filter of the sections: a section shows when it or one of its subsections matches
    const filter = document.querySelector('[data-toc-filter]');
    filter.addEventListener('input', () => {
        const query = filter.value.trim().toLowerCase();
        toc.classList.toggle('filtering', '' !== query);
        let any = false;
        toc.querySelectorAll('[data-group]').forEach((group) => {
            const groupLinks = [...group.querySelectorAll('a')];
            groupLinks.forEach((link) => link.hidden = '' !== query && !link.textContent.toLowerCase().includes(query) && !group.firstElementChild.textContent.toLowerCase().includes(query));
            group.hidden = groupLinks.every((link) => link.hidden);
            any ||= !group.hidden;
        });
        // The label of a group of components: hidden with all its components
        toc.querySelectorAll('.toc-group-label').forEach((label) => {
            let shown = false;
            for (let next = label.nextElementSibling; next && next.matches('[data-group]'); next = next.nextElementSibling) shown ||= !next.hidden;
            label.hidden = !shown;
        });
        const sectionLabel = toc.querySelector('.toc-section-label');
        if (sectionLabel) sectionLabel.hidden = [...toc.querySelectorAll('.group.component')].every((group) => group.hidden);
        document.querySelector('[data-toc-empty]').hidden = any;
    });
    filter.addEventListener('keydown', (event) => {
        if ('Escape' === event.key) { filter.value = ''; filter.dispatchEvent(new Event('input')); filter.blur(); event.stopPropagation(); }
        if ('Enter' === event.key) toc.querySelector('a:not([hidden])')?.click();
    });

    // The syntax of the examples, <Button> or <twig:Button>: chosen once for all of them, the next pages too. The page
    // stays where the button is, though the code above it gets another height
    const syntax = (name, by) => {
        const top = by?.getBoundingClientRect().top;
        document.querySelectorAll('[data-syntax]').forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.syntax === name)));
        document.querySelectorAll('[data-syntax-code]').forEach((code) => code.hidden = code.dataset.syntaxCode !== name);
        if (by) main.scrollBy({ top: by.getBoundingClientRect().top - top, behavior: 'instant' });
    };
    try { if ('twig' === localStorage.getItem('letterpress-docs:syntax')) syntax('twig'); } catch (e) {}
    document.querySelectorAll('[data-syntax]').forEach((button) => button.addEventListener('click', () => {
        syntax(button.dataset.syntax, button);
        try { localStorage.setItem('letterpress-docs:syntax', button.dataset.syntax); } catch (e) {}
    }));

    // A code block: copy, "Copied" for a moment
    document.querySelectorAll('[data-code-copy]').forEach((button) => button.addEventListener('click', async () => {
        const code = button.closest('[data-code-block]').querySelector('pre:not([hidden]) code').textContent;
        try {
            await navigator.clipboard.writeText(code);
        } catch (e) {
            // Not a secure origin (http://192.168...): the old way
            const area = Object.assign(document.createElement('textarea'), { value: code });
            document.body.append(area); area.select(); document.execCommand('copy'); area.remove();
        }
        button.classList.add('copied');
        button.dataset.tooltip = 'Copied';
        setTimeout(() => { button.classList.remove('copied'); button.dataset.tooltip = 'Copy'; }, 1500);
    }));

    // The examples are as high as their email: no scroll inside them. By the bottom of the email, not the scrollHeight
    // of the page: it is never lower than the frame itself, a frame grown on mobile would never shrink back
    document.querySelectorAll('[data-demo-card]').forEach((card) => {
        const frame = card.querySelector('[data-demo]'), stage = frame.parentElement, step = card.closest('.step');
        let device = 'desktop';
        const fit = () => {
            const style = getComputedStyle(stage);
            const room = stage.clientWidth - parseFloat(style.paddingLeft) - parseFloat(style.paddingRight);
            // In the column beside the code the desktop email does not fit: smaller, not in its layout of a phone
            const beside = step && 'grid' === getComputedStyle(step).display;
            const width = 'mobile' === device ? Math.min(375, room) : beside ? Math.max(640, room) : room;
            const scale = Math.min(1, room / width);
            frame.style.width = width + 'px';
            frame.style.transform = scale < 1 ? `scale(${scale})` : '';
            const body = frame.contentDocument?.body;
            if (!body?.children.length) return;
            const view = frame.contentWindow;
            const bottom = [...body.children].reduce((max, element) => Math.max(max, element.getBoundingClientRect().bottom), 0);
            const height = Math.ceil(bottom + view.scrollY + parseFloat(view.getComputedStyle(body).marginBottom || '0'));
            if (!height) return;
            frame.style.height = height + 'px';
            frame.style.marginBottom = Math.round(height * (scale - 1)) + 'px';
        };
        const ready = () => {
            fit();
            new ResizeObserver(fit).observe(frame.contentDocument.body);
            frame.contentDocument.querySelectorAll('img').forEach((img) => img.addEventListener('load', fit));
            frame.contentDocument.querySelectorAll('a[href]').forEach((link) => link.target = '_blank');
        };
        frame.addEventListener('load', ready);
        new ResizeObserver(fit).observe(stage);
        if ('complete' === frame.contentDocument?.readyState && frame.contentDocument.body?.children.length) ready();
        card.querySelectorAll('[data-demo-width]').forEach((button) => button.addEventListener('click', () => {
            card.querySelectorAll('[data-demo-width]').forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
            device = button.dataset.demoWidth;
            fit();
        }));
    });

    // The width of the sidebar, dragged by its edge
    (() => {
        const root = document.documentElement, min = 200, max = 520, fallback = 264;
        const set = (width) => root.style.setProperty('--sidebar-width', width + 'px');
        const key = 'letterpress-docs:sidebar-width';
        try { const saved = Number(localStorage.getItem(key)); if (saved) set(Math.min(max, Math.max(min, saved))); } catch (e) {}
        const save = (width) => { try { null === width ? localStorage.removeItem(key) : localStorage.setItem(key, String(width)); } catch (e) {} };
        document.addEventListener('pointerdown', (event) => {
            const handle = event.target.closest?.('[data-sidebar-resize]');
            if (!handle || 0 !== event.button) return;
            event.preventDefault();
            const sidebar = handle.parentElement, startX = event.clientX, startWidth = sidebar.getBoundingClientRect().width;
            sidebar.classList.add('resizing');
            handle.setPointerCapture(event.pointerId);
            const move = (moveEvent) => {
                const width = Math.round(Math.min(max, Math.max(min, startWidth + moveEvent.clientX - startX)));
                set(width);
                save(width);
            };
            const up = () => { sidebar.classList.remove('resizing'); handle.removeEventListener('pointermove', move); handle.removeEventListener('pointerup', up); };
            handle.addEventListener('pointermove', move);
            handle.addEventListener('pointerup', up);
        });
        document.addEventListener('dblclick', (event) => {
            if (!event.target.closest?.('[data-sidebar-resize]')) return;
            set(fallback);
            save(null);
        });
    })();

    document.addEventListener('keydown', (event) => {
        if (event.target.closest('input') || event.ctrlKey || event.metaKey || event.altKey) return;
        if ('Escape' === event.key) menu(false);
        if ('/' === event.key) { event.preventDefault(); filter.focus(); }
    });
})();
