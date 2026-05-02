const navToggle = document.querySelector('.nav-toggle');
const nav = document.querySelector('.nav');
const themeToggle = document.querySelector('.theme-toggle');
const themeToggleIcon = document.querySelector('.theme-toggle-icon');

const setTheme = (theme) => {
  document.documentElement.dataset.theme = theme;
  localStorage.setItem('theme', theme);

  if (themeToggle) {
    const nextTheme = theme === 'dark' ? 'light' : 'dark';
    themeToggle.setAttribute('aria-label', `Switch to ${nextTheme} mode`);
    themeToggle.title = `Switch to ${nextTheme} mode`;
  }

  if (themeToggleIcon) {
    themeToggleIcon.dataset.icon = theme;
  }
};

setTheme(document.documentElement.dataset.theme || 'light');

if (themeToggle) {
  themeToggle.addEventListener('click', () => {
    setTheme(document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark');
  });
}

if (navToggle && nav) {
  navToggle.addEventListener('click', () => {
    nav.classList.toggle('open');
  });
}

document.querySelectorAll('[data-confirm]').forEach((link) => {
  link.addEventListener('click', (event) => {
    if (!confirm(link.dataset.confirm)) {
      event.preventDefault();
    }
  });
});

const lightboxButtons = document.querySelectorAll('[data-lightbox]');

if (lightboxButtons.length) {
  const lightbox = document.createElement('div');
  lightbox.className = 'lightbox';
  lightbox.innerHTML = '<button type="button" aria-label="Close preview">&times;</button><img alt="">';
  document.body.appendChild(lightbox);

  const image = lightbox.querySelector('img');
  const close = lightbox.querySelector('button');

  lightboxButtons.forEach((button) => {
    button.addEventListener('click', () => {
      image.src = button.dataset.lightbox;
      lightbox.classList.add('open');
      document.body.style.overflow = 'hidden';
    });
  });

  const closeLightbox = () => {
    lightbox.classList.remove('open');
    document.body.style.overflow = '';
    setTimeout(() => {
      image.src = '';
    }, 250);
  };

  close.addEventListener('click', closeLightbox);
  lightbox.addEventListener('click', (event) => {
    if (event.target === lightbox) {
      closeLightbox();
    }
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      closeLightbox();
    }
  });
}

const fileInput = document.querySelector('.drop-zone input[type="file"]');
const previewGrid = document.querySelector('.preview-grid');

if (fileInput && previewGrid) {
  fileInput.addEventListener('change', () => {
    previewGrid.innerHTML = '';
    [...fileInput.files].forEach((file) => {
      if (!file.type.startsWith('image/')) return;
      const reader = new FileReader();
      reader.onload = (event) => {
        const image = document.createElement('img');
        image.src = event.target.result;
        image.alt = file.name;
        previewGrid.appendChild(image);
      };
      reader.readAsDataURL(file);
    });
  });
}
