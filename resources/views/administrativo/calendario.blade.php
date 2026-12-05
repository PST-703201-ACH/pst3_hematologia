<div class="card card-primary card-outline">
	<div class="card-header">
		<h3 class="card-title">Agenda de citas</h3>
	</div>

	<div class="card-body">
		<div id="calendar" style="min-height: 500px;"></div>

		<div class="modal fade" id="modalCita" tabindex="-1" role="dialog" aria-labelledby="eventModalLabel" aria-hidden="true">
		  <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
		    <div class="modal-content">
		      <div class="modal-header py-2">
		        <h5 class="modal-title" id="eventModalLabel">Agendar cita</h5>
		        <button type="button" class="close" data-dismiss="modal">
		          <span aria-hidden="true">&times;</span>
		        </button>
		      </div>
		      
		      <div class="modal-body py-3">
		        <form id="formReg" action="{{ route('cita.agendar') }}" method="POST">
		          @csrf
		          <input type="hidden" id="usuCitaReg" name="usuCitaReg">

		          <h6 class="text-primary font-weight-bold border-bottom pb-1 mb-2">DATOS DE PACIENTE</h6>
		          <div class="row">
		            <div class="form-group col-md-3 mb-2">
		              <label for="pacienteNombre1" class="small mb-1">Primer nombre</label>
		              <input type="text" class="form-control form-control-sm" name="pacienteNombre1" autocomplete="off">
		              <small class="text-danger" id="pacienteNombre1"></small>
		            </div>

		            <div class="form-group col-md-3 mb-2">
		              <label for="pacienteNombre2" class="small mb-1">Segundo nombre</label>
		              <input type="text" class="form-control form-control-sm" name="pacienteNombre2" placeholder="(OPCIONAL)" autocomplete="off">
		              <small class="text-danger" id="pacienteNombre2"></small>
		            </div>

		            <div class="form-group col-md-3 mb-2">
		              <label for="pacienteApellido1" class="small mb-1">Primer apellido</label>
		              <input type="text" class="form-control form-control-sm" name="pacienteApellido1" autocomplete="off">
		              <small class="text-danger" id="pacienteApellido1"></small>
		            </div>

		            <div class="form-group col-md-3 mb-2">
		              <label for="pacienteApellido2" class="small mb-1">Segundo apellido</label>
		              <input type="text" class="form-control form-control-sm" name="pacienteApellido2" placeholder="(OPCIONAL)" autocomplete="off">
		              <small class="text-danger" id="pacienteApellido2"></small>
		            </div>
		          </div>

		          <div class="row">
		            <div class="form-group col-md-4 mb-3">
		              <label for="naciPaReg" class="small mb-1">Fecha de nacimiento</label>
		              <input type="date" class="form-control form-control-sm" name="naciPaReg" autocomplete="off">
		              <small class="text-danger" id="naciPaReg"></small>
		            </div>
		          </div>

		          <h6 class="text-primary font-weight-bold border-bottom pb-1 mb-2">DATOS DE REPRESENTANTE</h6>
		          <div class="row">
		            <div class="form-group col-md-3 mb-2">
		              <label for="represNombre1" class="small mb-1">Primer nombre</label>
		              <input type="text" class="form-control form-control-sm" name="represNombre1" autocomplete="off">
		              <small class="text-danger" id="represNombre1"></small>
		            </div>

		            <div class="form-group col-md-3 mb-2">
		              <label for="represNombre2" class="small mb-1">Segundo nombre</label>
		              <input type="text" class="form-control form-control-sm" name="represNombre2" placeholder="(OPCIONAL)" autocomplete="off">
		              <small class="text-danger" id="represNombre2"></small>
		            </div>

		            <div class="form-group col-md-3 mb-2">
		              <label for="represApellido1" class="small mb-1">Primer apellido</label>
		              <input type="text" class="form-control form-control-sm" name="represApellido1" autocomplete="off">
		              <small class="text-danger" id="represApellido1"></small>
		            </div>

		            <div class="form-group col-md-3 mb-2">
		              <label for="represApellido2" class="small mb-1">Segundo apellido</label>
		              <input type="text" class="form-control form-control-sm" name="represApellido2" placeholder="(OPCIONAL)" autocomplete="off">
		              <small class="text-danger" id="represApellido2"></small>
		            </div>
		          </div>

		          <div class="row">
		            <div class="form-group col-md-3 mb-3">
		              <label class="small mb-1">Nacionalidad</label>
		              <select name="nacPaReg" class="form-control form-control-sm">
		                <option value="" disabled selected>Seleccione...</option>
		                <option value="V">V (Venezolano)</option>
		                <option value="E">E (Extranjero)</option>
		              </select>
		              <small class="text-danger" id="nacPaReg"></small>
		            </div>

		            <div class="form-group col-md-3 mb-3">
		              <label class="small mb-1">Cédula de Identidad</label>
		              <input type="text" name="cedulaPaReg" class="form-control form-control-sm" placeholder="Ej: 25123456">
		              <small class="text-danger" id="cedulaPaReg"></small>
		            </div>
		          </div>

		          <h6 class="text-primary font-weight-bold border-bottom pb-1 mb-2">DATOS DE CITA</h6>
		          <div class="row">
		            <div class="form-group col-md-4 mb-2">
		              <label for="hc" class="small mb-1">Nº de Historia Clínica</label>
		              <input type="text" onfocus="(this.type='number')" placeholder="Ingrese el Nº" onblur="(this.type='text')" class="form-control form-control-sm" name="hc" autocomplete="off">
		              <small class="text-danger" id="hcReg"></small>
		            </div>

		            <div class="form-group col-md-4 mb-2">
		              <label for="fechaCita" class="small mb-1">Fecha</label>
		              <input type="date" class="form-control form-control-sm" name="fechaCita" id="fechaCita" autocomplete="off" readonly>
		              <small class="text-danger" id="fechaCitaReg"></small>
		            </div>

		            <div class="form-group col-md-4 mb-2">
		              <label for="fechaHora" class="small mb-1">Hora</label>
		              <input type="time" class="form-control form-control-sm" name="fechaHora" id="fechaHora" autocomplete="off">
		            </div>
		          </div>

		          <div id="alertaRegCita" class="mt-2"></div>
		        </form>
		      </div>

		      <div class="modal-footer py-2">
		        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
		          <i class="fas fa-times mr-1"></i> Cerrar
		        </button>
		        <button type="button" class="btn btn-danger btn-sm" style="display:none">
		          <i class="fas fa-trash mr-1"></i> Eliminar
		        </button>
		        <!-- Se vinculó el botón submit al form mediante form="formReg" -->
		        <button type="submit" form="formReg" class="btn btn-primary btn-sm">
		          <i class="fas fa-save mr-1"></i> Guardar
		        </button>
		      </div>
		    </div>
		  </div>
		</div>

		<div class="modal fade" id="registrandoCita" data-backdrop="static" data-keyboard="false" tabindex="-1">
		  <div class="modal-dialog modal-dialog-centered">
		    <div class="modal-content">
		      <div class="modal-body text-center p-4">
		        <div class="spinner-border text-primary" role="status"></div>
		        <h5 class="mt-3">Registrando cita...</h5>
		        <p class="text-muted">Por favor, no cierres la ventana.</p>
		      </div>
		    </div>
		  </div>
		</div>


		<div class="modal fade" id="modalReprogramar" tabindex="-1" role="dialog" aria-labelledby="reprogramarModalLabel" aria-hidden="true">
		  <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
		    <div class="modal-content">
		      <div class="modal-header py-2">
		        <h5 class="modal-title" id="reprogramarModalLabel">Reprogramar cita</h5>
		        <button type="button" class="close" data-dismiss="modal">
		          <span aria-hidden="true">&times;</span>
		        </button>
		      </div>

		      <div class="modal-body py-3">
		        <form id="formRep" action="{{ route('cita.rep') }}" method="POST">
		          @csrf
		          <input type="hidden" id="usuCitaRep" name="usuCitaRep">

		          <h6 class="text-primary font-weight-bold border-bottom pb-1 mb-2">DATOS DE PACIENTE</h6>
		          <div class="row">
		            <div class="form-group col-md-3 mb-3">
		              <label for="pacienteNombreRep1" class="small mb-1">Primer nombre</label>
		              <input type="text" class="form-control form-control-sm" name="pacienteNombreRep1" autocomplete="off">
		              <small class="text-danger" id="pacienteNombreRep1"></small>
		            </div>

		            <div class="form-group col-md-3 mb-3">
		              <label for="pacienteNombreRep2" class="small mb-1">Segundo nombre</label>
		              <input type="text" class="form-control form-control-sm" name="pacienteNombreRep2" placeholder="(OPCIONAL)" autocomplete="off">
		              <small class="text-danger" id="pacienteNombreRep2"></small>
		            </div>

		            <div class="form-group col-md-3 mb-3">
		              <label for="pacienteApellidoRep1" class="small mb-1">Primer apellido</label>
		              <input type="text" class="form-control form-control-sm" name="pacienteApellidoRep1" autocomplete="off">
		              <small class="text-danger" id="pacienteApellidoRep1"></small>
		            </div>

		            <div class="form-group col-md-3 mb-3">
		              <label for="pacienteApellidoRep2" class="small mb-1">Segundo apellido</label>
		              <input type="text" class="form-control form-control-sm" name="pacienteApellidoRep2" placeholder="(OPCIONAL)" autocomplete="off">
		              <small class="text-danger" id="pacienteApellidoRep2"></small>
		            </div>
		          </div>

		          <h6 class="text-primary font-weight-bold border-bottom pb-1 mb-2">DATOS DE REPRESENTANTE</h6>
		          <div class="row">
		            <div class="form-group col-md-3 mb-2">
		              <label for="represNombreRep1" class="small mb-1">Primer nombre</label>
		              <input type="text" class="form-control form-control-sm" name="represNombreRep1" autocomplete="off">
		              <small class="text-danger" id="represNombreRep1"></small>
		            </div>

		            <div class="form-group col-md-3 mb-2">
		              <label for="represNombreRep2" class="small mb-1">Segundo nombre</label>
		              <input type="text" class="form-control form-control-sm" name="represNombreRep2" placeholder="(OPCIONAL)" autocomplete="off">
		              <small class="text-danger" id="represNombreRep2"></small>
		            </div>

		            <div class="form-group col-md-3 mb-2">
		              <label for="represApellidoRep1" class="small mb-1">Primer apellido</label>
		              <input type="text" class="form-control form-control-sm" name="represApellidoRep1" autocomplete="off">
		              <small class="text-danger" id="represApellidoRep1"></small>
		            </div>

		            <div class="form-group col-md-3 mb-2">
		              <label for="represApellidoRep2" class="small mb-1">Segundo apellido</label>
		              <input type="text" class="form-control form-control-sm" name="represApellidoRep2" placeholder="(OPCIONAL)" autocomplete="off">
		              <small class="text-danger" id="represApellidoRep2"></small>
		            </div>
		          </div>

		          <div class="row">
		            <div class="form-group col-md-3 mb-3">
		              <label class="small mb-1">Nacionalidad</label>
		              <select name="nacPaRep" class="form-control form-control-sm">
		                <option value="" disabled selected>Seleccione...</option>
		                <option value="V">V (Venezolano)</option>
		                <option value="E">E (Extranjero)</option>
		              </select>
		              <small class="text-danger" id="nacPaRep"></small>
		            </div>

		            <div class="form-group col-md-3 mb-3">
		              <label class="small mb-1">Cédula de Identidad</label>
		              <input type="text" name="cedulaPaRep" class="form-control form-control-sm" placeholder="Ej: 25123456">
		              <small class="text-danger" id="cedulaPaRep"></small>
		            </div>
		          </div>

		          <h6 class="text-primary font-weight-bold border-bottom pb-1 mb-2">DATOS DE CITA</h6>
		          <div class="row">
		            <div class="form-group col-md-4 mb-2">
		              <label for="hcRep" class="small mb-1">Nº de Historia Clínica</label>
		              <input type="text" onfocus="(this.type='number')" placeholder="Ingrese el Nº" onblur="(this.type='text')" class="form-control form-control-sm" name="hcRep" id="hcRep" autocomplete="off" readonly>
		            </div>

		            <div class="form-group col-md-4 mb-2">
		              <label for="fechaCitaRep" class="small mb-1">Fecha</label>
		              <input type="date" class="form-control form-control-sm" name="fechaCitaRep" autocomplete="off">
		              <small class="text-danger" id="fechaCitaRepro"></small>
		            </div>

		            <div class="form-group col-md-4 mb-2">
		              <label for="fechaHoraRep" class="small mb-1">Hora</label>
		              <input type="time" class="form-control form-control-sm" name="fechaHoraRep" autocomplete="off">
		              <small class="text-danger" id="fechaHoraRep"></small>
		            </div>
		          </div>

		          <div id="alertaRepCita" class="mt-2"></div>
		        </form>
		      </div>

		      <div class="modal-footer py-2">
		        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
		          <i class="fas fa-times mr-1"></i> Cerrar
		        </button>
		        <button type="button" class="btn btn-danger btn-sm" style="display:none">
		          <i class="fas fa-trash mr-1"></i> Eliminar
		        </button>
		        <button type="submit" form="formRep" class="btn btn-primary btn-sm">
		          <i class="fas fa-save mr-1"></i> Guardar
		        </button>
		      </div>
		    </div>
		  </div>
		</div>

		<div class="modal fade" id="reprogramandoCita" data-backdrop="static" data-keyboard="false" tabindex="-1">
		  <div class="modal-dialog modal-dialog-centered">
		    <div class="modal-content">
		      <div class="modal-body text-center p-4">
		        <div class="spinner-border text-primary" role="status"></div>
		        <h5 class="mt-3">Reprogramando cita...</h5>
		        <p class="text-muted">Por favor, no cierres la ventana.</p>
		      </div>
		    </div>
		  </div>
		</div>

		<div class="modal fade" id="modalReagendar" tabindex="-1" role="dialog" aria-labelledby="reagendarModalLabel" aria-hidden="true">
		  <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
		    <div class="modal-content">
		      <div class="modal-header py-2">
		        <h5 class="modal-title" id="reagendarModalLabel">Agendar cita</h5>
		        <button type="button" class="close" data-dismiss="modal">
		          <span aria-hidden="true">&times;</span>
		        </button>
		      </div>

		      <div class="modal-body py-3">
		        <form id="formReAg" action="{{ route('cita.reag') }}" method="POST">
		          @csrf
		          <input type="hidden" id="usuCitaReag" name="usuCitaReag">
		          <input type="hidden" id="paCitaReag" name="paCitaReag">

		          <h6 class="text-primary font-weight-bold border-bottom pb-1 mb-2">DATOS DE PACIENTE</h6>
		          <div class="row">
		            <div class="form-group col-md-3 mb-3">
		              <label for="pacienteNombreReag1" class="small mb-1">Primer nombre</label>
		              <input type="text" class="form-control form-control-sm" name="pacienteNombreReag1" id="pacienteNombreReag1" autocomplete="off" readonly>
		            </div>

		            <div class="form-group col-md-3 mb-3">
		              <label for="pacienteNombreReag2" class="small mb-1">Segundo nombre</label>
		              <input type="text" class="form-control form-control-sm" name="pacienteNombreReag2" id="pacienteNombreReag2" placeholder="(OPCIONAL)" autocomplete="off" readonly>
		            </div>

		            <div class="form-group col-md-3 mb-3">
		              <label for="pacienteApellidoReag1" class="small mb-1">Primer apellido</label>
		              <input type="text" class="form-control form-control-sm" name="pacienteApellidoReag1" id="pacienteApellidoReag1" autocomplete="off" readonly>
		            </div>

		            <div class="form-group col-md-3 mb-3">
		              <label for="pacienteApellidoReag2" class="small mb-1">Segundo apellido</label>
		              <input type="text" class="form-control form-control-sm" name="pacienteApellidoReag2" id="pacienteApellidoReag2" placeholder="(OPCIONAL)" autocomplete="off" readonly>
		            </div>
		          </div>

		          <h6 class="text-primary font-weight-bold border-bottom pb-1 mb-2">DATOS DE REPRESENTANTE</h6>
		          <div class="row">
		            <div class="form-group col-md-3 mb-2">
		              <label for="represNombreReag1" class="small mb-1">Primer nombre</label>
		              <input type="text" class="form-control form-control-sm" name="represNombreReag1" autocomplete="off">
		              <small class="text-danger" id="represNombreReag1"></small>
		            </div>

		            <div class="form-group col-md-3 mb-2">
		              <label for="represNombreReag2" class="small mb-1">Segundo nombre</label>
		              <input type="text" class="form-control form-control-sm" name="represNombreReag2" placeholder="(OPCIONAL)" autocomplete="off">
		              <small class="text-danger" id="represNombreReag2"></small>
		            </div>

		            <div class="form-group col-md-3 mb-2">
		              <label for="represApellidoReag1" class="small mb-1">Primer apellido</label>
		              <input type="text" class="form-control form-control-sm" name="represApellidoReag1" autocomplete="off">
		              <small class="text-danger" id="represApellidoReag1"></small>
		            </div>

		            <div class="form-group col-md-3 mb-2">
		              <label for="represApellidoReag2" class="small mb-1">Segundo apellido</label>
		              <input type="text" class="form-control form-control-sm" name="represApellidoReag2" placeholder="(OPCIONAL)" autocomplete="off">
		              <small class="text-danger" id="represApellidoReag2"></small>
		            </div>
		          </div>

		          <div class="row">
		            <div class="form-group col-md-3 mb-3">
		              <label class="small mb-1">Nacionalidad</label>
		              <select name="nacPaReag" class="form-control form-control-sm" readonly id="nacPaReag">
		                <option value="" disabled selected>Seleccione...</option>
		                <option value="V">V (Venezolano)</option>
		                <option value="E">E (Extranjero)</option>
		              </select>
		            </div>

		            <div class="form-group col-md-3 mb-3">
		              <label class="small mb-1">Cédula de Identidad</label>
		              <input type="text" name="cedPaReag" class="form-control form-control-sm" placeholder="Ej: 25123456" readonly id="cedPaReag">
		            </div>
		          </div>

		          <h6 class="text-primary font-weight-bold border-bottom pb-1 mb-2">DATOS DE CITA</h6>
		          <div class="row">
		            <div class="form-group col-md-4 mb-2">
		              <label for="hcReag" class="small mb-1">Nº de Historia Clínica</label>
		              <input type="text" onfocus="(this.type='number')" placeholder="Ingrese el Nº" onblur="(this.type='text')" class="form-control form-control-sm" name="hcReag" autocomplete="off">
		              <small class="text-danger" id="hcReag"></small>
		            </div>

		            <div class="form-group col-md-4 mb-2">
		              <label for="fechaCitaReag" class="small mb-1">Fecha</label>
		              <input type="date" class="form-control form-control-sm" name="fechaCitaReag" autocomplete="off">
		              <small class="text-danger" id="fechaCitaReag"></small>
		            </div>

		            <div class="form-group col-md-4 mb-2">
		              <label for="fechaHoraReag" class="small mb-1">Hora</label>
		              <input type="time" class="form-control form-control-sm" name="fechaHoraReag" autocomplete="off">
		              <small class="text-danger" id="fechaHoraReag"></small>
		            </div>
		          </div>

		          <div id="alertaReagCita" class="mt-2"></div>
		        </form>
		      </div>

		      <div class="modal-footer py-2">
		        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
		          <i class="fas fa-times mr-1"></i> Cerrar
		        </button>

		        <button type="submit" form="formReAg" class="btn btn-primary btn-sm">
		          <i class="fas fa-save mr-1"></i> Guardar
		        </button>
		      </div>
		    </div>
		  </div>
		</div>

		<div class="modal fade" id="reagendandoCita" data-backdrop="static" data-keyboard="false" tabindex="-1">
		  <div class="modal-dialog modal-dialog-centered">
		    <div class="modal-content">
		      <div class="modal-body text-center p-4">
		        <div class="spinner-border text-primary" role="status"></div>
		        <h5 class="mt-3">Reagendando cita...</h5>
		        <p class="text-muted">Por favor, no cierres la ventana.</p>
		      </div>
		    </div>
		  </div>
		</div>

		<div class="modal fade" id="pacienteModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
		  <div class="modal-dialog modal-lg modal-dialog-centered">
		    <div class="modal-content">
		      
		      <form id="formBuscar" action="{{ route('cita.paciente') }}" method="POST">
		        @csrf
		        <div class="modal-header">
		          <h5 class="modal-title" id="modalLabel">Datos de Paciente</h5>
		          <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
		            <span aria-hidden="true">&times;</span>
		          </button>
		        </div>

		        <div class="modal-body">
		          <div class="row">
		            <div class="form-group col-md-5">
		              <label class="small mb-1">Nacionalidad</label>
		              <select name="naciPaReag" class="form-control">
		                <option value="" disabled selected>Seleccione...</option>
		                <option value="V">V (Venezolano)</option>
		                <option value="E">E (Extranjero)</option>
		              </select>
		              <small class="text-danger d-block mt-1" id="naciPaReag"></small>
		            </div>

		            <div class="form-group col-md-7">
		              <label class="small mb-1">Cédula de Identidad</label>
		              <input type="text" name="cedulaPaReag" class="form-control" placeholder="Ej: 25123456">
		              <small class="text-danger d-block mt-1" id="cedulaPaReag"></small>
		            </div>
		          </div>

		          <div id="alertBuscarPa"></div>
		        </div>

		        <div class="modal-footer">
		          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
		          <button type="submit" class="btn btn-success">Buscar</button>
		        </div>
		      </form>

		    </div>
		  </div>
		</div>

		<div class="modal fade" id="buscandoPaciente" data-backdrop="static" data-keyboard="false" tabindex="-1">
		  <div class="modal-dialog modal-dialog-centered">
		    <div class="modal-content">
		      <div class="modal-body text-center p-4">
		        <div class="spinner-border text-primary" role="status"></div>
		        <h5 class="mt-3">Buscando paciente...</h5>
		        <p class="text-muted">Por favor, no cierres la ventana.</p>
		      </div>
		    </div>
		  </div>
		</div>

	</div>
</div>