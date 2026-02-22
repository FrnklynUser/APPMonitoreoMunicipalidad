<div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
    <div class="px-6 py-5 sm:px-8 border-b border-gray-200">
        <h3 class="text-xl leading-6 font-bold text-gray-900">
            Evidencia del Incidente
        </h3>
        <p class="mt-2 text-base text-gray-500">
            Suba imágenes y videos relacionados con el incidente. <strong class="text-red-600">Mínimo 1 foto o video requerido</strong>.
        </p>
    </div>
    <div class="px-6 py-6 sm:p-8">
        <!-- Evidence Requirements Notice -->
        <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
            <div class="flex items-start">
                <svg class="h-4 w-4 text-yellow-500 mt-0.5 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <div class="ml-2.5">
                    <h4 class="text-xs font-bold text-yellow-800 uppercase tracking-wide">Requisitos de Evidencia</h4>
                    <div class="mt-1 text-xs text-yellow-700 leading-tight">
                        <ul class="list-disc list-inside space-y-0.5">
                            <li><strong>Fotos:</strong> JPG/PNG, min 400px, máx 10MB</li>
                            <li><strong>Videos:</strong> MP4/MOV, máx 50MB, grabación real</li>
                            <li><strong>Calidad:</strong> Imágenes claras y enfocadas</li>
                            <li><strong>Relevancia:</strong> Relacionada al incidente</li>
                            <li><strong>Prohibido:</strong> Contenido borroso o manipulado</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="flex flex-col gap-6">
            <!-- Photos Column -->
            <div>
                <!-- Photos Preview -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Vista Previa de Fotos</label>
                    <div id="fotos-preview" class="grid grid-cols-2 md:grid-cols-4 gap-2 mb-2 min-h-[100px] bg-gray-50 rounded border border-gray-200 p-2">
                        <p class="text-xs text-gray-400 col-span-full text-center py-8">No hay fotos seleccionadas</p>
                    </div>
                </div>

                <!-- Photos Upload -->
                <div>
                    <label for="fotos" class="block text-sm font-medium text-gray-700 mb-2">Fotografías</label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md bg-white hover:bg-gray-50 transition-colors">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-10 w-10 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex text-sm text-gray-600 justify-center">
                                <label for="fotos" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                    <span>Seleccionar fotos</span>
                                    <input id="fotos" name="fotos[]" type="file" class="sr-only" multiple accept="image/*">
                                </label>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG hasta 10MB cada una. Mínimo 400×300 píxeles, bien enfocadas</p>
                            <p id="fotos-count" class="text-xs text-blue-600 mt-1 hidden"></p>
                        </div>
                    </div>
                    @error('fotos')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Videos Column -->
            <div>
                <!-- Videos Preview -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Vista Previa de Videos</label>
                    <div id="videos-preview" class="grid grid-cols-1 md:grid-cols-2 gap-2 mb-2 min-h-[100px] bg-gray-50 rounded border border-gray-200 p-2">
                        <p class="text-xs text-gray-400 col-span-full text-center py-8">No hay videos seleccionados</p>
                    </div>
                </div>

                <!-- Videos Upload -->
                <div>
                    <label for="videos" class="block text-sm font-medium text-gray-700 mb-2">Videos</label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md bg-white hover:bg-gray-50 transition-colors">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-10 w-10 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex text-sm text-gray-600 justify-center">
                                <label for="videos" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                    <span>Seleccionar videos</span>
                                    <input id="videos" name="videos[]" type="file" class="sr-only" multiple accept="video/*">
                                </label>
                            </div>
                            <p class="text-xs text-gray-500">MP4, AVI, MOV hasta 50MB cada uno. Grabación real del incidente</p>
                            <p id="videos-count" class="text-xs text-blue-600 mt-1 hidden"></p>
                        </div>
                    </div>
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

        if (count > 0) {
            fotosCount.textContent = `${count} foto(s) seleccionada(s)`;
            fotosCount.classList.remove('hidden');
        } else {
            fotosCount.classList.add('hidden');
        }

        // Show file previews
        showFilePreviews(this.files, 'fotos');
        checkFormValidity();
    });

    videosInput.addEventListener('change', function() {
        const count = this.files.length;
        const videosCount = document.getElementById('videos-count');

        if (count > 0) {
            videosCount.textContent = `${count} video(s) seleccionado(s)`;
            videosCount.classList.remove('hidden');
        } else {
            videosCount.classList.add('hidden');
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
                            <img src="${e.target.result}" alt="Vista previa" class="w-full h-32 object-cover rounded-lg border-2 border-gray-200">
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
                            <video src="${e.target.result}" class="w-full h-32 object-cover rounded-lg border-2 border-gray-200" muted></video>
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