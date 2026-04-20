// Intersection Observer for scroll reveals
const observer = new IntersectionObserver((entries) => {
  entries.forEach((e) => {
    if (e.isIntersecting) {
      e.target.classList.add('visible');
      observer.unobserve(e.target);
    }
  });
}, { threshold: 0.12 });

document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));

const nav = document.querySelector('nav');
const updateNavScrollState = () => {
  if (!nav) return;
  nav.classList.toggle('nav-scrolled', window.scrollY > 14);
};

updateNavScrollState();
window.addEventListener('scroll', updateNavScrollState, { passive: true });

// Stat number counter animation
const counters = document.querySelectorAll('.stat-number');
const counterObserver = new IntersectionObserver((entries) => {
  entries.forEach((e) => {
    if (e.isIntersecting) {
      const target = e.target;
      const text = target.innerText;
      const num = parseFloat(text.replace(/[^0-9.]/g, ''));
      const suffix = text.replace(/[0-9.]/g, '');
      let current = 0;
      const duration = 1800;
      const step = num / (duration / 16);
      const timer = setInterval(() => {
        current = Math.min(current + step, num);
        if (suffix.includes('K')) {
          target.innerText = Math.floor(current) + suffix;
        } else if (suffix.includes('%') || suffix.includes('★')) {
          target.innerText = current.toFixed(current < 10 ? 1 : 0) + suffix;
        } else {
          target.innerText = Math.floor(current) + suffix;
        }
        if (current >= num) clearInterval(timer);
      }, 16);
      counterObserver.unobserve(target);
    }
  });
}, { threshold: 0.5 });

counters.forEach((c) => counterObserver.observe(c));

const watchDemoBtn = document.getElementById('watchDemoBtn');
const videoModal = document.getElementById('videoModal');
const closeVideoModal = document.getElementById('closeVideoModal');
const demoVideo = document.getElementById('demoVideo');
const videoFallbackLink = document.querySelector('.video-fallback-link');

const openVideoModal = () => {
  if (videoFallbackLink) videoFallbackLink.remove();
  videoModal.classList.add('visible');
  videoModal.setAttribute('aria-hidden', 'false');
  demoVideo.play().catch(() => {
    // If autoplay is blocked, user can still press play from controls.
  });
};

const hideVideoModal = () => {
  videoModal.classList.remove('visible');
  videoModal.setAttribute('aria-hidden', 'true');
  demoVideo.pause();
  demoVideo.currentTime = 0;
};

if (watchDemoBtn) watchDemoBtn.addEventListener('click', openVideoModal);
if (closeVideoModal) closeVideoModal.addEventListener('click', hideVideoModal);
if (videoModal) {
  videoModal.addEventListener('click', (event) => {
    if (event.target === videoModal) hideVideoModal();
  });
}

document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape' && videoModal && videoModal.classList.contains('visible')) {
    hideVideoModal();
  }
});

const loginModal = document.getElementById('loginModal');
const loginTriggers = document.querySelectorAll('.js-open-login');
const closeLoginModal = document.getElementById('closeLoginModal');
const loginEmail = document.getElementById('loginEmail');
const registerModal = document.getElementById('registerModal');
const openRegisterModal = document.getElementById('openRegisterModal');
const closeRegisterModal = document.getElementById('closeRegisterModal');
const openLoginFromRegister = document.getElementById('openLoginFromRegister');
const registerName = document.getElementById('registerName');

const showLoginModal = () => {
  if (!loginModal) return;
  loginModal.classList.add('visible');
  loginModal.setAttribute('aria-hidden', 'false');
  if (loginEmail) loginEmail.focus();
};

const hideLoginModal = () => {
  if (!loginModal) return;
  loginModal.classList.remove('visible');
  loginModal.setAttribute('aria-hidden', 'true');
};

const showRegisterModal = () => {
  if (!registerModal) return;
  registerModal.classList.add('visible');
  registerModal.setAttribute('aria-hidden', 'false');
  if (registerName) registerName.focus();
};

const hideRegisterModal = () => {
  if (!registerModal) return;
  registerModal.classList.remove('visible');
  registerModal.setAttribute('aria-hidden', 'true');
};

loginTriggers.forEach((trigger) => {
  trigger.addEventListener('click', showLoginModal);
});

if (closeLoginModal) {
  closeLoginModal.addEventListener('click', hideLoginModal);
}

if (openRegisterModal) {
  openRegisterModal.addEventListener('click', () => {
    hideLoginModal();
    showRegisterModal();
  });
}

if (closeRegisterModal) {
  closeRegisterModal.addEventListener('click', hideRegisterModal);
}

if (openLoginFromRegister) {
  openLoginFromRegister.addEventListener('click', () => {
    hideRegisterModal();
    showLoginModal();
  });
}

if (loginModal) {
  loginModal.addEventListener('click', (event) => {
    if (event.target === loginModal) hideLoginModal();
  });
}

if (registerModal) {
  registerModal.addEventListener('click', (event) => {
    if (event.target === registerModal) hideRegisterModal();
  });
}

const applyPasswordToggle = (buttonId, inputId) => {
  const button = document.getElementById(buttonId);
  const input = document.getElementById(inputId);
  if (!button || !input) return;

  button.addEventListener('click', () => {
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    button.textContent = show ? 'Hide' : 'Show';
  });
};

applyPasswordToggle('toggleLoginPassword', 'loginPassword');
applyPasswordToggle('toggleRegisterPassword', 'registerPassword');
applyPasswordToggle('toggleRegisterConfirmPassword', 'registerConfirmPassword');

document.addEventListener('keydown', (event) => {
  if (event.key !== 'Escape') return;
  if (loginModal && loginModal.classList.contains('visible')) hideLoginModal();
  if (registerModal && registerModal.classList.contains('visible')) hideRegisterModal();
});

const modalBootstrap = {
  registerError: document.body && document.body.dataset.registerError === '1',
  loginError: document.body && document.body.dataset.loginError === '1',
  registerSuccess: document.body && document.body.dataset.registerSuccess === '1',
};

if (modalBootstrap.registerError) {
  showRegisterModal();
} else if (modalBootstrap.loginError || modalBootstrap.registerSuccess) {
  showLoginModal();
}

document.querySelectorAll('.nav-logo').forEach((logo) => {
  logo.addEventListener('click', (event) => {
    // Force a reliable return to landing page home on normal left-click.
    if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    window.location.href = 'index.php#home';
  });
});
