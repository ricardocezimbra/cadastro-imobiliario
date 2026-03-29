    </div>
</main>

<div class="modal-overlay" id="deleteModal">
    <div class="modal">
        <h3>⚠️ Confirmar Exclusão</h3>
        <p id="deleteModalMsg">Tem certeza que deseja excluir este registro? Esta ação não pode ser desfeita.</p>
        <div class="modal-actions">
            <button class="btn btn-ghost" onclick="closeDeleteModal()">Cancelar</button>
            <form id="deleteForm" method="POST">
                <input type="hidden" name="id" id="deleteId">
                <button type="submit" class="btn btn-danger">Excluir</button>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.cpf-mask').forEach(function(input) {
    input.addEventListener('input', function(e) {
        var v = e.target.value.replace(/\D/g, '').substring(0, 11);
        v = v.replace(/(\d{3})(\d)/, '$1.$2');
        v = v.replace(/(\d{3})\.(\d{3})(\d)/, '$1.$2.$3');
        v = v.replace(/(\d{3})\.(\d{3})\.(\d{3})(\d)/, '$1.$2.$3-$4');
        e.target.value = v;
    });
});

document.querySelectorAll('.tel-mask').forEach(function(input) {
    input.addEventListener('input', function(e) {
        var v = e.target.value.replace(/\D/g, '').substring(0, 11);
        if (v.length <= 10) {
            v = v.replace(/(\d{2})(\d)/, '($1) $2');
            v = v.replace(/(\d{4})(\d)/, '$1-$2');
        } else {
            v = v.replace(/(\d{2})(\d)/, '($1) $2');
            v = v.replace(/(\d{5})(\d)/, '$1-$2');
        }
        e.target.value = v;
    });
});

function openDeleteModal(action, id, msg) {
    document.getElementById('deleteForm').action = action;
    document.getElementById('deleteId').value = id;
    if (msg) document.getElementById('deleteModalMsg').textContent = msg;
    document.getElementById('deleteModal').classList.add('active');
}
function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('active');
}
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});
</script>
</body>
</html>
