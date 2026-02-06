@props(['type' => 'submit', 'class' => ''])

<button 
    type="{{ $type }}" 
    class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-75 {{ $class }}"
    onclick="showLoading(this)"
    {{ $attributes }}
>
    <span class="flex items-center">
        <svg id="loading-spinner" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <span id="button-text">{{ $slot }}</span>
    </span>
</button>

<script>
function showLoading(button) {
    const spinner = button.querySelector('#loading-spinner');
    const buttonText = button.querySelector('#button-text');
    
    if (spinner && buttonText) {
        spinner.classList.remove('hidden');
        buttonText.textContent = 'Procesando...';
        button.disabled = true;
    }
}
</script>
