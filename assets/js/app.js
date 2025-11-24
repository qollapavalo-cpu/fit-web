// assets/js/app.js
(function(){
  const root = document.documentElement;
  const btn = document.getElementById('toggleThemeBtn');
  const icon = document.getElementById('themeIcon');

  function applyTheme(mode){
    if (mode === 'dark') {
      root.classList.add('theme-dark');
      icon.className = 'bi bi-sun';
      localStorage.setItem('bmi_theme', 'dark');
    } else {
      root.classList.remove('theme-dark');
      icon.className = 'bi bi-moon';
      localStorage.setItem('bmi_theme', 'light');
    }
  }

  const saved = localStorage.getItem('bmi_theme');
  if (saved) applyTheme(saved);
  else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) applyTheme('dark');

  if (btn) btn.addEventListener('click', ()=> {
    applyTheme(document.documentElement.classList.contains('theme-dark') ? 'light' : 'dark');
  });
})();
