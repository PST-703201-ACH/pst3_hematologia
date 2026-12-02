<form method="POST" id="formRegConPri" action="medico/consulta-registrar1">
    @csrf

    <div class="row">
        <div class="col-lg-6">
            <div class="card card-default">
                <div class="card-header">
                    <h3 class="card-title">Clasificación</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Tipo de consulta</label>
                        <span class="form-control bg-light text-muted" id="tipoConPriReg"></span>
                    </div>

                    <div class="form-group">
                        <label>Enfermedad</label>
                        <select name="enfConPriReg" class="form-control">
                            
                        </select>
                        <small class="text-danger" id="alertEnfConPriReg"></small>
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
                            <input type="number" step="0.1" min="0" name="pesoConPriReg"  class="form-control">
                            <small class="text-danger" id="alertPesoConPriReg"></small>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Talla (cm)</label>
                            <input type="number" step="0.1" min="0" name="tallaConPriReg" class="form-control">
                            <small class="text-danger" id="alertTallaConPriReg"></small>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>SC</label>
                            <input type="number" step="0.01" min="0" name="scConPriReg" class="form-control">
                            <small class="text-danger" id="alertScConPriReg"></small>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>FC</label>
                            <input type="number" step="0.1" min="0" name="fcConPriReg" class="form-control">
                            <small class="text-danger" id="alertFcConPriReg"></small>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>FR</label>
                            <input type="number" step="0.1" min="0" name="frConPriReg" class="form-control">
                            <small class="text-danger" id="alertFrConPriReg"></small>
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
                    <h3 class="card-title">Antecedentes y síntomas iniciales</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Antecedentes Personales</label>
                        <textarea name="antePersoConPriReg" rows="3" class="form-control"></textarea>
                        <small class="text-danger" id="alertAntePersoConPriReg"></small>
                    </div>
                    <div class="form-group">
                        <label>Antecedentes Familiares</label>
                        <textarea name="anteFamiConPriReg" rows="3" class="form-control"></textarea>
                        <small class="text-danger" id="alertAnteFamiConPriReg"></small>
                    </div>
                    <div class="form-group">
                        <label>Signos y Síntomas Iniciales</label>
                        <textarea name="signosConPriReg" rows="3" class="form-control"></textarea>
                        <small class="text-danger" id="alertSignosConPriReg"></small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-2">
            <div class="card card-default">
                <div class="card-header">
                    <h3 class="card-title">Evolución y plan</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Evolución Subjetiva</label>
                        <textarea name="subjConPriReg" rows="4" class="form-control"></textarea>
                        <small class="text-danger" id="alertSubjConPriReg"></small>
                    </div>

                    <div class="form-group">
                        <label>Plan de Trabajo</label>
                        <textarea name="planConPriReg" rows="3" class="form-control"></textarea>
                        <small class="text-danger" id="alertPlanConPriReg"></small>
                    </div>

                    <div class="form-group">
                        <label>Próxima Cita</label>
                        <input type="date" name="citaFechaConPriReg" class="form-control">
                        <small class="text-danger" id="alertCitaFechaConPriReg"></small>
                        
                        <input type="time" name="citaHoraConPriReg" class="form-control">
                        <small class="text-danger" id="alertCitaHoraConPriReg"></small>
                    </div>
                    <input type="hidden" name="conPriReg" id="conPriReg">
                    <input type="hidden" name="usuConPriReg" id="usuConPriReg">
                </div>
            </div>
        </div>

        <div class="col-lg-8">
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
                                        <input type="text" name="hcPaConPriReg" class="form-control" placeholder="Ej: HC-0482" readonly>
                                    </div>
                                    <small class="text-danger" id="alertHcPaConPriReg"></small>
                                </div>
                            </div>
                        
                            <div class="col-md-3">
                                <label>Cédula de Identidad</label>
                                <div class="input-group">
                                    <span name="nacPaConPriReg" class="input-group-text" readonly></span>
                                    <span name="cedulaPaConPriReg" class="form-control" readonly></span>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Primer Nombre</label>
                                    <input type="text" name="nombrePa1ConPriReg" class="form-control" placeholder="Ej: Juan">
                                    <small class="text-danger" id="alertNombrePa1ConPriReg"></small>
                                </div>
                            </div>
                            
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Segundo Nombre</label>
                                    <input type="text" name="nombrePa2ConPriReg" class="form-control" placeholder="Ej: Carlos">
                                    <small class="text-danger" id="alertNombrePa2ConPriReg"></small>
                                </div>
                            </div>
                            
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Primer Apellido</label>
                                    <input type="text" name="apellidoPa1ConPriReg" class="form-control" placeholder="Ej: Pérez">
                                    <small class="text-danger" id="alertApellidoPa1ConPriReg"></small>
                                </div>
                            </div>
                            
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Segundo Apellido</label>
                                    <input type="text" name="apellidoPa2ConPriReg" class="form-control" placeholder="Ej: Rodríguez">
                                    <small class="text-danger" id="alertApellidoPa2ConPriReg"></small>
                                </div>
                            </div>
                        </div>

                        <div class="row">                    
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Sexo</label>
                                    <select name="sexoPaConPriReg" class="form-control">
                                        <option value="">Seleccione el genero</option>
                                        <option value="Masculino">Masculino</option>
                                        <option value="Femenino">Femenino</option>
                                    </select>
                                    <small class="text-danger" id="alertSexoPaConPriReg"></small>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Correo Electrónico</label>
                                    <input type="email" name="emailPaConPriReg" class="form-control" placeholder="paciente@correo.com">
                                    <small class="text-danger" id="alertEmailPaConPriReg"></small>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Teléfono</label>
                                    <div class="input-group">
                                        <input type="text" name="tlfPaConPriReg" class="form-control" placeholder="Ej: 04121234567">
                                    </div>
                                    <small class="text-danger" id="alertTlfPaConPriReg"></small>
                                </div>
                            </div>

                            <div class="col">
                                <div class="form-group">
                                    <label>Dirección Exacta</label>
                                    <textarea name="dirPaConPriReg" class="form-control" placeholder="Calle, edificio, casa, piso..."></textarea>
                                    <small class="text-danger" id="alertDirPaConPriReg"></small>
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
                                    <select name="estadoPaConPriReg" class="form-control" id="estadoPaConPriReg">
                                        <option value="" disabled selected>Seleccione un estado</option>
                                        
                                    </select>
                                    <small class="text-danger" id="alertEstadoPaConPriReg"></small>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Municipio</label>
                                    <select name="muniPaConPriReg" class="form-control" id="muniPaConPriReg">
                                        <option value="" disabled selected>Seleccione un municipio</option>
                                    </select>
                                    <small class="text-danger" id="alertMuniPaConPriReg"></small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Parroquia</label>
                                    <select name="parroquiaPaConPriReg" class="form-control" id="parroquiaPaConPriReg">
                                        <option value="" disabled selected>Seleccione una parroquia</option>
                                    </select>
                                    <small class="text-danger" id="alertParroquiaPaConPriReg"></small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="alertCreateConPri"></div>

    <button type="button" class="btn btn-danger mr-2" id="btnSalirConPriReg">Cancelar</button>
    <button type="submit" class="btn btn-primary">Guardar Consulta</button>   
</form>