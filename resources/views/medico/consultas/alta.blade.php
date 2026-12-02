<div class="modal fade" id="altaModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      
      <form id="formRegAlta" action="{{ route('consulta.alta') }}" method="POST">\
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="modalLabel">Asignacion de alta</h5>
          <button type="button" class="btn-close" data-dismiss="modal" aria-label="Cerrar"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Justificacion de alta</label>
            <input type="text" class="form-control" name="justAlta" placeholder="Ingrese la justificacion de alta" autocomplete="off">
            <input type="hidden" name="conAlta" id="conAlta">
            <input type="hidden" name="usuAlta" id="usuAlta">
            <small class="text-danger" id="justAlta"></small>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
      </form>
      <div id="alertCreateAlta"></div>

      <div class="modal fade" id="registrandoModalAlta" data-backdrop="static" data-bs-backdrop="static" data-keyboard="false" data-bs-keyboard="false" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-body text-center p-4">
              <div class="spinner-border text-primary" role="status"></div>
              <h5 class="mt-3">Asignando alta...</h5>
              <p class="text-muted">Por favor, no cierres la ventana.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
