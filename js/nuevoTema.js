document.addEventListener('DOMContentLoaded', function() {

    document.getElementById('archivo').addEventListener('change', function(e) {
        const files = e.target.files;
        const fileNameElement = document.getElementById('fileName');
        
        if (files.length > 0) {
            let names = [];
            const maxFiles = Math.min(files.length, 5);
            
            for (let i = 0; i < maxFiles; i++) {
                names.push(files[i].name);
            }
            
            if (files.length > 5) {
                names.push(`y ${files.length - 5} más...`);
            }
            
            fileNameElement.textContent = names.join(', ');
            fileNameElement.style.display = 'block';
        } else {
            fileNameElement.style.display = 'none';
        }
    });

    const contenidoTextarea = document.getElementById('contenido');
    contenidoTextarea.addEventListener('paste', function(e) {
        setTimeout(() => {
            const text = contenidoTextarea.value;
            const urlRegex = /(https?:\/\/[^\s]+)/g;
            contenidoTextarea.value = text.replace(urlRegex, function(url) {
                return url;
            });
        }, 0);
    });
});