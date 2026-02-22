/**
 * Forms.js - Form Components
 * Password toggle, Multi-select, Form validation
 */

function initForms() {
    initPasswordToggles();
    initMultiSelects();
}

/* =========================
   PASSWORD TOGGLE
========================= */
function initPasswordToggles() {
    document.querySelectorAll('[data-toggle="password"]').forEach(btn => {
        // Skip if already initialized
        if (btn.dataset.initialized) return;
        btn.dataset.initialized = 'true';

        btn.addEventListener('click', function () {
            const wrap = this.closest('.form-input-icon, .input-icon-wrap');
            const input = wrap ? wrap.querySelector('input') : null;

            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            // Update icon
            const icon = this.querySelector('i, svg');
            if (icon && typeof lucide !== 'undefined') {
                icon.setAttribute('data-lucide', isPassword ? 'eye-off' : 'eye');
                lucide.createIcons();
            }
        });
    });
}

/* =========================
   MULTI SELECT
========================= */
function initMultiSelects() {
    document.querySelectorAll('.multi-select-wrap').forEach(wrap => {
        // Skip if already initialized
        if (wrap.dataset.initialized) return;
        wrap.dataset.initialized = 'true';

        new MultiSelect(wrap);
    });
}

/**
 * MultiSelect Class
 */
class MultiSelect {
    constructor(wrap) {
        this.wrap = wrap;
        this.select = wrap.querySelector('.multi-select');
        this.dropdown = wrap.querySelector('.multi-select-dropdown');
        this.input = wrap.querySelector('.multi-select-input');
        this.options = wrap.querySelectorAll('.multi-select-option');
        this.hiddenInput = wrap.querySelector('input[type="hidden"]');
        this.selectedValues = [];

        this.init();
    }

    init() {
        // Toggle dropdown on click
        this.select.addEventListener('click', (e) => {
            if (e.target.closest('.multi-select-tag button')) return;
            this.toggle();
        });

        // Option selection
        this.options.forEach(option => {
            option.addEventListener('click', (e) => {
                e.stopPropagation();
                this.selectOption(option);
            });
        });

        // Close on outside click
        document.addEventListener('click', (e) => {
            if (!this.wrap.contains(e.target)) {
                this.close();
            }
        });

        // Filter on input
        if (this.input) {
            this.input.addEventListener('input', () => this.filterOptions());
            this.input.addEventListener('focus', () => this.open());
        }

        // Load initial selected values
        this.loadInitialValues();
    }

    loadInitialValues() {
        this.options.forEach(option => {
            if (option.classList.contains('selected')) {
                const value = option.dataset.value;
                const text = option.querySelector('span:last-child')?.textContent || option.textContent;
                this.selectedValues.push(value);
                this.addTag(value, text);
            }
        });
    }

    toggle() {
        this.dropdown.classList.contains('show') ? this.close() : this.open();
    }

    open() {
        this.dropdown.classList.add('show');
        this.select.classList.add('focused');
        if (this.input) this.input.focus();
    }

    close() {
        this.dropdown.classList.remove('show');
        this.select.classList.remove('focused');
        if (this.input) {
            this.input.value = '';
            this.filterOptions();
        }
    }

    selectOption(option) {
        const value = option.dataset.value;
        const text = option.querySelector('span:last-child')?.textContent || option.textContent;

        if (option.classList.contains('selected')) {
            // Deselect
            option.classList.remove('selected');
            this.selectedValues = this.selectedValues.filter(v => v !== value);
            this.removeTag(value);
        } else {
            // Select
            option.classList.add('selected');
            this.selectedValues.push(value);
            this.addTag(value, text);
        }

        this.updateHiddenInput();
        if (this.input) this.input.focus();
    }

    addTag(value, text) {
        const tag = document.createElement('span');
        tag.className = 'multi-select-tag';
        tag.dataset.value = value;
        tag.innerHTML = `
            ${text}
            <button type="button">
                <i data-lucide="x"></i>
            </button>
        `;

        // Insert before input or append
        if (this.input) {
            this.select.insertBefore(tag, this.input);
        } else {
            this.select.appendChild(tag);
        }

        // Initialize icon
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

        // Remove button handler
        tag.querySelector('button').addEventListener('click', (e) => {
            e.stopPropagation();
            this.removeTag(value);
            this.selectedValues = this.selectedValues.filter(v => v !== value);

            const option = this.wrap.querySelector(`[data-value="${value}"]`);
            if (option) option.classList.remove('selected');

            this.updateHiddenInput();
        });
    }

    removeTag(value) {
        const tag = this.select.querySelector(`.multi-select-tag[data-value="${value}"]`);
        if (tag) tag.remove();
    }

