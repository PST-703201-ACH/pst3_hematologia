<form method="POST" id="formRegConControl" action="medico/consulta-registrar2">
@csrf

    <div id="seccion-consultaControl-registrar1">
        <div class="row">
            <div class="col-lg-6">
                <div class="card card-default">
                    <div class="card-header">
                        <h3 class="card-title">Clasificación</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Tipo de consulta</label>
                            <span class="form-control bg-light text-muted" id="tipoConControlReg"></span>
                        </div>

                        <div class="form-group">
                            <label>Enfermedad</label>
                            <select name="enfConControlReg" class="form-control">
                                
                            </select>
                            <small class="text-danger" id="alertEnfConControlReg"></small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card card-default">
                    <div class="card-header">
                        <h3 class="card-title">Signos vitales</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Peso (kg)</label>
                                <input type="number" step="0.1" min="0" name="pesoConControlReg"  class="form-control">
                                <small class="text-danger" id="alertPesoConControlReg"></small>
                            </div>

                            <div class="col-md-6 form-group">
                                <label>Talla (cm)</label>
                                <input type="number" step="0.1" min="0" name="tallaConControlReg" class="form-control">
                                <small class="text-danger" id="alertTallaConControlReg"></small>
                            </div>

                            <div class="col-md-4 form-group">
                                <label>SC</label>
                                <input type="number" step="0.01" min="0" name="scConControlReg" class="form-control">
                                <small class="text-danger" id="alertScConControlReg"></small>
                            </div>

                            <div class="col-md-4 form-group">
                                <label>FC</label>
                                <input type="number" step="0.1" min="0" name="fcConControlReg" class="form-control">
                                <small class="text-danger" id="alertFcConControlReg"></small>
                            </div>

                            <div class="col-md-4 form-group">
                                <label>FR</label>
                                <input type="number" step="0.1" min="0" name="frConControlReg" class="form-control">
                                <small class="text-danger" id="alertFrConControlReg"></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-2">
                <div class="card card-default">
                    <div class="card-header">
                        <h3 class="card-title">Evolución y plan</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Evolución Subjetiva</label>
                            <textarea name="subjConControlReg" rows="4" class="form-control"></textarea>
                            <small class="text-danger" id="alertSubjConControlReg"></small>
                        </div>

                        <div class="form-group">
                            <label>Plan de Trabajo</label>
                            <textarea name="planConControlReg" rows="3" class="form-control"></textarea>
                            <small class="text-danger" id="alertPlanConControlReg"></small>
                        </div>

                        <div class="form-group">
                            <label>Próxima Cita</label>
                            <input type="date" name="citaFechaConControlReg" class="form-control">
                            <small class="text-danger" id="alertCitaFechaConControlReg"></small>
                            
                            <input type="time" name="citaHoraConControlReg" class="form-control">
                            <small class="text-danger" id="alertCitaHoraConControlReg"></small>
                        </div>
                        <input type="hidden" name="conControlReg" id="conControlReg">
                        <input type="hidden" name="usuConControlReg" id="usuConControlReg">
                    </div>
                </div>
            </div>

            <div class="col-lg-10">
                <div class="card card-default">
                    <div class="card-header">
                        <h3 class="card-title">Datos de Paciente</h3>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="row">
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label>N° H.C</label>
                                        <div class="input-group">
                                            <input type="text" name="hcPaConControlReg" class="form-control" placeholder="Ej: HC-0482" readonly>
                                        </div>
                                        <small class="text-danger" id="alertHcPaConControlReg"></small>
                                    </div>
                                </div>
                            
                                <div class="col-md-3">
                                    <label>Cédula de Identidad</label>
                                    <div class="input-group">
                                        <span name="nacPaConControlReg" class="input-group-text" readonly></span>
                                        <span name="cedulaPaConControlReg" class="form-control" readonly></span>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Primer Nombre</label>
                                        <input type="text" name="nombrePa1ConControlReg" class="form-control" placeholder="Ej: Juan">
                                        <small class="text-danger" id="alertNombrePa1ConControlReg"></small>
                                    </div>
                                </div>
                                
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Segundo Nombre</label>
                                        <input type="text" name="nombrePa2ConControlReg" class="form-control" placeholder="Ej: Carlos">
                                        <small class="text-danger" id="alertNombrePa2ConControlReg"></small>
                                    </div>
                                </div>
                                
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Primer Apellido</label>
                                        <input type="text" name="apellidoPa1ConControlReg" class="form-control" placeholder="Ej: Pérez">
                                        <small class="text-danger" id="alertApellidoPa1ConControlReg"></small>
                                    </div>
                                </div>
                                
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Segundo Apellido</label>
                                        <input type="text" name="apellidoPa2ConControlReg" class="form-control" placeholder="Ej: Rodríguez">
                                        <small class="text-danger" id="alertApellidoPa2ConControlReg"></small>
                                    </div>
                                </div>

                            </div>

                            <div class="row">                    
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Sexo</label>
                                        <select name="sexoPaConControlReg" class="form-control">
                                            <option value="">Seleccione el genero</option>
                                            <option value="Masculino">Masculino</option>
                                            <option value="Femenino">Femenino</option>
                                        </select>
                                        <small class="text-danger" id="alertSexoPaConControlReg"></small>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Correo Electrónico</label>
                                        <input type="email" name="emailPaConControlReg" class="form-control" placeholder="paciente@correo.com">
                                        <small class="text-danger" id="alertEmailPaConControlReg"></small>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Teléfono</label>
                                        <div class="input-group">
                                            <input type="text" name="tlfPaConControlReg" class="form-control" placeholder="Ej: 04121234567">
                                        </div>
                                        <small class="text-danger" id="alertTlfPaConControlReg"></small>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group">
                                        <label>Dirección Exacta</label>
                                        <textarea name="dirPaConControlReg" class="form-control" placeholder="Calle, edificio, casa, piso..."></textarea>
                                        <small class="text-danger" id="alertDirPaConControlReg"></small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                    <div class="col-12">
                                        <h5 class="text-primary border-bottom pb-2 mb-3">
                                            <i class="fas fa-map-marked-alt"></i> Ubicación Geográfica
                                        </h5>
                                    </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Estado</label>
                                        <select name="estadoPaConControlReg" class="form-control" id="estadoPaConControlReg">
                                            <option value="" disabled selected>Seleccione un estado</option>
                                            
                                        </select>
                                        <small class="text-danger" id="alertEstadoPaConControlReg"></small>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Municipio</label>
                                        <select name="muniPaConControlReg" class="form-control" id="muniPaConControlReg">
                                            <option value="" disabled selected>Seleccione un municipio</option>
                                        </select>
                                        <small class="text-danger" id="alertMuniPaConControlReg"></small>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Parroquia</label>
                                        <select name="parroquiaPaConControlReg" class="form-control" id="parroquiaPaConControlReg">
                                            <option value="" disabled selected>Seleccione una parroquia</option>
                                        </select>
                                        <small class="text-danger" id="alertParroquiaPaConControlReg"></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="d-none" id="seccion-consultaControl-registrar2">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-outline">
                    <div class="card-header">
                        <h3 class="card-title">Asignacion de tratamiento</h3>
                    </div>

                    <div class="card-body">
                        <h4>Datos de tratamiento</h4>
                        
                        <h5>Protocolos</h5>
                        <div class="row">
                            <div class="form-group">
                                <button type="button" class="btn btn-success" id="btnNuevoProt"><i class="fas fa-solid fa-plus"></i></button>

                                <div id="medsTrat" style="display: flex; flex-direction: row; gap: 20px;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="alertCreateConControl"></div>
    
    <button type="button" class="btn btn-danger mr-2" id="btnSalirConControlReg">Cancelar</button>
    <button type="submit" class="btn btn-primary">Guardar Consulta</button>

    <div class="modal fade" id="modalAntecedentesInfo" tabindex="-1" role="dialog" aria-labelledby="modalAntecedentesInfoLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="modalAntecedentesInfoLabel">
                        <i class="fas fa-info-circle mr-2"></i>Antecedentes y síntomas iniciales
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold text-muted">Antecedentes Personales</label>
                        <textarea name="antePersoConControlReg" id="antePersoConControlReg" rows="3" class="form-control bg-light" readonly></textarea>
                        <small class="text-danger" id="alertAntePersoConControlReg"></small>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-muted">Antecedentes Familiares</label>
                        <textarea name="anteFamiConControlReg" id="anteFamiConControlReg" rows="3" class="form-control bg-light" readonly></textarea>
                        <small class="text-danger" id="alertAnteFamiConControlReg"></small>
                    </div>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-muted">Signos y Síntomas Iniciales</label>
                        <textarea name="signosConControlReg" id="signosConControlReg" rows="3" class="form-control bg-light" readonly></textarea>
                        <small class="text-danger" id="alertSignosConControlReg"></small>
                    </div>
                </div>

                <div class="modal-footer justify-content-end">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>

            </div>
        </div>
    </div>
</form>