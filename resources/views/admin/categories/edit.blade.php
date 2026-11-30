@extends('admin.layouts.admin')

@section('title', 'Ubah Kategori: ' . $category->name)
@section('page_title', 'Ubah Data Kategori')
@section('page_description', 'Perbarui nama, slug, foto sampul, atau deskripsi untuk ' . $category->name)

@section('header_actions')
    <a href="{{ route('admin.categories.index') }}" 
       class="inline-flex items-center space-x-1.5 px-3 py-1.5 bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-semibold rounded-lg transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        <span>Kembali ke Daftar</span>
    </a>
@endsection

@section('content')
    <div class="max-w-4xl mx-auto">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-stone-200/90 shadow-xs p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <!-- Category Basic Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-stone-800 uppercase tracking-wider mb-2">
                        Nama Kategori <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" required 
                           class="w-full px-4 py-2.5 text-xs rounded-xl border border-stone-300 focus:outline-none focus:border-[#8B5E3C] focus:ring-1 focus:ring-[#8B5E3C]">
                </div>

                <!-- Slug -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-stone-800 uppercase tracking-wider mb-2">
                        Slug URL <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" required
                           class="w-full px-4 py-2.5 text-xs rounded-xl border border-stone-300 focus:outline-none focus:border-[#8B5E3C] focus:ring-1 focus:ring-[#8B5E3C]">
                </div>

                <!-- Image Section (Upload & URL) -->
                <div class="md:col-span-2">
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-bold text-stone-800 uppercase tracking-wider">
                            Gambar Sampul Kategori <span class="text-stone-400 font-normal lowercase">(upload berkas baru atau perbarui url)</span>
                        </label>
                    </div>

                    <input type="hidden" name="remove_image" id="removeImageInput" value="0">

                    <!-- Tab Switcher -->
                    <div class="flex items-center space-x-1.5 mb-3 bg-stone-100 p-1 rounded-xl w-fit border border-stone-200">
                        <button type="button" id="tabUploadBtn" onclick="switchImageTab('upload')"
                                class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-all flex items-center space-x-1.5 bg-white text-stone-800 shadow-xs cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-[#8B5E3C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            <span>Upload File</span>
                        </button>
                        <button type="button" id="tabUrlBtn" onclick="switchImageTab('url')"
                                class="px-3.5 py-1.5 rounded-lg text-xs font-medium transition-all flex items-center space-x-1.5 text-stone-600 hover:text-stone-900 cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                            </svg>
                            <span>Input URL</span>
                        </button>
                    </div>

                    <!-- Panel Upload File -->
                    <div id="panelUpload" class="space-y-2">
                        <div id="dropZone" 
                             class="border-2 border-dashed border-stone-300 hover:border-[#8B5E3C] rounded-2xl p-6 text-center transition-colors bg-stone-50/50 hover:bg-[#8B5E3C]/5 relative cursor-pointer"
                             onclick="document.getElementById('imageFileInput').click()">
                            <input type="file" name="image_file" id="imageFileInput" accept="image/jpeg,image/png,image/webp,image/gif" class="hidden">
                            <div class="flex flex-col items-center justify-center space-y-2">
                                <div class="w-10 h-10 rounded-full bg-[#8B5E3C]/10 text-[#8B5E3C] flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <p class="text-xs text-stone-700">
                                    <span class="font-semibold text-[#8B5E3C]">Klik untuk unggah gambar sampul baru</span> atau seret berkas ke sini
                                </p>
                                <p class="text-[11px] text-stone-400">Format yang didukung: JPG, PNG, WEBP, atau GIF (Maks. 5 MB)</p>
                            </div>
                        </div>
                        @error('image_file')
                            <p class="text-xs text-rose-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Panel URL -->
                    <div id="panelUrl" class="hidden space-y-2">
                        <input type="text" name="image" id="imageUrlInput" value="{{ old('image', $category->image) }}" 
                               placeholder="/storage/products/aurelia-ruffle-peplum-blouse.jpg"
                               class="w-full px-4 py-2.5 text-xs rounded-xl border border-stone-300 focus:outline-none focus:border-[#8B5E3C] focus:ring-1 focus:ring-[#8B5E3C]">
                        <p class="text-[11px] text-stone-400">Tempelkan tautan gambar web langsung (URL) dengan format gambar valid.</p>
                        @error('image')
                            <p class="text-xs text-rose-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Unified Image Preview Container -->
                    <div id="imagePreviewContainer" class="mt-4 {{ $category->image ? '' : 'hidden' }} p-3 bg-stone-50 rounded-xl border border-stone-200">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] text-stone-600 font-semibold flex items-center space-x-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block"></span>
                                <span>Pratinjau Foto</span>
                            </span>
                            <button type="button" onclick="clearSelectedImage()" class="text-[11px] text-rose-500 hover:text-rose-700 font-medium cursor-pointer">
                                Hapus Foto
                            </button>
                        </div>
                        <div class="flex items-center space-x-3">
                            <img id="imagePreview" src="{{ $category->image }}" alt="Pratinjau" class="w-20 h-24 object-cover rounded-lg border border-stone-200 bg-white shadow-2xs">
                            <div class="text-xs space-y-1">
                                <p id="previewTitle" class="font-semibold text-stone-800">
                                    {{ $category->image ? 'Gambar Saat Ini' : 'Berkas Siap Digunakan' }}
                                </p>
                                <p id="previewSubtitle" class="text-[11px] text-stone-500 break-all">
                                    {{ $category->image ? (str_starts_with($category->image, '/storage/') ? 'Gambar terunggah di penyimpanan lokal' : $category->image) : '' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-stone-800 uppercase tracking-wider mb-2">
                        Deskripsi & Rincian Kategori
                    </label>
                    <textarea name="description" rows="4" 
                              class="w-full px-4 py-2.5 text-xs rounded-xl border border-stone-300 focus:outline-none focus:border-[#8B5E3C] focus:ring-1 focus:ring-[#8B5E3C]">{{ old('description', $category->description) }}</textarea>
                </div>
            </div>

            <!-- Submit Actions -->
            <div class="pt-4 border-t border-stone-200 flex items-center justify-between">
                <span class="text-xs text-stone-500 font-medium">
                    Digunakan oleh: <strong class="text-stone-800">{{ $category->products()->count() }} produk</strong>
                </span>

                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.categories.index') }}" class="px-5 py-2.5 rounded-xl border border-stone-300 text-stone-600 hover:bg-stone-100 text-xs font-semibold transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-[#8B5E3C] hover:bg-[#724b2f] text-white text-xs font-semibold rounded-xl shadow-xs transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        const fileInput = document.getElementById('imageFileInput');
        const urlInput = document.getElementById('imageUrlInput');
        const preview = document.getElementById('imagePreview');
        const container = document.getElementById('imagePreviewContainer');
        const previewTitle = document.getElementById('previewTitle');
        const previewSubtitle = document.getElementById('previewSubtitle');
        const dropZone = document.getElementById('dropZone');
        const removeImageInput = document.getElementById('removeImageInput');

        const tabUploadBtn = document.getElementById('tabUploadBtn');
        const tabUrlBtn = document.getElementById('tabUrlBtn');
        const panelUpload = document.getElementById('panelUpload');
        const panelUrl = document.getElementById('panelUrl');

        const originalImage = @json($category->image);
        let currentMode = 'upload';

        function switchImageTab(mode) {
            currentMode = mode;
            if (mode === 'upload') {
                tabUploadBtn.className = "px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-all flex items-center space-x-1.5 bg-white text-stone-800 shadow-xs cursor-pointer";
                tabUploadBtn.querySelector('svg').className = "w-3.5 h-3.5 text-[#8B5E3C]";
                tabUrlBtn.className = "px-3.5 py-1.5 rounded-lg text-xs font-medium transition-all flex items-center space-x-1.5 text-stone-600 hover:text-stone-900 cursor-pointer";
                tabUrlBtn.querySelector('svg').className = "w-3.5 h-3.5 text-stone-400";
                panelUpload.classList.remove('hidden');
                panelUrl.classList.add('hidden');
            } else {
                tabUrlBtn.className = "px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-all flex items-center space-x-1.5 bg-white text-stone-800 shadow-xs cursor-pointer";
                tabUrlBtn.querySelector('svg').className = "w-3.5 h-3.5 text-[#8B5E3C]";
                tabUploadBtn.className = "px-3.5 py-1.5 rounded-lg text-xs font-medium transition-all flex items-center space-x-1.5 text-stone-600 hover:text-stone-900 cursor-pointer";
                tabUploadBtn.querySelector('svg').className = "w-3.5 h-3.5 text-stone-400";
                panelUrl.classList.remove('hidden');
                panelUpload.classList.add('hidden');
            }
        }

        function formatBytes(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
        }

        function handleFile(file) {
            if (!file) return;
            if (!file.type.startsWith('image/')) {
                alert('Silakan pilih berkas gambar yang valid (JPG, PNG, WEBP, GIF).');
                return;
            }

            removeImageInput.value = '0';
            urlInput.value = '';
            preview.src = URL.createObjectURL(file);
            previewTitle.textContent = "Berkas Baru Berhasil Dipilih";
            previewSubtitle.textContent = file.name + ' (' + formatBytes(file.size) + ')';
            container.classList.remove('hidden');
        }

        fileInput.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                handleFile(this.files[0]);
            }
        });

        urlInput.addEventListener('input', function() {
            fileInput.value = '';
            if (this.value.trim()) {
                removeImageInput.value = '0';
                preview.src = this.value.trim();
                previewTitle.textContent = "Gambar dari URL Web";
                previewSubtitle.textContent = this.value.trim();
                container.classList.remove('hidden');
            } else if (originalImage && removeImageInput.value !== '1') {
                preview.src = originalImage;
                previewTitle.textContent = "Gambar Saat Ini";
                previewSubtitle.textContent = originalImage.startsWith('/storage/') ? 'Gambar terunggah di penyimpanan lokal' : originalImage;
            } else {
                container.classList.add('hidden');
            }
        });

        preview.onerror = function() {
            if (currentMode === 'url' && urlInput.value.trim()) {
                previewTitle.textContent = "Gagal Memuat URL Gambar";
                previewSubtitle.textContent = "Tautan tidak dapat dimuat atau bukan gambar langsung yang valid.";
            }
        };

        function clearSelectedImage() {
            removeImageInput.value = '1';
            fileInput.value = '';
            urlInput.value = '';
            preview.src = '';
            container.classList.add('hidden');
        }

        if (dropZone) {
            ['dragenter', 'dragover'].forEach(name => {
                dropZone.addEventListener(name, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropZone.classList.add('border-[#8B5E3C]', 'bg-[#8B5E3C]/10');
                });
            });
            ['dragleave', 'drop'].forEach(name => {
                dropZone.addEventListener(name, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropZone.classList.remove('border-[#8B5E3C]', 'bg-[#8B5E3C]/10');
                });
            });
            dropZone.addEventListener('drop', (e) => {
                const dt = e.dataTransfer;
                if (dt && dt.files && dt.files.length > 0) {
                    fileInput.files = dt.files;
                    handleFile(dt.files[0]);
                }
            });
        }

        @if(old('image') || ($category->image && (str_starts_with($category->image, 'http://') || str_starts_with($category->image, 'https://'))))
            switchImageTab('url');
        @else
            switchImageTab('upload');
        @endif
    </script>
@endsection
