// Local, authenticated rendering: no public Office/Google viewer or document URL sharing.
class AcademyPdfPreview extends HTMLElement {
    connectedCallback() {
        this.cancelled = false;
        this.replaceChildren();
        this.status = document.createElement('p');
        this.status.setAttribute('role', 'status');
        this.status.textContent = 'Loading PDF...';
        this.append(this.status);
        void this.load();
    }

    disconnectedCallback() {
        this.cancelled = true;
        void this.task?.destroy();
    }

    async load() {
        try {
            const pdfjs = await import('pdfjs-dist');
            const { default: worker } = await import('pdfjs-dist/build/pdf.worker.min.mjs?url');
            if (this.cancelled) return;
            pdfjs.GlobalWorkerOptions.workerSrc = worker;
            this.task = pdfjs.getDocument({ url: this.getAttribute('src'), withCredentials: true });
            const pdf = await this.task.promise;
            if (pdf.numPages > 100) throw new Error('This PDF exceeds the 100-page viewer limit. Split it into smaller documents.');
            for (let number = 1; number <= pdf.numPages; number++) {
                if (this.cancelled) return;
                const page = await pdf.getPage(number);
                const viewport = page.getViewport({ scale: 1.2 });
                const section = document.createElement('section');
                const heading = document.createElement('h3');
                heading.textContent = `Page ${number} of ${pdf.numPages}`;
                const canvas = document.createElement('canvas');
                canvas.width = Math.ceil(viewport.width);
                canvas.height = Math.ceil(viewport.height);
                canvas.setAttribute('role', 'img');
                canvas.setAttribute('aria-label', `Document page ${number}`);
                section.append(heading, canvas);
                this.append(section);
                await page.render({ canvas, viewport }).promise;
                const text = await page.getTextContent();
                if (this.cancelled) return;
                const details = document.createElement('details');
                const summary = document.createElement('summary');
                summary.textContent = `Read page ${number} as text`;
                const paragraph = document.createElement('p');
                paragraph.textContent = text.items.map(item => 'str' in item ? item.str : '').join(' ');
                if (paragraph.textContent.trim()) {
                    details.append(summary, paragraph);
                    section.append(details);
                }
            }
            this.status.textContent = `${pdf.numPages} pages`;
        } catch (error) {
            if (!this.cancelled) {
                this.status.setAttribute('role', 'alert');
                this.status.textContent = `${error.message || 'Unable to display this PDF.'} Close the preview and try again.`;
            }
        }
    }
}

if (!customElements.get('academy-pdf-preview')) customElements.define('academy-pdf-preview', AcademyPdfPreview);
