$('.draggable').draggable({
    revert: "invalid"
});

$('.hora').droppable({
    drop: function(e, ui) {
        let turnoId = ui.draggable.data('id');
        let hora = $(this).data('hora');

        $.post('index.php?c=turnos&a=mover', {
            id: turnoId,
            hora: hora
        });
    }
});