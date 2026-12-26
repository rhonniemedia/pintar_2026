<div id="modal-container"
    x-data="{
        open: false,
        fotoFile: @js($student->photo ? basename($student->photo) : null),
        fotoPreview: @js($student->photo ? \Storage::url($student->photo) : null),
        existingPhoto: @js((bool) $student->photo),
        errorsPhoto: {},
        hasErrorPhoto: false,

        handleFoto(e) {
            const file = e.target.files[0];
            if (!file) return;
            this.fotoFile = file.name;
            this.existingPhoto = false;
            this.errorsPhoto = {};
            this.hasErrorPhoto = false;

            const reader = new FileReader();
            reader.onload = (ev) => { this.fotoPreview = ev.target.result; };
            reader.readAsDataURL(file);
        },

        handleResponse(detail) {
            if (detail.successful) {
                this.open = false;
                return;
            }
            this.errorsPhoto = {};
            if (detail.xhr.status === 422) {
                try {
                    this.errorsPhoto = JSON.parse(detail.xhr.response).errors ?? {};
                } catch (e) {}
            }
            this.hasErrorPhoto = Object.keys(this.errorsPhoto).length > 0;
        },

        errPhoto(field) {
            return this.errorsPhoto[field]?.[0] ?? null;
        }
    }"
    x-init="
        setTimeout(() => open = true, 50);
        $watch('open', value => { if (!value) setTimeout(() => document.getElementById('modal-container').outerHTML = '<div id=\'modal-container\'></div>', 300) })
    "
    @close-modal.window="open = false">

    <x-ui.modal
        show="open"
        maxWidth="xl"
        title="Upload Pas Foto"
        :subtitle="mb_strtoupper($student->name)"
        icon="camera"
        :form="[
            'id' => 'edit-photo-form',
            'hx-post' => route('admin.students.edit.photo.update', $student->id),
            'hx-encoding' => 'multipart/form-data',
            'hx-swap' => 'none',
            '@htmx:after-request' => 'saving = false; handleResponse($event.detail)',
        ]"
        :buttons="[
            ['type' => 'cancel'],
            ['type' => 'submit', 'label' => 'Simpan Foto'],
        ]">

        @method('PUT')

        {{-- Info box --}}
        <div class="flex gap-3 items-start bg-blue-50 border border-blue-200 rounded-2xl px-4 py-3.5">
            <i data-lucide="info" class="text-blue-500 size-5 mt-0.5 flex-shrink-0"></i>
            <p class="text-xs font-medium text-blue-800 leading-relaxed">
                Foto harus berupa foto formal terbaru (maks. 6 bulan terakhir), dengan latar belakang <strong>merah atau biru</strong>. Wajah terlihat jelas, tidak memakai kacamata atau topi.
            </p>
        </div>

        {{-- Muncul saat server tolak file --}}
        <div x-show="hasErrorPhoto" x-transition x-cloak
            class="flex gap-3 items-start bg-red-50 border border-red-200 rounded-2xl px-4 py-3.5">
            <i data-lucide="alert-triangle" class="text-error size-5 mt-0.5 flex-shrink-0"></i>
            <div>
                <p class="text-sm font-black text-red-700 mb-1">Upload foto gagal:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    <template x-for="(msgs, field) in errorsPhoto" :key="field">
                        <template x-for="msg in msgs" :key="msg">
                            <li class="text-sm text-red-600" x-text="msg"></li>
                        </template>
                    </template>
                </ul>
            </div>
        </div>

        {{-- Ketentuan pas foto --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            @foreach([
            ['icon' => 'image', 'label' => 'Format', 'desc' => 'JPG atau PNG'],
            ['icon' => 'hard-drive', 'label' => 'Ukuran File', 'desc' => 'Maks. 1 MB'],
            ['icon' => 'maximize', 'label' => 'Dimensi', 'desc' => '3×4 atau 4×6 cm'],
            ['icon' => 'palette', 'label' => 'Latar', 'desc' => 'Merah / Biru'],
            ] as $item)
            <div class="flex flex-col items-center gap-2 p-4 bg-slate-50 rounded-2xl border border-border text-center">
                <div class="size-10 rounded-full bg-primary/10 flex items-center justify-center">
                    <i data-lucide="{{ $item['icon'] }}" class="text-primary size-5"></i>
                </div>
                <span class="text-[11px] font-bold text-foreground leading-tight">{{ $item['label'] }}</span>
                <span class="text-[11px] text-secondary leading-tight">{{ $item['desc'] }}</span>
            </div>
            @endforeach
        </div>

        {{-- Upload area --}}
        <div class="space-y-2.5">
            <label class="text-xs font-black text-secondary uppercase tracking-wider">
                File Foto <span class="text-error">*</span>
            </label>

            {{-- Empty state: belum ada foto --}}
            <div x-show="!fotoPreview"
                @click="$refs.inputFoto.click()"
                :class="errPhoto('photo') ? 'border-red-400 bg-red-50/40 hover:border-red-500' : 'border-border hover:border-primary/50 hover:bg-primary/5'"
                class="border-2 border-dashed rounded-2xl p-8 text-center cursor-pointer transition-all group">

                <div class="size-14 rounded-full flex items-center justify-center mx-auto mb-3 transition-colors"
                    :class="errPhoto('photo') ? 'bg-red-100' : 'bg-slate-100 group-hover:bg-primary/10'">
                    <i data-lucide="camera" class="size-6 transition-colors"
                        :class="errPhoto('photo') ? 'text-red-400' : 'text-slate-400 group-hover:text-primary'"></i>
                </div>
                <p class="text-sm font-bold text-foreground mb-1">Klik untuk memilih foto</p>
                <p class="text-xs text-secondary">atau seret & lepas file ke sini</p>

                <p class="text-xs text-error font-bold mt-3 flex items-center justify-center gap-1.5" x-show="errPhoto('photo')" x-cloak>
                    <i data-lucide="alert-circle" class="size-4"></i>
                    <span x-text="errPhoto('photo')"></span>
                </p>
            </div>

            {{-- Preview state --}}
            <div x-show="fotoPreview" class="relative" x-cloak>
                <div class="flex flex-col sm:flex-row items-center gap-5 p-5 rounded-2xl border-2 transition-colors"
                    :class="errPhoto('photo') ? 'bg-red-50 border-red-300' : 'bg-primary/5 border-primary/20'">

                    <div class="flex-shrink-0">
                        <img :src="fotoPreview" alt="Preview Pas Foto"
                            class="w-[90px] h-[120px] object-cover rounded-xl shadow-sm border-2"
                            :class="errPhoto('photo') ? 'border-red-300' : 'border-primary/30'">
                    </div>

                    <div class="flex-1 text-center sm:text-left">

                        {{-- Status --}}
                        <div x-show="existingPhoto && !errPhoto('photo')" x-cloak class="flex items-center justify-center sm:justify-start gap-1.5 mb-2">
                            <i data-lucide="circle-check-big" class="text-blue-500 size-4"></i>
                            <span class="text-xs font-black text-blue-700">Foto tersimpan saat ini</span>
                        </div>
                        <div x-show="!existingPhoto && !errPhoto('photo')" x-cloak class="flex items-center justify-center sm:justify-start gap-1.5 mb-2">
                            <i data-lucide="circle-check-big" class="text-emerald-500 size-4"></i>
                            <span class="text-xs font-black text-emerald-700">Foto berhasil dipilih</span>
                        </div>
                        <div x-show="errPhoto('photo')" x-cloak class="flex items-center justify-center sm:justify-start gap-1.5 mb-2">
                            <i data-lucide="x-circle" class="text-red-500 size-4"></i>
                            <span class="text-xs font-black text-red-700" x-text="errPhoto('photo')"></span>
                        </div>

                        <p class="text-sm font-bold text-foreground truncate max-w-[200px]" x-text="fotoFile"></p>
                        <p class="text-[11px] text-secondary mt-0.5">Pastikan wajah terlihat jelas</p>

                        <button type="button"
                            @click="fotoFile = null; fotoPreview = null; existingPhoto = false; errorsPhoto = {}; hasErrorPhoto = false; $refs.inputFoto.value = ''"
                            class="mt-3 inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-error border border-error/30 rounded-xl hover:bg-error/10 transition-all cursor-pointer">
                            <i data-lucide="trash-2" class="size-3.5"></i> Ganti Foto
                        </button>
                    </div>
                </div>
            </div>

            {{-- Input file tersembunyi --}}
            <input type="file" x-ref="inputFoto" name="photo" accept=".jpg,.jpeg,.png" class="hidden" @change="handleFoto($event)">
        </div>
    </x-ui.modal>
</div>