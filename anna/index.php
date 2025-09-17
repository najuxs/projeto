<script>
function mostrarSecao(id) {
  document.querySelectorAll('.content-section').forEach(secao => secao.style.display = 'none');
  document.getElementById(id).style.display = 'block';
}

mostrarSecao('gerenciarTarefa');

const cards = document.querySelectorAll(".task-card");
const columns = document.querySelectorAll(".kanban-column");

cards.forEach(card => {
  card.addEventListener("dragstart", () => {
    card.classList.add("dragging");
  });
  card.addEventListener("dragend", () => {
    card.classList.remove("dragging");
  });
});

columns.forEach(column => {
  column.addEventListener("dragover", e => {
    e.preventDefault();
    const dragging = document.querySelector(".dragging");
    if (dragging) {
      column.appendChild(dragging);
      const id = dragging.dataset.id;
      const status = column.dataset.status;
      
      fetch("update_status.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: `id=${id}&status=${status}`
      })
      .then(response => response.json())
      .then(data => {
        if (!data.success) {
          alert('Erro ao atualizar status da tarefa!');
          location.reload();
        }
      })
      .catch(() => {
        alert('Erro na comunicação com o servidor!');
        location.reload();
      });
    }
  });
});
</script>
