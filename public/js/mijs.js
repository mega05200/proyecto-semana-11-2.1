$(document).ready(function(){
    $("#cancelar-modal, #no-modal, #cerrar").click(function(){
        $("#modal-confirma").modal("hide");
    });

    $("#modal-confirma").on('show.bs.modal', function(e){
        $(this).find('.btn-ok').attr('href',$(e.relatedTarget).data('href'));
    });

});//final document