    filterOptions() {
        const filter = this.input.value.toLowerCase();
        let hasVisible = false;

        this.options.forEach(option => {
            const text = (option.querySelector('span:last-child')?.textContent || option.textContent).toLowerCase();
            const isVisible = text.includes(filter);
            option.style.display = isVisible ? '' : 'none';
            if (isVisible) hasVisible = true;
        });

        // Show/hide empty message
        let emptyMsg = this.dropdown.querySelector('.multi-select-empty');
        if (!hasVisible) {
            if (!emptyMsg) {
                emptyMsg = document.createElement('div');
                emptyMsg.className = 'multi-select-empty';
                emptyMsg.textContent = 'Nəticə tapılmadı';
                this.dropdown.appendChild(emptyMsg);
            }
            emptyMsg.style.display = '';
        } else if (emptyMsg) {
            emptyMsg.style.display = 'none';
        }
    }

    updateHiddenInput() {
        if (this.hiddenInput) {
            this.hiddenInput.value = this.selectedValues.join(',');
        }
    }

    // Public API
    getValues() {
        return this.selectedValues;
    }

    setValues(values) {
        this.clear();
        values.forEach(value => {
            const option = this.wrap.querySelector(`[data-value="${value}"]`);
            if (option) this.selectOption(option);
        });
    }

    clear() {
        this.selectedValues = [];
        this.select.querySelectorAll('.multi-select-tag').forEach(tag => tag.remove());
        this.options.forEach(opt => opt.classList.remove('selected'));
        this.updateHiddenInput();
    }
}

/* =========================
   FORM VALIDATOR
========================= */
class FormValidator {
    constructor(form, options = {}) {
        this.form = typeof form === 'string' ? document.querySelector(form) : form;
        this.options = {
            errorClass: 'has-error',
            successClass: 'has-success',
            ...options
        };
        this.rules = {};
    }

    addRule(fieldName, rules) {
        this.rules[fieldName] = rules;
        return this;
    }

    validateField(field) {
        const name = field.name;
        const value = field.value.trim();
        const rules = this.rules[name];
        const formGroup = field.closest('.form-group');

        if (!rules || !formGroup) return true;

        // Reset state
        formGroup.classList.remove(this.options.errorClass, this.options.successClass);
        const errorEl = formGroup.querySelector('.form-error span');

        for (const rule of rules) {
            let isValid = true;
            let message = '';

            switch (rule.type) {
                case 'required':
                    isValid = value !== '';
                    message = rule.message || 'Bu sahə mütləqdir';
                    break;

                case 'email':
                    isValid = value === '' || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
                    message = rule.message || 'Düzgün email daxil edin';
                    break;

                case 'minLength':
                    isValid = value.length >= rule.value;
                    message = rule.message || `Minimum ${rule.value} simvol olmalıdır`;
                    break;

                case 'maxLength':
                    isValid = value.length <= rule.value;
                    message = rule.message || `Maximum ${rule.value} simvol olmalıdır`;
                    break;

                case 'pattern':
                    isValid = rule.value.test(value);
                    message = rule.message || 'Format düzgün deyil';
                    break;

                case 'match':
                    const matchField = this.form.querySelector(`[name="${rule.value}"]`);
                    isValid = matchField && value === matchField.value;
                    message = rule.message || 'Sahələr uyğun gəlmir';
                    break;

                case 'custom':
                    isValid = rule.validator(value, field);
                    message = rule.message || 'Dəyər düzgün deyil';
                    break;
            }

            if (!isValid) {
                formGroup.classList.add(this.options.errorClass);
                if (errorEl) errorEl.textContent = message;
                return false;
            }
        }

        formGroup.classList.add(this.options.successClass);
        return true;
    }

    validate() {
        let isValid = true;

        for (const fieldName in this.rules) {
            const field = this.form.querySelector(`[name="${fieldName}"]`);
            if (field && !this.validateField(field)) {
                isValid = false;
            }
        }

        return isValid;
    }

    reset() {
        this.form.querySelectorAll('.form-group').forEach(group => {
            group.classList.remove(this.options.errorClass, this.options.successClass);
        });
    }

    enableLiveValidation() {
        for (const fieldName in this.rules) {
            const field = this.form.querySelector(`[name="${fieldName}"]`);
            if (field) {
                field.addEventListener('blur', () => this.validateField(field));
                field.addEventListener('input', () => {
                    const formGroup = field.closest('.form-group');
                    if (formGroup?.classList.contains(this.options.errorClass)) {
                        this.validateField(field);
                    }
                });
            }
        }
        return this;
    }
}

// Export
window.initForms = initForms;
window.MultiSelect = MultiSelect;
window.FormValidator = FormValidator;
