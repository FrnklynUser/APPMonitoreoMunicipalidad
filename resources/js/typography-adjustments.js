// Typography Adjustments - Ensuring consistency across all modules

document.addEventListener('DOMContentLoaded', function() {
    // Ensure all dashboard titles maintain consistent sizing
    const dashboardTitles = document.querySelectorAll('h1.text-3xl, .dashboard-title, .main-title');
    dashboardTitles.forEach(title => {
        title.style.fontSize = '1.875rem'; // 30px
        title.style.lineHeight = '2.25rem'; // 36px
    });

    // Ensure all section titles maintain consistent sizing
    const sectionTitles = document.querySelectorAll('h2.text-xl, h3.text-lg, .section-title, .subtitle');
    sectionTitles.forEach(title => {
        title.style.fontSize = '1.25rem'; // 20px
        title.style.lineHeight = '1.75rem'; // 28px
    });

    // Ensure all form labels maintain consistent sizing
    const formLabels = document.querySelectorAll('label.text-sm, .form-label');
    formLabels.forEach(label => {
        label.style.fontSize = '0.875rem'; // 14px
        label.style.lineHeight = '1.25rem'; // 20px
    });

    // Ensure all form inputs maintain consistent sizing
    const formInputs = document.querySelectorAll('input.text-base, select.text-base, textarea.text-base, .form-input, .form-select, .form-textarea');
    formInputs.forEach(input => {
        input.style.fontSize = '1rem'; // 16px
        input.style.lineHeight = '1.5rem'; // 24px
    });

    // Ensure readonly/autocompleted fields maintain same sizing as regular inputs
    const readonlyInputs = document.querySelectorAll('input[readonly], input.form-input[readonly], input.dni-input, .autocompleted-field');
    readonlyInputs.forEach(input => {
        input.style.fontSize = '1rem'; // 16px
        input.style.lineHeight = '1.5rem'; // 24px
    });

    // Ensure all table text maintains consistent sizing
    const tableText = document.querySelectorAll('td .text-sm, th .text-sm, .table-text, .text-sm.table-text');
    tableText.forEach(element => {
        element.style.fontSize = '0.875rem'; // 14px
        element.style.lineHeight = '1.25rem'; // 20px
    });

    // Ensure all small text (helper text, error messages) maintains consistent sizing
    const smallText = document.querySelectorAll('.text-xs, .helper-text, .error-message, .success-message, .validation-message');
    smallText.forEach(element => {
        element.style.fontSize = '0.75rem'; // 12px
        element.style.lineHeight = '1rem'; // 16px
    });

    // Special handling for RENIEC autocompleted fields to ensure they match regular input sizing
    const dniInputs = document.querySelectorAll('#dni, #nombres, #apellidos, input.dni-input');
    dniInputs.forEach(input => {
        input.style.fontSize = '1rem'; // 16px
        input.style.lineHeight = '1.5rem'; // 24px
    });
});

// Utility function to normalize typography across dynamic content
function normalizeTypography() {
    // This can be called after dynamic content is added to ensure consistency
    const dashboardTitles = document.querySelectorAll('h1.text-3xl, .dashboard-title, .main-title');
    dashboardTitles.forEach(title => {
        title.style.fontSize = '1.875rem';
        title.style.lineHeight = '2.25rem';
    });

    const formInputs = document.querySelectorAll('input.text-base, select.text-base, textarea.text-base');
    formInputs.forEach(input => {
        if (!input.hasAttribute('style') || !input.style.fontSize) {
            input.style.fontSize = '1rem';
            input.style.lineHeight = '1.5rem';
        }
    });
}

// Make normalizeTypography globally available
window.normalizeTypography = normalizeTypography;