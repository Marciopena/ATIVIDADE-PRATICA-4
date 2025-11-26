const modal = document.getElementById("modalEditar");
const close = document.querySelector(".close");
const editarBtns = document.querySelectorAll(".editar-btn");

editarBtns.forEach(btn => {
    btn.addEventListener("click", () => {
        document.getElementById("edit_id").value = btn.dataset.id;
        document.getElementById("edit_titulo").value = btn.dataset.titulo;
        document.getElementById("edit_descricao").value = btn.dataset.descricao;
        modal.style.display = "flex";
    });
});

close.onclick = function() { modal.style.display = "none"; }
window.onclick = function(event) { if(event.target==modal) modal.style.display = "none"; }
