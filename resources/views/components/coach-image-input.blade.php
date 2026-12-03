@props(['field', 'ratio', 'width', 'height', 'maxSize', 'camera' => false])

<div wire:ignore {{ $attributes }} x-data="{
    cropper: null,
    stream: null,
    cameraOpen: false,
    cameraStarting: false,
    cameraRequest: 0,
    uploading: false,
    ready: false,
    error: '',
    objectUrl: null,
    destroyed: false,
    async startCamera() {
        this.error = '';
        this.stopCamera();
        const request = this.cameraRequest;
        this.cameraStarting = true;
        try {
            const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
            if (this.destroyed || request !== this.cameraRequest) {
                stream.getTracks().forEach(track => track.stop());
                return;
            }
            this.stream = stream;
            this.cameraOpen = true;
            await this.$nextTick();
            this.$refs.video.srcObject = stream;
            await this.$refs.video.play();
        } catch (error) {
            if (!this.destroyed && request === this.cameraRequest) {
                this.stopCamera();
                this.error = 'No se pudo acceder a la cámara. Usa la opción de subir archivo.';
            }
        } finally {
            if (request === this.cameraRequest) this.cameraStarting = false;
        }
    },
    stopCamera() {
        this.cameraRequest++;
        this.cameraStarting = false;
        if (this.stream) this.stream.getTracks().forEach(track => track.stop());
        this.stream = null;
        this.cameraOpen = false;
    },
    capture() {
        const video = this.$refs.video;
        if (!video.videoWidth || !video.videoHeight) {
            this.error = 'La cámara todavía no está preparada.';
            return;
        }
        const canvas = document.createElement('canvas');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0);
        canvas.toBlob(blob => {
            if (this.destroyed) return;
            if (!blob) {
                this.error = 'No se pudo capturar la imagen.';
                return;
            }
            this.stopCamera();
            this.openEditor(blob);
        }, 'image/jpeg', 0.9);
    },
    selectFile(event) {
        const file = event.target.files[0];
        event.target.value = '';
        if (!file) return;
        if (!['image/jpeg', 'image/png'].includes(file.type) || file.size > {{ $maxSize }} * 1024 * 1024) {
            this.error = 'Selecciona una imagen JPG o PNG de máximo {{ $maxSize }} MB.';
            return;
        }
        this.stopCamera();
        this.openEditor(file);
    },
    openEditor(file) {
        this.cancelCrop();
        this.error = '';
        if (typeof Cropper === 'undefined') {
            this.error = 'No se pudo cargar el editor de imágenes. Recarga la página e inténtalo de nuevo.';
            return;
        }
        this.objectUrl = URL.createObjectURL(file);
        this.$refs.image.src = this.objectUrl;
        this.$refs.editor.classList.remove('hidden');
        this.cropper = new Cropper(this.$refs.image, { aspectRatio: {{ $ratio }}, viewMode: 1, autoCropArea: 0.9, responsive: true, ready: () => { this.ready = true; } });
    },
    crop() {
        if (!this.cropper || !this.ready || this.uploading) return;
        this.cropper.getCroppedCanvas({ width: {{ $width }}, height: {{ $height }}, imageSmoothingEnabled: true, imageSmoothingQuality: 'high' }).toBlob(blob => {
            if (this.destroyed) return;
            if (!blob) {
                this.error = 'No se pudo recortar la imagen.';
                return;
            }
            this.uploading = true;
            this.$wire.upload('{{ $field }}', new File([blob], '{{ $field }}.jpg', { type: 'image/jpeg' }),
                () => { this.uploading = false; this.cancelCrop(); },
                () => { this.uploading = false; this.error = 'No se pudo subir la imagen. Inténtalo de nuevo.'; });
        }, 'image/jpeg', 0.95);
    },
    cancelCrop() {
        if (this.cropper) this.cropper.destroy();
        this.cropper = null;
        this.ready = false;
        if (this.objectUrl) URL.revokeObjectURL(this.objectUrl);
        this.objectUrl = null;
        this.$refs.editor.classList.add('hidden');
    },
    destroy() {
        this.destroyed = true;
        this.stopCamera();
        this.cancelCrop();
    }
}">
    @if ($camera)
        <div class="flex gap-2">
            <button type="button" x-on:click="startCamera()" x-bind:disabled="uploading || cameraStarting" class="flex-1 px-4 py-2 bg-primary/10 text-primary rounded-xl font-semibold text-sm hover:bg-primary/20 transition-colors">📷 Tomar Foto</button>
            <label class="flex-1 cursor-pointer">
                <span class="block px-4 py-2 bg-silver/30 text-titanium rounded-xl font-semibold text-sm hover:bg-silver/50 transition-colors text-center">📁 Subir Archivo</span>
                <input type="file" accept="image/jpeg,image/png" class="hidden" x-on:change="selectFile($event)" x-bind:disabled="uploading">
            </label>
        </div>
        <div x-show="cameraOpen" x-cloak class="mt-3 border-2 border-dashed border-primary rounded-xl p-4">
            <div class="relative bg-black rounded-lg overflow-hidden" style="aspect-ratio: 16/10;">
                <video x-ref="video" autoplay playsinline muted class="w-full h-full object-cover"></video>
            </div>
            <div class="flex gap-2 mt-3">
                <button type="button" x-on:click="capture()" class="flex-1 px-4 py-2 bg-primary text-white rounded-xl font-semibold text-sm hover:bg-primary/90 transition-colors">📸 Capturar</button>
                <button type="button" x-on:click="stopCamera()" class="px-4 py-2 bg-red-500 text-white rounded-xl font-semibold text-sm hover:bg-red-600 transition-colors">✕ Cancelar</button>
            </div>
        </div>
    @else
        <input type="file" accept="image/jpeg,image/png" x-on:change="selectFile($event)" x-bind:disabled="uploading" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 cursor-pointer">
    @endif
    <div x-ref="editor" class="hidden mt-3 border-2 border-dashed border-primary rounded-xl p-4">
        <div class="mb-3"><img x-ref="image" alt="Imagen para recortar" style="max-width: 100%; display: block;"></div>
        <div class="flex gap-2">
            <button type="button" x-on:click="crop()" x-bind:disabled="uploading || !ready" class="flex-1 px-4 py-2 bg-primary text-white rounded-xl font-semibold text-sm hover:bg-primary/90 transition-colors">✂️ Recortar y Usar</button>
            <button type="button" x-on:click="cancelCrop()" x-bind:disabled="uploading" class="px-4 py-2 bg-red-500 text-white rounded-xl font-semibold text-sm hover:bg-red-600 transition-colors">✕ Cancelar</button>
        </div>
    </div>
    <p x-show="uploading" x-cloak class="text-xs text-primary mt-1">Subiendo...</p>
    <p x-show="error" x-text="error" x-cloak role="alert" class="text-red-500 text-xs mt-1"></p>
</div>
