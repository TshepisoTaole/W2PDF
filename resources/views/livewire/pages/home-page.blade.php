<div class="converter-shell space-y-9">
    <section class="grid gap-6 lg:grid-cols-[minmax(0,1.2fr)_minmax(320px,0.8fr)]">
        <article class="surface-panel rounded-3xl p-7 sm:p-10">
            <p class="label-chip">Word to PDF</p>
            <h1 class="mt-5 text-4xl font-semibold tracking-tight text-slate-950 sm:text-5xl">
                Upload your Word file and download a PDF in one flow.
            </h1>
            <p class="mt-4 max-w-2xl text-base leading-8 text-slate-600">
                Drag and drop a <span class="font-semibold text-slate-900">.docx</span> document or browse from your
                computer. We convert it on the server, then provide a secure download link.
            </p>

            <div class="mt-8 grid gap-3 sm:grid-cols-3">
                <div class="metric-card">
                    <p>Input</p>
                    <strong>.docx only</strong>
                </div>
                <div class="metric-card">
                    <p>Max size</p>
                    <strong>12 MB</strong>
                </div>
                <div class="metric-card">
                    <p>Output</p>
                    <strong>PDF file</strong>
                </div>
            </div>
        </article>

        <aside class="surface-panel rounded-3xl p-7 sm:p-8">
            <h2 class="text-xl font-semibold text-slate-950">How it works</h2>
            <ol class="mt-4 space-y-3 text-sm leading-7 text-slate-600">
                <li><span class="step-dot">1</span>Select or drag a Word document.</li>
                <li><span class="step-dot">2</span>Click <span class="font-semibold text-slate-900">Convert to PDF</span>.</li>
                <li><span class="step-dot">3</span>Download once conversion completes.</li>
            </ol>
            <p class="mt-6 rounded-2xl bg-[var(--accent-soft)] px-4 py-3 text-xs leading-6 text-[var(--ink-2)]">
                This version is optimized for xneelo shared hosting and supports <strong>.docx</strong> documents.
            </p>
        </aside>
    </section>

    <section
        x-data="{
            dragging: false,
            dragDepth: 0,
            progress: 0,
            uploading: false,
            handleDragEnter() {
                this.dragDepth += 1;
                this.dragging = true;
            },
            handleDragLeave() {
                this.dragDepth = Math.max(0, this.dragDepth - 1);
                this.dragging = this.dragDepth > 0;
            },
            handleDrop(event) {
                this.dragDepth = 0;
                this.dragging = false;

                const files = event.dataTransfer?.files;
                if (!files || files.length === 0) {
                    return;
                }

                const transfer = new DataTransfer();
                transfer.items.add(files[0]);
                this.$refs.wordInput.files = transfer.files;
                this.$refs.wordInput.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }"
        x-on:livewire-upload-start="uploading = true; progress = 0"
        x-on:livewire-upload-progress="progress = $event.detail.progress"
        x-on:livewire-upload-finish="uploading = false; progress = 100; dragging = false; dragDepth = 0"
        x-on:livewire-upload-error="uploading = false; dragging = false; dragDepth = 0"
        class="surface-panel relative rounded-3xl p-7 sm:p-10"
    >
        <div class="space-y-6">
            <div
                class="upload-zone relative rounded-3xl p-8 sm:p-10"
                x-bind:class="{ 'is-dragging': dragging }"
                x-on:dragenter.prevent="handleDragEnter()"
                x-on:dragover.prevent="dragging = true"
                x-on:dragleave.prevent="handleDragLeave()"
                x-on:drop.prevent="handleDrop($event)"
            >
                <input
                    type="file"
                    x-ref="wordInput"
                    wire:model="wordFile"
                    accept=".docx"
                    class="absolute inset-0 z-10 h-full w-full cursor-pointer opacity-0"
                />

                <div class="pointer-events-none text-center">
                    <p class="text-sm font-semibold uppercase tracking-[0.16em] text-[var(--accent)]">
                        Drop .docx here
                    </p>
                    <h3 class="mt-3 text-2xl font-semibold tracking-tight text-slate-950 sm:text-3xl">
                        Drag file here or click to browse
                    </h3>
                    <p class="mt-3 text-sm text-slate-600">
                        Word documents only, maximum 12 MB
                    </p>
                </div>
            </div>

            <div x-cloak x-show="uploading" x-transition class="space-y-2 rounded-2xl border border-slate-200 bg-white p-4">
                <p class="text-sm font-medium text-slate-700">Uploading file: <span x-text="progress + '%'"></span></p>
                <div class="h-2 overflow-hidden rounded-full bg-slate-200">
                    <div class="h-full rounded-full bg-[var(--accent)] transition-all duration-200" x-bind:style="'width: ' + progress + '%'"></div>
                </div>
            </div>

            @if ($selectedFileName)
                <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-[0.14em] text-slate-500">Selected file</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">{{ $selectedFileName }}</p>
                    </div>
                    <button type="button" wire:click="clearFile" class="text-sm font-semibold text-[var(--ink-2)] transition hover:opacity-80">
                        Remove
                    </button>
                </div>
            @endif

            @error('wordFile')
                <p class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ $message }}</p>
            @enderror

            @if ($errorMessage)
                <p class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ $errorMessage }}</p>
            @endif

            @if ($statusMessage)
                <p class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ $statusMessage }}</p>
            @endif

            <div class="flex flex-wrap items-center gap-3">
                <button
                    type="button"
                    wire:click="convert"
                    wire:loading.attr="disabled"
                    wire:target="convert,wordFile"
                    @disabled(!$selectedFileName)
                    class="action-btn action-btn-primary disabled:cursor-not-allowed disabled:opacity-45"
                >
                    <span wire:loading.remove wire:target="convert">Convert to PDF</span>
                    <span wire:loading wire:target="convert" class="inline-flex items-center gap-2">
                        <span class="loader-dot"></span>
                        Converting...
                    </span>
                </button>

                @if ($downloadUrl)
                    <a
                        href="{{ $downloadUrl }}"
                        x-on:click="setTimeout(() => $wire.markDownloadStarted(), 140)"
                        class="action-btn action-btn-outline"
                        wire:loading.class="pointer-events-none opacity-50"
                        wire:target="convert"
                    >
                        Download PDF
                    </a>
                @endif
            </div>
        </div>

        <div wire:loading.flex wire:target="convert" class="loading-mask absolute inset-0 rounded-3xl">
            <div class="loading-card">
                <span class="loader-spinner"></span>
                <p class="text-base font-semibold text-slate-900">Converting document...</p>
                <p class="text-sm text-slate-600">Please wait while we generate your PDF.</p>
            </div>
        </div>
    </section>
</div>
