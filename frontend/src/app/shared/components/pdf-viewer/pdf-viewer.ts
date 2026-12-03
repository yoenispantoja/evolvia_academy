import {
  ChangeDetectionStrategy,
  Component,
  ElementRef,
  OnDestroy,
  afterNextRender,
  input,
  output,
  signal,
  viewChild,
} from '@angular/core';
@Component({
  selector: 'app-pdf-viewer',
  template: `<p role="status" class="mb-4 text-sm text-muted">{{ status() }}</p>
    <div #pages class="space-y-5"></div>`,
  changeDetection: ChangeDetectionStrategy.OnPush,
})
export class PdfViewer implements OnDestroy {
  readonly url = input.required<string>();
  readonly ready = output<void>();
  readonly failed = output<void>();
  readonly pages = viewChild.required<ElementRef<HTMLDivElement>>('pages');
  readonly status = signal('Loading PDF...');
  private destroyed = false;
  private task: { destroy: () => Promise<void> } | null = null;
  constructor() {
    afterNextRender(() => void this.load());
  }
  private async load(): Promise<void> {
    try {
      const pdfjs = await import('pdfjs-dist');
      pdfjs.GlobalWorkerOptions.workerSrc = '/pdfjs/pdf.worker.min.mjs';
      const response = await fetch(this.url(), { credentials: 'same-origin' });
      if (!response.ok) throw new Error('Document unavailable');
      const task = pdfjs.getDocument({ data: await response.arrayBuffer() });
      this.task = task;
      const pdf = await task.promise;
      if (pdf.numPages > 100)
        throw new Error(
          'This PDF exceeds the 100-page viewer limit. Ask your manager to split it into smaller documents.',
        );
      for (let number = 1; number <= pdf.numPages; number++) {
        if (this.destroyed) return;
        const page = await pdf.getPage(number);
        const viewport = page.getViewport({ scale: 1.3 });
        const wrapper = document.createElement('section');
        wrapper.className = 'rounded-xl border border-line bg-white p-3';
        const label = document.createElement('p');
        label.textContent = `Page ${number} of ${pdf.numPages}`;
        label.className = 'mb-3 text-xs text-muted';
        wrapper.append(label);
        const canvas = document.createElement('canvas');
        canvas.width = Math.ceil(viewport.width);
        canvas.height = Math.ceil(viewport.height);
        canvas.style.width = '100%';
        canvas.style.height = 'auto';
        canvas.setAttribute('role', 'img');
        canvas.setAttribute('aria-label', `Document page ${number}`);
        wrapper.append(canvas);
        this.pages().nativeElement.append(wrapper);
        await page.render({ canvas, viewport }).promise;
        const content = await page.getTextContent();
        const text = content.items.map((item) => ('str' in item ? item.str : '')).join(' ');
        if (text) {
          const details = document.createElement('details');
          const summary = document.createElement('summary');
          summary.textContent = `Read page ${number} as text`;
          summary.className = 'mt-3 cursor-pointer text-xs text-primary';
          const paragraph = document.createElement('p');
          paragraph.textContent = text;
          paragraph.className = 'mt-3 whitespace-pre-wrap text-sm leading-7';
          details.append(summary, paragraph);
          wrapper.append(details);
        }
      }
      this.status.set(`${pdf.numPages} pages`);
      this.ready.emit();
    } catch (error) {
      if (!this.destroyed) {
        this.status.set(error instanceof Error ? error.message : 'Unable to display this PDF.');
        this.failed.emit();
      }
    }
  }
  ngOnDestroy(): void {
    this.destroyed = true;
    void this.task?.destroy();
  }
}
