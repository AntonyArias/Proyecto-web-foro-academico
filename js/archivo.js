function subirArchivo() {

    document.getElementById('foto_perfil')?.addEventListener('change', function(e) {
        const archivo = e.target.files[0];
        const label = document.querySelector('.file-input-label');
        
        if (archivo) {
            label.textContent = archivo.name;
            
            const preview = document.querySelector('.profile-photo-preview');
            if (preview && archivo.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    preview.src = event.target.result;
                };
                reader.readAsDataURL(archivo);
            }
        } else {
            label.textContent = 'Seleccionar archivo';
        }
    });

    document.querySelector('.photo-upload')?.addEventListener('click', function(e) {
        if (e.target.closest('.photo-overlay') || e.target.closest('.current-photo')) {
            document.getElementById('foto_perfil').click();
        }
    });
}

document.addEventListener('DOMContentLoaded', subirArchivo);