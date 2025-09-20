// ==========================================================================
// SISTEMA DE MODAIS
// ==========================================================================

class Modal {
  constructor(modalId, options = {}) {
    this.modal = document.getElementById(modalId);
    this.options = {
      closable: true,
      backdrop: true,
      keyboard: true,
      ...options
    };
    
    this.isOpen = false;
    this.init();
  }

  init() {
    if (!this.modal) {
      console.error(`Modal with ID "${this.modalId}" not found`);
      return;
    }

    // Add modal backdrop if not exists
    if (!this.modal.querySelector('.modal-backdrop')) {
      const backdrop = document.createElement('div');
      backdrop.className = 'modal-backdrop';
      this.modal.appendChild(backdrop);
    }

    this.bindEvents();
  }

  bindEvents() {
    // Close button
    const closeButtons = this.modal.querySelectorAll('[data-modal-close]');
    closeButtons.forEach(btn => {
      btn.addEventListener('click', () => this.close());
    });

    // Backdrop click
    if (this.options.backdrop) {
      this.modal.addEventListener('click', (e) => {
        if (e.target === this.modal) {
          this.close();
        }
      });
    }

    // Keyboard events
    if (this.options.keyboard) {
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && this.isOpen) {
          this.close();
        }
      });
    }
  }

  open() {
    if (this.isOpen) return;

    this.modal.classList.add('show');
    document.body.style.overflow = 'hidden';
    this.isOpen = true;

    // Trigger custom event
    this.modal.dispatchEvent(new CustomEvent('modal:open'));
    
    // Focus first input
    const firstInput = this.modal.querySelector('input:not([type="hidden"])');
    if (firstInput) {
      setTimeout(() => firstInput.focus(), 150);
    }
  }

  close() {
    if (!this.isOpen) return;

    this.modal.classList.remove('show');
    document.body.style.overflow = '';
    this.isOpen = false;

    // Trigger custom event
    this.modal.dispatchEvent(new CustomEvent('modal:close'));
  }

  toggle() {
    this.isOpen ? this.close() : this.open();
  }
}

// ==========================================================================
// SISTEMA DE FORMULÁRIOS
// ==========================================================================

class FormHandler {
  constructor(formElement, options = {}) {
    this.form = typeof formElement === 'string' 
      ? document.getElementById(formElement) 
      : formElement;
    
    this.options = {
      validateOnInput: true,
      showErrors: true,
      submitCallback: null,
      ...options
    };

    this.validators = {};
    this.init();
  }

  init() {
    if (!this.form) {
      console.error('Form element not found');
      return;
    }

    this.bindEvents();
  }

  bindEvents() {
    // Form submission
    this.form.addEventListener('submit', (e) => {
      e.preventDefault();
      this.handleSubmit();
    });

    // Real-time validation
    if (this.options.validateOnInput) {
      const inputs = this.form.querySelectorAll('input, select, textarea');
      inputs.forEach(input => {
        input.addEventListener('blur', () => this.validateField(input));
        input.addEventListener('input', Utils.debounce(() => this.validateField(input), 300));
      });
    }
  }

  addValidator(fieldName, validator) {
    this.validators[fieldName] = validator;
  }

  validateField(field) {
    const fieldName = field.name;
    const validator = this.validators[fieldName];
    
    if (!validator) return true;

    const isValid = validator(field.value, field);
    this.showFieldValidation(field, isValid);
    
    return isValid;
  }

  validateForm() {
    const inputs = this.form.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;

    inputs.forEach(input => {
      if (!this.validateField(input)) {
        isValid = false;
      }
    });

    return isValid;
  }

  showFieldValidation(field, isValid) {
    const container = field.closest('.form-group');
    if (!container) return;

    // Remove existing validation classes
    container.classList.remove('field-valid', 'field-invalid');
    
    // Remove existing error message
    const existingError = container.querySelector('.field-error');
    if (existingError) {
      existingError.remove();
    }

    if (!isValid) {
      container.classList.add('field-invalid');
      
      if (this.options.showErrors) {
        const errorMsg = document.createElement('div');
        errorMsg.className = 'field-error';
        errorMsg.textContent = field.dataset.errorMessage || 'Campo inválido';
        errorMsg.style.cssText = `
          color: var(--error);
          font-size: var(--font-size-xs);
          margin-top: var(--space-1);
        `;
        container.appendChild(errorMsg);
      }
    } else {
      container.classList.add('field-valid');
    }
  }

  async handleSubmit() {
    if (!this.validateForm()) {
      Utils.showNotification('Por favor, corrija os erros no formulário', 'error');
      return;
    }

    const formData = new FormData(this.form);
    const submitButton = this.form.querySelector('[type="submit"]');
    
    // Show loading state
    if (submitButton) {
      submitButton.classList.add('loading');
      submitButton.disabled = true;
    }

    try {
      if (this.options.submitCallback) {
        await this.options.submitCallback(formData, this.form);
      }
    } catch (error) {
      console.error('Form submission error:', error);
      Utils.showNotification('Erro ao enviar formulário', 'error');
    } finally {
      // Remove loading state
      if (submitButton) {
        submitButton.classList.remove('loading');
        submitButton.disabled = false;
      }
    }
  }

  reset() {
    this.form.reset();
    
    // Remove validation classes
    const containers = this.form.querySelectorAll('.form-group');
    containers.forEach(container => {
      container.classList.remove('field-valid', 'field-invalid');
      const errorMsg = container.querySelector('.field-error');
      if (errorMsg) errorMsg.remove();
    });
  }
}

// ==========================================================================
// SISTEMA DE ANIMAÇÕES
// ==========================================================================

const Animations = {
  fadeIn(element, duration = 300) {
    element.style.opacity = '0';
    element.style.display = 'block';
    
    let start = null;
    
    function animate(timestamp) {
      if (!start) start = timestamp;
      const progress = (timestamp - start) / duration;
      
      element.style.opacity = Math.min(progress, 1);
      
      if (progress < 1) {
        requestAnimationFrame(animate);
      }
    }
    
    requestAnimationFrame(animate);
  },

  slideDown(element, duration = 300) {
    element.style.height = '0';
    element.style.overflow = 'hidden';
    element.style.display = 'block';
    
    const targetHeight = element.scrollHeight;
    let start = null;
    
    function animate(timestamp) {
      if (!start) start = timestamp;
      const progress = (timestamp - start) / duration;
      
      element.style.height = (targetHeight * Math.min(progress, 1)) + 'px';
      
      if (progress < 1) {
        requestAnimationFrame(animate);
      } else {
        element.style.height = '';
        element.style.overflow = '';
      }
    }
    
    requestAnimationFrame(animate);
  }
};

// Export classes globally
window.Modal = Modal;
window.FormHandler = FormHandler;
window.Animations = Animations;