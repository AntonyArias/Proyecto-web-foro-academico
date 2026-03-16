$(document).ready(function() {
    $(document).on('click', '#verLikesBtn', function() {
        $('#likesModal').show();
    });
    
    $(document).on('click', '.close, #likesModal', function(e) {
        if (e.target === this) $('#likesModal').hide();
    });

    $('#botonLike').click(function() {
        const $btn = $(this);
        const temaId = $btn.data('tema-id');
        if ($btn.hasClass('liked')) return; 
        $.get('ajax/likeTema.php', { tema_id: temaId }, function(data) {
            if (data.success) {
                $('#contadorLikes').text(data.total + ' likes');
                $btn.addClass('liked');
                $('#likesList').empty();
                data.usuarios.forEach(usuario => {
                    $('#likesList').append($('<li>').text(usuario));
                });
            } else if (data.error && data.error.includes('Ya diste like')) {
                $btn.addClass('liked');
            }
        }, 'json');
    });

    $(document).on('click', '.botonLikeRespuesta', function() {
        const $btn = $(this);
        const respuestaId = $btn.data('respuesta-id');
        if ($btn.hasClass('liked')) return; 
        $.post('ajax/likeRespuesta.php', { respuesta_id: respuestaId }, function(data) {
            if (data.success) {
                $(`#contadorLikesRespuesta${respuestaId}`).text(data.total + ' likes');
                $btn.addClass('liked');
            } else if (data.error && data.error.includes('Ya diste like')) {
                $btn.addClass('liked');
            }
        }, 'json');
    });

    $('#botonCompartir').click(function() {
        $.post('procesar/compartirTema.php', { tema_id: $(this).data('tema-id') }, function(data) {
            if (data.success) alert('¡Tema compartido!');
        }, 'json');
    });

    $(document).on('submit', 'form[action="procesar/editarTema.php"]', function(e) {
        e.preventDefault();k
        const form = $(this);
        
        $.ajax({
            type: 'POST',
            url: form.attr('action'),
            data: form.serialize(),
            success: function(respuesta) {
                if (respuesta.trim() === "ok") {
                    const nuevoContenido = form.find('textarea').val();
                    $('#temaContenido').html(nuevoContenido.replace(/\n/g, '<br>'));
                    $('#formEditarTema').hide();
                    $('.btn-editar-tema').show();
                }
            }
        });
    });

    $(document).on('submit', 'form[action="procesar/editarRespuesta.php"]', function(e) {
        e.preventDefault();
        const form = $(this);
        const respuestaId = form.find('input[name="id_respuesta"]').val();
        const contenidoOriginal = form.find('textarea').val();

        $.ajax({
            type: 'POST',
            url: form.attr('action'),
            data: form.serialize(),
            success: function(respuesta) {
                if (respuesta.trim() === "ok") {
                    const nuevoContenido = form.find('textarea').val();
                    $(`#respuesta-${respuestaId} .respuesta-contenido`)
                        .html(nuevoContenido.replace(/\n/g, '<br>'));
                    
                    $(`#formEditarRespuesta${respuestaId}`).hide();
                    $(`.btn-editar[data-id="${respuestaId}"]`).show();
                } else {
                    form.find('textarea').val(contenidoOriginal);
                    alert("Error al editar: " + respuesta);
                }
            },
            error: function() {
                form.find('textarea').val(contenidoOriginal);
                alert("Error de conexión");
            }
        });
    });

    $(document).on('submit', '.form-respuesta, form[action="procesar/responderTema.php"]', function(e) {
        e.preventDefault();
        const form = $(this);
        const isPrincipal = form.attr('action').includes('responderTema.php');
        const contenedor = isPrincipal ? '.respuestas-container' : form.closest('.respuesta');

        $.ajax({
            type: 'POST',
            url: form.attr('action'),
            data: form.serialize(),
            success: function() {
                form.find('textarea').val('');
                $(contenedor).load(window.location.href + ' ' + contenedor, function() {
                    if (!isPrincipal) form.closest('.form-respuesta-container').hide();
                });
            }
        });
    });

    $(document).on('click', '.btn-editar-tema', function() {
        $('#formEditarTema').show().find('textarea').focus();
        $(this).hide();
    });

    $(document).on('click', '.btn-editar', function() {
        const respuestaId = $(this).data('id');
        $(`#formEditarRespuesta${respuestaId}`).show().find('textarea').focus();
        $(this).hide();
    });

    $(document).on('click', '.btn-responder', function() {
        $('.form-respuesta-container').hide();
        $(this).closest('.respuesta').find('.form-respuesta-container').first().show().find('textarea').focus();
    });

    $(document).on('click', '.btn-cancelar', function() {
        const respuestaId = $(this).data('respuesta-id');
        if (respuestaId) {
            $(`#formEditarRespuesta${respuestaId}`).hide();
            $(`.btn-editar[data-id="${respuestaId}"]`).show();
        } else {
            $('#formEditarTema').hide();
            $('.btn-editar-tema').show();
        }
    });

    $(document).on('click', '.btn-cancelar-respuesta', function() {
        $(this).closest('.form-respuesta-container').hide();
    });

    $(document).on('click', '.btn-eliminar-tema', function() {
        if (confirm('¿Estás seguro de eliminar este tema? Esta acción no se puede deshacer.')) {
            const temaId = $(this).data('tema-id');
            $.post('procesar/eliminarTema.php', { tema_id: temaId }, function(data) {
                if (data.success) {
                    window.location.href = 'foro.php?mensaje=Tema eliminado correctamente';
                } else {
                    alert('Error al eliminar el tema: ' + data.message);
                }
            }, 'json');
        }
    });

    $(document).on('click', '.btn-eliminar-respuesta', function() {
        if (confirm('¿Estás seguro de eliminar esta respuesta? Esta acción no se puede deshacer.')) {
            const respuestaId = $(this).data('id');
            $.post('procesar/eliminarRespuesta.php', { respuesta_id: respuestaId }, function(data) {
                if (data.success) {
                    $(`#respuesta-${respuestaId}`).remove();
                } else {
                    alert('Error al eliminar la respuesta: ' + data.message);
                }
            }, 'json');
        }
    });
});