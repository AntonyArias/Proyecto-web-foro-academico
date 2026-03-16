document.addEventListener('DOMContentLoaded', function() {
    document.body.addEventListener('click', function(e) {
        if (e.target.classList.contains('mencion')) {
            e.preventDefault();
            const nombreUsuario = e.target.getAttribute('data-usuario');
            
            fetch(`../buscarUsuario.php?nombre=${encodeURIComponent(nombreUsuario)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.id) {
                        window.open(`perfil.php?id=${data.id}`, '_blank');
                    } else {
                        alert('Usuario no encontrado');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }
    });
});

