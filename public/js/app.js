// ==========================================================================
// APLICAÇÃO PRINCIPAL - TaskOrganizer
// ==========================================================================

document.addEventListener('DOMContentLoaded', function() {
  // Inicializar aplicação
  TaskOrganizer.init();
});

const TaskOrganizer = {
  // Configurações globais
  config: {
    apiUrl: '/api',
    version: '1.0.0',
    debug: true
  },

  // Modais da aplicação
  modals: {},

  // Formulários da aplicação  
  forms: {},

  // Inicializar aplicação
  init() {
    this.log('Iniciando TaskOrganizer...');
    
    this.setupModals();
    this.setupForms();
    this.setupEventListeners();
    this.setupAnimations();
    
    this.log('TaskOrganizer iniciado com sucesso!');
  },

  // Configurar modais
  setupModals() {
    // Modal de Login
    const loginModal = document.getElementById('loginModal');
    if (loginModal) {
      this.modals.login = new Modal('loginModal');
    }

    // Modal de Cadastro
    const cadastroModal = document.getElementById('cadastroModal');
    if (cadastroModal) {
      this.modals.cadastro = new Modal('cadastroModal');
    }
  },

  // Configurar formulários
  setupForms() {
    // Formulário de Login
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
      this.forms.login = new FormHandler(loginForm, {
        submitCallback: this.handleLogin.bind(this)
      });

      // Adicionar validadores
      this.forms.login.addValidator('email', (value) => {
        return Utils.validateEmail(value);
      });

      this.forms.login.addValidator('password', (value) => {
        return value.length >= 6;
      });
    }

    // Formulário de Cadastro
    const cadastroForm = document.getElementById('cadastroForm');
    if (cadastroForm) {
      this.forms.cadastro = new FormHandler(cadastroForm, {
        submitCallback: this.handleRegister.bind(this)
      });

      // Adicionar validadores
      this.forms.cadastro.addValidator('username', (value) => {
        return value.length >= 3;
      });

      this.forms.cadastro.addValidator('email', (value) => {
        return Utils.validateEmail(value);
      });

      this.forms.cadastro.addValidator('password', (value) => {
        return value.length >= 6;
      });

      this.forms.cadastro.addValidator('confirm_password', (value, field) => {
        const password = document.querySelector('[name="password"]').value;
        return value === password;
      });
    }
  },

  // Configurar event listeners
  setupEventListeners() {
    // Botões de abertura dos modais
    const loginBtn = document.getElementById('loginBtn');
    if (loginBtn) {
      loginBtn.addEventListener('click', () => {
        this.openModal('login');
      });
    }

    const cadastroBtn = document.getElementById('cadastroBtn');
    if (cadastroBtn) {
      cadastroBtn.addEventListener('click', () => {
        this.openModal('cadastro');
      });
    }

    // Links de alternância entre modais
    const switchToCadastroLink = document.getElementById('switchToCadastro');
    if (switchToCadastroLink) {
      switchToCadastroLink.addEventListener('click', (e) => {
        e.preventDefault();
        this.switchModal('login', 'cadastro');
      });
    }

    const switchToLoginLink = document.getElementById('switchToLogin');
    if (switchToLoginLink) {
      switchToLoginLink.addEventListener('click', (e) => {
        e.preventDefault();
        this.switchModal('cadastro', 'login');
      });
    }
  },

  // Configurar animações
  setupAnimations() {
    // Animação de entrada da página
    const heroContent = document.querySelector('.hero-content');
    if (heroContent) {
      heroContent.classList.add('fade-in-up');
    }

    // Animação das features
    const features = document.querySelectorAll('.feature-item');
    features.forEach((feature, index) => {
      setTimeout(() => {
        feature.classList.add('fade-in-up');
      }, index * 100);
    });

    // Intersection Observer para animações no scroll
    const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('animate');
        }
      });
    }, observerOptions);

    // Observar elementos para animação
    document.querySelectorAll('.animate-on-scroll').forEach(el => {
      observer.observe(el);
    });
  },

  // Abrir modal
  openModal(modalName) {
    if (this.modals[modalName]) {
      this.modals[modalName].open();
    }
  },

  // Fechar modal
  closeModal(modalName) {
    if (this.modals[modalName]) {
      this.modals[modalName].close();
    }
  },

  // Alternar entre modais
  switchModal(fromModal, toModal) {
    this.closeModal(fromModal);
    setTimeout(() => {
      this.openModal(toModal);
    }, 300);
  },

  // Manipular login
  async handleLogin(formData, form) {
    try {
      const response = await fetch('auth.php', {
        method: 'POST',
        body: formData
      });

      const result = await response.text();
      
      // Se retornou HTML, houve redirecionamento (sucesso)
      if (response.redirected || response.url.includes('dashboard')) {
        Utils.showNotification('Login realizado com sucesso!', 'success');
        window.location.href = 'dashboard.php';
        return;
      }

      // Tentar parsear como JSON (erro)
      try {
        const jsonResult = JSON.parse(result);
        if (jsonResult.error) {
          Utils.showNotification(jsonResult.error, 'error');
        }
      } catch {
        // Se não é JSON, pode ser uma página com erro
        Utils.showNotification('Erro no login. Verifique suas credenciais.', 'error');
      }

    } catch (error) {
      this.log('Erro no login:', error);
      Utils.showNotification('Erro de conexão. Tente novamente.', 'error');
    }
  },

  // Manipular cadastro
  async handleRegister(formData, form) {
    try {
      const response = await fetch('auth.php', {
        method: 'POST',
        body: formData
      });

      const result = await response.text();

      // Verificar se houve sucesso
      if (result.includes('sucesso') || response.redirected) {
        Utils.showNotification('Cadastro realizado com sucesso! Faça login para continuar.', 'success');
        this.switchModal('cadastro', 'login');
        this.forms.cadastro.reset();
        return;
      }

      // Tentar extrair mensagem de erro
      Utils.showNotification('Erro no cadastro. Verifique os dados informados.', 'error');

    } catch (error) {
      this.log('Erro no cadastro:', error);
      Utils.showNotification('Erro de conexão. Tente novamente.', 'error');
    }
  },

  // Logging (apenas em desenvolvimento)
  log(...args) {
    if (this.config.debug) {
      console.log('[TaskOrganizer]', ...args);
    }
  },

  // Utilitários da aplicação
  utils: {
    // Formatar data para exibição
    formatDate(date) {
      return Utils.formatDate(date, 'dd/mm/yyyy');
    },

    // Validar se usuário está logado
    isLoggedIn() {
      return Utils.storage.get('user_logged_in') === true;
    },

    // Salvar dados do usuário
    saveUserData(userData) {
      Utils.storage.set('user_data', userData);
      Utils.storage.set('user_logged_in', true);
    },

    // Limpar dados do usuário  
    clearUserData() {
      Utils.storage.remove('user_data');
      Utils.storage.remove('user_logged_in');
    }
  }
};

// Funções globais para compatibilidade
window.showLogin = () => TaskOrganizer.openModal('login');
window.showCadastro = () => TaskOrganizer.openModal('cadastro');
window.switchToCadastro = () => TaskOrganizer.switchModal('login', 'cadastro');
window.switchToLogin = () => TaskOrganizer.switchModal('cadastro', 'login');

// Export para uso externo
window.TaskOrganizer = TaskOrganizer;