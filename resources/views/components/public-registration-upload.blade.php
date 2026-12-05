@props(['field', 'value' => null, 'photo' => false])
@php
    $isImage = $value && in_array($value->getMimeType(), ['image/jpeg', 'image/png'], true);
    $preview = $isImage ? $value->temporaryUrl() : null;
@endphp
<div wire:ignore {{ $attributes }} x-data="{
    preview: @js($preview),
    filename: @js($value?->getClientOriginalName() ?? ''),
    isPdf: @js($value && $value->getMimeType() === 'application/pdf'),
    error: '',
    busy: false,
    editing: false,
    ready: false,
    cropper: null,
    objectUrl: null,
    previewUrl: null,
    destroyed: false,
    async selectFile(event) {
        const file = event.target.files[0];
        event.target.value = '';
        if (!file) return;
        this.error = '';
        const allowed = {{ $photo ? "['image/jpeg', 'image/png']" : "['image/jpeg', 'image/png', 'application/pdf']" }};
        if (!allowed.includes(file.type) || file.size > {{ $photo ? 2 : 5 }} * 1024 * 1024) {
            this.error = 'Selecciona un archivo {{ $photo ? 'JPG o PNG de máximo 2 MB.' : 'JPG, PNG o PDF de máximo 5 MB.' }}';
            return;
        }
        if (file.type === 'application/pdf') {
            this.upload(file);
            return;
        }
        if (typeof Cropper === 'undefined') {
            this.error = 'No se pudo cargar el editor de imágenes. Recarga la página e inténtalo de nuevo.';
            return;
        }
        this.cancelCrop();
        this.objectUrl = URL.createObjectURL(file);
        const image = new Image();
        image.onload = () => {
            if (this.destroyed) return;
            const scale = Math.min(1, {{ $photo ? 1200 : 1600 }} / Math.max(image.width, image.height));
            const canvas = document.createElement('canvas');
            canvas.width = Math.round(image.width * scale);
            canvas.height = Math.round(image.height * scale);
            canvas.getContext('2d').drawImage(image, 0, 0, canvas.width, canvas.height);
            canvas.toBlob(blob => {
                if (this.destroyed) return;
                URL.revokeObjectURL(this.objectUrl);
                this.objectUrl = null;
                if (!blob) {
                    this.error = 'No se pudo preparar la imagen. Prueba con otra foto.';
                    return;
                }
                this.objectUrl = URL.createObjectURL(blob);
                this.editing = true;
                this.$nextTick(() => {
                    this.$refs.image.src = this.objectUrl;
                    this.cropper = new Cropper(this.$refs.image, {
                        aspectRatio: {{ $photo ? 1 : 1.586 }},
                        viewMode: 1,
                        dragMode: 'move',
                        autoCropArea: {{ $photo ? 0.85 : 0.92 }},
                        guides: {{ $photo ? 'false' : 'true' }},
                        ready: () => { this.ready = true; }
                    });
                });
            }, 'image/jpeg', 0.9);
        };
        image.onerror = () => {
            this.cancelCrop();
            this.error = 'No se pudo leer la imagen. Prueba con otra foto.';
        };
        image.src = this.objectUrl;
    },
    applyCrop() {
        if (!this.cropper || !this.ready) return;
        const canvas = this.cropper.getCroppedCanvas({{ $photo ? '{ width: 400, height: 400, fillColor: \'#fff\' }' : '{ maxWidth: 1200, maxHeight: 900, fillColor: \'#fff\' }' }});
        if (!canvas) {
            this.error = 'El editor no está preparado. Vuelve a seleccionar la imagen.';
            return;
        }
        this.ready = false;
        canvas.toBlob(blob => {
            if (this.destroyed) return;
            if (!blob) {
                this.ready = true;
                this.error = 'No se pudo recortar la imagen.';
                return;
            }
            this.cancelCrop();
            this.upload(new File([blob], '{{ $field }}.jpg', { type: 'image/jpeg' }));
        }, 'image/jpeg', 0.85);
    },
    upload(file) {
        this.busy = true;
        this.error = '';
        this.$dispatch('registration-upload-start');
        this.$wire.upload('{{ $field }}', file, () => {
            if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
            this.isPdf = file.type === 'application/pdf';
            this.previewUrl = this.isPdf ? null : URL.createObjectURL(file);
            this.preview = this.previewUrl;
            this.filename = file.name;
            this.finishUpload();
        }, () => {
            this.error = 'No se pudo subir el archivo. Revisa el formato y el tamaño y vuelve a intentarlo.';
            this.finishUpload();
        });
    },
    finishUpload() {
        this.busy = false;
        this.$dispatch('registration-upload-end');
    },
    clear() {
        if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
        this.previewUrl = null;
        this.preview = null;
        this.filename = '';
        this.isPdf = false;
        this.$wire.set('{{ $field }}', null);
    },
    cancelCrop() {
        if (this.cropper) this.cropper.destroy();
        this.cropper = null;
        this.ready = false;
        this.editing = false;
        if (this.objectUrl) URL.revokeObjectURL(this.objectUrl);
        this.objectUrl = null;
    },
    destroy() {
        this.destroyed = true;
        this.cancelCrop();
        if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
    }
}">
    <div x-show="filename" class="mb-2 relative" @if (!$value) style="display:none" @endif>
        <img x-show="!isPdf" x-bind:src="preview" alt="{{ $photo ? 'Foto selfie' : 'Documento de identidad' }}"
             class="{{ $photo ? 'w-24 h-24 object-cover rounded-2xl border border-gray-200 mx-auto' : 'w-full max-h-40 object-cover rounded-xl border border-gray-200' }}">
        <p x-show="isPdf" x-text="filename" class="rounded-xl border border-gray-200 p-4 text-sm text-gray-600 break-words"></p>
        <button type="button" x-on:click="clear()" x-bind:disabled="busy" aria-label="Eliminar archivo seleccionado"
                class="absolute top-2 right-2 w-7 h-7 rounded-full bg-black/50 text-white flex items-center justify-center text-xs hover:bg-black/70 transition-colors">✕</button>
    </div>
    <button type="button" x-show="!filename" x-on:click="$refs.file.click()" x-bind:disabled="busy"
            class="w-full flex items-center justify-center gap-2 py-3 rounded-xl border border-gray-200 text-sm font-bold text-gray-600 hover:bg-gray-50 transition-colors">
        @if ($photo)
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/><circle cx="12" cy="13" r="4"/></svg>
        @else
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
        @endif
        <span x-text="busy ? 'Subiendo...' : @js($photo ? 'Hacerme una selfie' : 'Subir foto del documento')"></span>
    </button>
    <input x-ref="file" type="file" accept="{{ $photo ? 'image/jpeg,image/png' : 'image/jpeg,image/png,application/pdf' }}" @if ($photo) capture="user" @endif class="hidden" x-on:change="selectFile($event)">
    <p class="text-xs text-gray-400 mt-1.5">{{ $photo ? 'JPG o PNG. Máximo 2 MB.' : 'JPG, PNG o PDF. Máximo 5 MB.' }}</p>
    <p x-show="error" x-text="error" role="alert" class="text-red-500 text-xs mt-1"></p>
    <div x-show="editing" style="display:none" class="fixed inset-0 z-[200] bg-black/90 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="{{ $photo ? 'Recortar foto de perfil' : 'Encuadrar documento' }}">
        <div class="bg-white rounded-3xl w-full max-w-sm overflow-hidden shadow-2xl">
            <div class="p-4 border-b border-gray-100">
                <p class="text-sm font-black text-gray-900">{{ $photo ? 'Recortar foto de perfil' : 'Encuadra el documento' }}</p>
                @unless ($photo)<p class="text-xs text-gray-400 mt-0.5">Ajusta el recuadro a los bordes del documento</p>@endunless
            </div>
            <div class="bg-gray-900" style="max-height:320px;overflow:hidden">
                <img x-ref="image" class="max-w-full block" alt="{{ $photo ? 'Recortar' : 'Documento' }}">
            </div>
            <div class="flex gap-2 p-4">
                <button type="button" x-on:click="cancelCrop()" class="flex-1 py-2.5 rounded-xl border border-gray-200 text-sm font-bold text-gray-500 hover:bg-gray-50 transition-colors">Cancelar</button>
                <button type="button" x-on:click="applyCrop()" x-bind:disabled="!ready" class="flex-1 py-2.5 rounded-xl text-white text-sm font-bold transition-opacity hover:opacity-90 disabled:opacity-50" style="background:linear-gradient(135deg,var(--color-primary),var(--color-secondary))">{{ $photo ? '✓ Usar' : '✓ Usar recorte' }}</button>
            </div>
        </div>
    </div>
</div>
