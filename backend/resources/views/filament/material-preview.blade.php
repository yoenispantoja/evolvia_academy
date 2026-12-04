<div class="academy-material-preview" x-data="{ failed: false }" x-on:close-modal.window="$refs.player?.pause()" x-on:keydown.escape.window="$refs.player?.pause()">
    <p class="academy-preview-note">Staff preview. Viewing this material does not change student learning progress.</p>
    @if ($material->kind === 'video')
        <video x-ref="player" controls controlslist="nodownload" preload="metadata" playsinline aria-label="{{ $material->name }}" x-on:error="failed = true">
            <source src="{{ url('/api/v1/materials/'.$material->id.'/preview') }}" type="{{ $material->mime_type }}">
            Your browser cannot play this video.
        </video>
        <p x-cloak x-show="failed" role="alert">The video could not be loaded. Close the preview and try again, or check your access and connection.</p>
    @else
        <academy-pdf-preview wire:ignore src="{{ url('/api/v1/materials/'.$material->id.'/preview') }}" role="region" tabindex="0" aria-label="PDF preview: {{ $material->name }}"></academy-pdf-preview>
    @endif
</div>
