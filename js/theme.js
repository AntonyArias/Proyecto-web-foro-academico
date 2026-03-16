document.addEventListener('DOMContentLoaded', function() {
    const Tema1 = document.getElementById('themeToggle');
    const icon = Tema1.querySelector('i');

    const tema2 = localStorage.getItem('theme') || 
                      (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    
    aplicarTema(tema2);
    
    Tema1.addEventListener('click', function() {
        const currentTheme = document.body.classList.contains('dark-theme') ? 'light' : 'dark';
        aplicarTema(currentTheme);
        localStorage.setItem('theme', currentTheme);
    });
    
    function aplicarTema(theme) {
        if (theme === 'dark') {
            document.body.classList.add('dark-theme');
            icon.className = 'fas fa-sun';
            Tema1.innerHTML = '<i class="fas fa-sun"></i> Modo Claro';
        } else {
            document.body.classList.remove('dark-theme');
            icon.className = 'fas fa-moon';
            Tema1.innerHTML = '<i class="fas fa-moon"></i> Modo Oscuro';
        }
        
        actualizar(theme);
    }
    
    function actualizar(theme) {
        console.log(`Tema actualizado a ${theme} globalmente`);
    }
});