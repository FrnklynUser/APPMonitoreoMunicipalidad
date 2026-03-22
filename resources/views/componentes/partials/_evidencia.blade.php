<div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
    <div class="px-6 py-5 sm:px-8 border-b border-gray-200">
        <h3 class="text-xl leading-6 font-bold text-gray-900 uppercase">
            SECCIÓN 4: EVIDENCIA DIGITAL
        </h3>
        <p class="mt-1 text-sm text-gray-500">Adjunte fotografías o videos que respalden el reporte</p>
    </div>
    <div class="px-6 py-6 sm:p-8">
        <div class="mb-6">
            <p class="mt-1 text-sm text-gray-600">
                <span class="ml-2"><strong class="text-red-600">Se requiere mínimo un archivo (imagen o video).</strong></span>
            </p>
        </div>

        <!-- Evidence Requirements Notice -->
        <div class="mb-8 overflow-hidden bg-gray-50 border border-gray-200 rounded-xl shadow-sm">
            <div class="px-4 py-3 bg-gray-100 border-b border-gray-200 flex items-center">
                <span class="text-sm font-bold text-gray-700 uppercase tracking-wider">📋 Requisitos</span>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Photo Requirements -->
                <div class="space-y-3">
                    <div class="flex items-center space-x-2 text-blue-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <h5 class="text-sm font-bold uppercase">Fotografías</h5>
                    </div>
                    <ul class="space-y-2 text-xs text-gray-600">
                        <li class="flex items-start">
                            <span class="mr-2 text-blue-500">•</span>
                            <span><strong>Formato:</strong> JPG / PNG</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2 text-blue-500">•</span>
                            <span><strong>Tamaño máximo:</strong> 10MB por archivo</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2 text-blue-500">•</span>
                            <span><strong>Resolución mínima:</strong> 400x300 píxeles</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2 text-blue-500">•</span>
                            <span><strong>Imagen clara:</strong> Sin desenfoque ni alteraciones</span>
                        </li>
                    </ul>
                </div>

                <!-- Video Requirements -->
                <div class="space-y-3">
                    <div class="flex items-center space-x-2 text-indigo-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                        <h5 class="text-sm font-bold uppercase">Videos</h5>
                    </div>
                    <ul class="space-y-2 text-xs text-gray-600">
                        <li class="flex items-start">
                            <span class="mr-2 text-indigo-500">•</span>
                            <span><strong>Formato:</strong> MP4 / MOV</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2 text-indigo-500">•</span>
                            <span><strong>Tamaño máximo:</strong> 50MB</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2 text-indigo-500">•</span>
                            <span><strong>Original:</strong> Grabación real del incidente</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="flex flex-col gap-6">
            <!-- Photos Column -->
            <div>
                <!-- Photos Preview -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2"><strong>Vista previa de fotografías</strong></label>
                    <div id="fotos-preview" class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-2 min-h-[140px] bg-gray-50 rounded-xl border border-gray-200 p-4 shadow-inner">
                        <p class="text-xs text-gray-400 col-span-full text-center py-8">No hay fotos seleccionadas</p>
                    </div>
                </div>

                <!-- Photos Upload -->
                <div>
                    <label for="fotos" class="block text-sm font-medium text-gray-700 mb-2">Fotografías</label>
                    <label for="fotos" class="block cursor-pointer">
                        <div id="fotos-upload-area" class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl bg-white hover:bg-blue-50/50 hover:border-blue-400 transition-all duration-300 group">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-10 w-10 text-gray-400 group-hover:text-blue-500 transition-colors" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600 justify-center">
                                    <span class="bg-white rounded-md font-bold text-blue-600 group-hover:text-blue-700 transition-colors">
                                        <span>Seleccionar fotos</span>
                                    </span>
                                </div>
                                <p class="text-xs text-gray-500">PNG, JPG hasta 10MB cada una. Mínimo 400×300 píxeles, bien enfocadas</p>
                                <p id="fotos-count" class="text-xs text-blue-600 mt-1 hidden"></p>
                            </div>
                        </div>
                    </label>
                    <input id="fotos" name="fotos[]" type="file" class="sr-only" multiple accept="image/*">
                    @error('fotos')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Videos Column -->
            <div>
                <!-- Videos Preview -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2"><strong>Vista previa de videos</strong></label>
                    <div id="videos-preview" class="grid grid-cols-1 gap-6 mb-2 min-h-[140px] bg-gray-50 rounded-xl border border-gray-200 p-4 shadow-inner">
                        <p class="text-xs text-gray-400 col-span-full text-center py-8">No hay videos seleccionados</p>
                    </div>
                </div>

                <!-- Videos Upload -->
                <div>
                    <label for="videos" class="block text-sm font-medium text-gray-700 mb-2">Videos</label>
                    <label for="videos" class="block cursor-pointer">
                        <div id="videos-upload-area" class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl bg-white hover:bg-blue-50/50 hover:border-blue-400 transition-all duration-300 group">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-10 w-10 text-gray-400 group-hover:text-blue-500 transition-colors" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600 justify-center">
                                    <span class="bg-white rounded-md font-bold text-blue-600 group-hover:text-blue-700 transition-colors">
                                        <span>Seleccionar videos</span>
                                    </span>
                                </div>
                                <p class="text-xs text-gray-500">MP4, AVI, MOV hasta 50MB. Máximo 1 video con audio original</p>
                                <p id="videos-count" class="text-xs text-blue-600 mt-1 hidden"></p>
                            </div>
                        </div>
                    </label>
                    <input id="videos" name="videos[]" type="file" class="sr-only" multiple accept="video/*">
                    @error('videos')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fotosInput = document.getElementById('fotos');
    const videosInput = document.getElementById('videos');
    const submitBtn = document.getElementById('submitBtn');

    // File selection handlers
    fotosInput.addEventListener('change', function() {
        const count = this.files.length;
        const fotosCount = document.getElementById('fotos-count');
        const uploadArea = document.getElementById('fotos-upload-area');

        if (count > 0) {
            fotosCount.textContent = `${count} foto(s) seleccionada(s)`;
            fotosCount.classList.remove('hidden');
            uploadArea.classList.add('hidden'); // Hide upload area when files selected
        } else {
            fotosCount.classList.add('hidden');
            uploadArea.classList.remove('hidden'); // Show upload area when no files
        }

        // Show file previews
        showFilePreviews(this.files, 'fotos');
        checkFormValidity();
    });

    videosInput.addEventListener('change', function() {
        const count = this.files.length;
        const videosCount = document.getElementById('videos-count');
        const uploadArea = document.getElementById('videos-upload-area');

        if (count > 0) {
            videosCount.textContent = `${count} video(s) seleccionado(s)`;
            videosCount.classList.remove('hidden');
            uploadArea.classList.add('hidden'); // Hide upload area when files selected
        } else {
            videosCount.classList.add('hidden');
            uploadArea.classList.remove('hidden'); // Show upload area when no files
        }

        // Show file previews
        showFilePreviews(this.files, 'videos');
        checkFormValidity();
    });

    // Function to show file previews
    function showFilePreviews(files, type) {
        const previewContainer = document.getElementById(`${type}-preview`);
        previewContainer.innerHTML = '';

        Array.from(files).forEach((file, index) => {
            const fileSize = (file.size / 1024 / 1024).toFixed(2);

            // Check file size limits
            if (type === 'fotos' && fileSize > 10) {
                Toast.error(`La foto "${file.name}" excede el límite de 10MB`);
                return;
            }
            if (type === 'videos' && fileSize > 50) {
                Toast.error(`El video "${file.name}" excede el límite de 50MB`);
                return;
            }

            const previewItem = document.createElement('div');
            previewItem.className = 'relative group';

            if (type === 'fotos') {
                // Image preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewItem.innerHTML = `
                        <div class="relative">
                            <img src="${e.target.result}" alt="Vista previa" class="w-full h-56 object-cover rounded-lg border-2 border-gray-200 shadow-sm">
                            <button type="button" onclick="removeFile('${type}', ${index})" class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                            <div class="absolute bottom-2 left-2 bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded">
                                ${fileSize}MB
                            </div>
                        </div>
                    `;
                };
                reader.readAsDataURL(file);
            } else {
                // Video preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewItem.innerHTML = `
                        <div class="relative">
                            <video src="${e.target.result}" class="w-full h-56 object-cover rounded-lg border-2 border-gray-200 shadow-sm" muted></video>
                            <button type="button" onclick="removeFile('${type}', ${index})" class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                            <div class="absolute bottom-2 left-2 bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded">
                                ${fileSize}MB
                            </div>
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293H15M9 10V9a2 2 0 012-2h2a2 2 0 012 2v1"></path>
                                </svg>
                            </div>
                        </div>
                    `;
                };
                reader.readAsDataURL(file);
            }

            previewContainer.appendChild(previewItem);
        });
    }

    // Function to remove file from preview
    window.removeFile = function(type, index) {
        const input = document.getElementById(type);
        const dt = new DataTransfer();

        Array.from(input.files).forEach((file, i) => {
            if (i !== index) {
                dt.items.add(file);
            }
        });

        input.files = dt.files;

        // Trigger change event to update previews
        input.dispatchEvent(new Event('change'));
    };

    function checkFormValidity() {
        // This function checks form validity in case it's called from other scripts
        if (window.checkFormValidity && typeof window.checkFormValidity === 'function') {
            window.checkFormValidity();
        } else if (typeof checkFormValidityGlobal === 'function') {
            checkFormValidityGlobal();
        }
    }
});
</script>