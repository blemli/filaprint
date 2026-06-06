// Filaprint browser entry point.
// Listens for the `filaprint:print` Livewire browser event, injects the
// rendered HTML payload into a hidden iframe, and triggers the print dialog.

(() => {
    if (window.__filaprintInstalled) {
        return;
    }
    window.__filaprintInstalled = true;

    const printFromHtml = (html) => {
        if (typeof html !== 'string' || html.length === 0) {
            return;
        }

        const iframe = document.createElement('iframe');
        iframe.setAttribute('aria-hidden', 'true');
        iframe.style.cssText =
            'position:fixed;right:0;bottom:0;width:0;height:0;border:0;visibility:hidden;';
        document.body.appendChild(iframe);

        const cleanup = () => {
            if (iframe.isConnected) {
                iframe.remove();
            }
        };

        iframe.addEventListener('load', () => {
            const target = iframe.contentWindow;
            if (! target) {
                cleanup();
                return;
            }
            target.focus();
            target.onafterprint = cleanup;
            try {
                target.print();
            } catch (e) {
                cleanup();
                throw e;
            }
            // Safari sometimes never fires onafterprint — clean up defensively.
            setTimeout(cleanup, 60_000);
        });

        iframe.srcdoc = html;
    };

    const extractHtml = (event) => {
        const detail = event?.detail;
        if (detail == null) {
            return null;
        }
        // Livewire 3 dispatches with named params get wrapped as { 0: { html } } or { html }.
        if (typeof detail === 'string') {
            return detail;
        }
        if (Array.isArray(detail)) {
            const first = detail[0];
            return typeof first === 'string' ? first : first?.html ?? null;
        }
        if (typeof detail === 'object') {
            if (typeof detail.html === 'string') {
                return detail.html;
            }
            const first = detail[0];
            if (typeof first === 'string') {
                return first;
            }
            if (first && typeof first.html === 'string') {
                return first.html;
            }
        }
        return null;
    };

    window.addEventListener('filaprint:print', (event) => {
        const html = extractHtml(event);
        if (html) {
            printFromHtml(html);
        }
    });
})();
