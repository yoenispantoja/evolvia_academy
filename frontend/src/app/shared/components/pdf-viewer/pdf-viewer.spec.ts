import { TestBed } from '@angular/core/testing';
import { PdfViewer } from './pdf-viewer';
vi.mock('pdfjs-dist', () => ({
  GlobalWorkerOptions: {},
  getDocument: () => ({
    promise: Promise.reject(new Error('Invalid PDF file')),
    destroy: async () => {},
  }),
}));
describe('Private PDF viewer', () => {
  it('reports unreadable documents instead of recording them as consulted', async () => {
    vi.stubGlobal(
      'fetch',
      vi.fn().mockResolvedValue({ ok: true, arrayBuffer: async () => new ArrayBuffer(4) }),
    );
    TestBed.configureTestingModule({ imports: [PdfViewer] });
    const fixture = TestBed.createComponent(PdfViewer);
    fixture.componentRef.setInput('url', '/private.pdf');
    const failed = vi.fn();
    fixture.componentInstance.failed.subscribe(failed);
    fixture.detectChanges();
    await vi.waitFor(() => expect(failed).toHaveBeenCalledOnce());
    expect(fixture.componentInstance.status()).toBe('Invalid PDF file');
    fixture.destroy();
    vi.unstubAllGlobals();
  });
});
