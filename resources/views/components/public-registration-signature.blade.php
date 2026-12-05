@props(['value' => null])
<div wire:ignore x-data="{
    drawing: false,
    hasInk: @js((bool) $value),
    saved: @js($value),
    init() { this.$nextTick(() => this.resize()); },
    resize() {
        const canvas = this.$refs.canvas;
        const ratio = Math.min(window.devicePixelRatio || 1, 2);
        const rect = canvas.getBoundingClientRect();
        if (this.hasInk && canvas.width && canvas.dataset.ready) this.saved = canvas.toDataURL('image/png');
        canvas.width = Math.round(rect.width * ratio);
        canvas.height = Math.round(rect.height * ratio);
        canvas.dataset.ready = '1';
        const context = canvas.getContext('2d');
        context.scale(ratio, ratio);
        context.lineCap = 'round';
        context.lineJoin = 'round';
        context.strokeStyle = '#0f172a';
        context.lineWidth = 2.2;
        if (this.saved) {
            const image = new Image();
            image.onload = () => context.drawImage(image, 0, 0, rect.width, rect.height);
            image.src = this.saved;
        }
    },
    start(event) {
        if (event.pointerType === 'mouse' && event.button !== 0) return;
        this.drawing = true;
        this.$refs.canvas.setPointerCapture(event.pointerId);
        const rect = this.$refs.canvas.getBoundingClientRect();
        const context = this.$refs.canvas.getContext('2d');
        context.beginPath();
        context.moveTo(event.clientX - rect.left, event.clientY - rect.top);
    },
    move(event) {
        if (!this.drawing) return;
        const rect = this.$refs.canvas.getBoundingClientRect();
        const context = this.$refs.canvas.getContext('2d');
        context.lineTo(event.clientX - rect.left, event.clientY - rect.top);
        context.stroke();
        this.hasInk = true;
    },
    end() {
        if (!this.drawing) return;
        this.drawing = false;
        if (this.hasInk) {
            this.saved = this.$refs.canvas.toDataURL('image/png');
            this.$wire.set('signature', this.saved, false);
        }
    },
    clear() {
        const canvas = this.$refs.canvas;
        canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
        this.hasInk = false;
        this.saved = null;
        this.$wire.set('signature', null, false);
    }
}" x-on:resize.window.debounce.150ms="resize()">
    <div class="relative rounded-2xl border-2 border-dashed border-gray-300 bg-white overflow-hidden" style="touch-action:none">
        <canvas x-ref="canvas" class="block w-full" style="height:220px;touch-action:none;cursor:crosshair" aria-label="Firma de inscripción"
                x-on:pointerdown.prevent="start($event)" x-on:pointermove.prevent="move($event)"
                x-on:pointerup.prevent="end()" x-on:pointercancel="end()"></canvas>
        <p x-show="!hasInk" class="absolute inset-0 flex items-center justify-center text-gray-300 text-sm font-bold pointer-events-none select-none">✍ Firma aquí</p>
    </div>
    <div class="flex items-center justify-between mt-2">
        <button type="button" x-on:click="clear()" class="text-xs font-bold text-gray-500 hover:text-gray-700 underline">Borrar firma</button>
        <p class="text-xs text-gray-400">Al firmar confirmas que los datos son correctos.</p>
    </div>
</div>
