<div class="container-fluid">
    <div class="card card-primary card-outline shadow-sm mb-4">
        <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <h3 class="card-title mb-0">Consulta Médica</h3>
                    </div>
                    <p class="mb-0 text-muted">
                        <strong>Paciente: </strong><p id="nombrePaConReg"></p>
                    </p>
                    <p class="mb-0 text-muted">
                        <strong>Representante:</strong><p id="nombreRepConReg"></p>
                    </p>
                </div>

                <div class="d-flex flex-column text-md-right">
                    <div class="mb-2">
                        <div class="text-muted small">Historia Clínica</div>
                        <p class="font-weight-bold h5 mb-0" id="hcConReg"></p>
                    </div>

                    <div>
                        <div class="text-muted small">Edad</div>
                        <p class="font-weight-bold h5 mb-0" id="edadPaConReg"></p>
                    </div>
                </div>


                <div class="text-right mb-4">
                    <div id="btnPagsConReg"></div>
                    <div id="btnConAnte"></div>
                </div>
            </div>
        </div>

    <div class="d-none" id="formConPri">
        @include('medico.consultas.registrar1')
    </div>

    <div class="d-none" id="formConControl">
        @include('medico.consultas.registrar2')
    </div>

        <div class="modal fade" id="registrandoModalCon" data-backdrop="static" data-bs-backdrop="static" data-keyboard="false" data-bs-keyboard="false" tabindex="-1">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-body text-center p-4">
                <div class="spinner-border text-primary" role="status"></div>
                <h5 class="mt-3">Registrando consulta...</h5>
                <p class="text-muted">Por favor, no cierres la ventana.</p>
              </div>
            </div>
          </div>
        </div>
    </div>
</div>