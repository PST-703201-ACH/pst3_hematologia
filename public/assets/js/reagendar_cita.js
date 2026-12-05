document.addEventListener('DOMContentLoaded', function() {

    const formularioBuscarPa = document.getElementById('formBuscar');
    const formularioReAg = document.getElementById('formReAg');
    const paModalReag = new bootstrap.Modal(document.getElementById('buscandoPaciente'));
    const reagModal = new bootstrap.Modal(document.getElementById('modalReagendar'));
    const reagendarModal = new bootstrap.Modal(document.getElementById('reagendandoCita'));


    if (formularioBuscarPa) {
        formularioBuscarPa.addEventListener('submit', async function(e) {
            e.preventDefault();
            const datos = new FormData(formularioBuscarPa);
            paModalReag.show();

            try {
                const respuesta = await fetch(formularioBuscarPa.action, {
                    method: 'POST',
                    body: datos,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const resultado = await respuesta.json();

                if(resultado.status === "encontrado") {

                    document.getElementById('formReAg').reset();
                    formularioBuscarPa.reset();

                    let nombresPa = resultado.paciente.persona.nombres;
                    let apellidosPa = resultado.paciente.persona.apellidos;
                    let cedula = resultado.paciente.persona.cedula;

                    let nombrePa = nombresPa.split(" ");
                    let apellidoPa = apellidosPa.split(" ");
                    let cedulaPa = cedula.split("-");

                    document.getElementById('pacienteNombreReag1').value = nombrePa[0];

                    if (nombrePa[1]) {
                        document.getElementById('pacienteNombreReag2').value = nombrePa[1];
                    }

                    document.getElementById('pacienteApellidoReag1').value = apellidoPa[0];

                    if (apellidoPa[1]) {
                        document.getElementById('pacienteApellidoReag2').value = apellidoPa[1];
                    }

                    document.getElementById('nacPaReag').value = cedulaPa[0];
                    document.getElementById('cedPaReag').value = cedulaPa[1];
                    document.getElementById('paCitaReag').value = resultado.paciente.paciente_id;
                    document.getElementById('usuCitaReag').value = document.getElementById('usuario').textContent;
                    
                    $('#pacienteModal').modal('hide');
                    $('#modalReagendar').modal('show');

                    const campoHcReag = document.querySelector('input[name="hcReag"]');

                    campoHcReag.addEventListener('input', (hc) => {
                        const valor = parseInt(hc.target.value, 10);
                        if (isNaN(valor) || valor < 1) {
                          hc.target.value = 1;
                        }
                    });


                }else if(resultado.status === "error") {
                    let alertaBuscar = `
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="icon fas fa-xmark"></i> 
                            ${resultado.mensaje}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    `;
                    document.getElementById('alertBuscarPa').innerHTML = alertaBuscar;
                    setTimeout(function (){
                        document.getElementById('alertBuscarPa').innerHTML = "";
                    }, 3000);

                }else if (resultado.status === "errores") {
                    for (let campo in resultado.errores) {
                    const elemento = document.getElementById(campo);
                        if (elemento) {
                        elemento.textContent = resultado.errores[campo]; 
                        elemento.style.pointerEvents = 'none';

                            setTimeout(function(){
                              elemento.style.pointerEvents = '';
                              elemento.textContent = '';
                            }, 3000);
                        }
                    }
                }     
            } catch (error) {
                console.error("Error:", error);
            } finally {
                setTimeout(() => {
                paModalReag.hide();
                }, 500);
            }
        });
    }

    if (formularioReAg) {
        formularioReAg.addEventListener('submit', async function(e) {
            const confirmacion = confirm("¿Está seguro de agendar esta cita?");
            e.preventDefault();
            if (confirmacion) {

                const datos = new FormData(formularioReAg);
                reagendarModal.show();

                try {
                    const respuesta = await fetch(formularioReAg.action, {
                        method: 'POST',
                        body: datos,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const resultado = await respuesta.json();

                    if(resultado.status === "exito") {
                        formularioReAg.reset();
                        let alertaCita = `
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="icon fas fa-check"></i> 
                                ${resultado.mensaje}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        `;
                        calendar.refetchEvents();

                        document.getElementById('alertaReagCita').innerHTML = alertaCita;
                        
                        setTimeout(function (){
                            document.getElementById('alertaReagCita').innerHTML = "";
                            $('#modalReagendar').modal('hide');
                        }, 3000);

                        
                    }else if(resultado.status === "error") {
                        let alertaCita = `
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="icon fas fa-xmark"></i> 
                                ${resultado.mensaje}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        `;
                        document.getElementById('alertaReagCita').innerHTML = alertaCita;
                        setTimeout(function (){
                            document.getElementById('alertaReagCita').innerHTML = "";
                        }, 3000);

                    }else if (resultado.status === "errores") {
                        for (let campo in resultado.errores) {
                        const elemento = document.getElementById(campo);
                            if (elemento) {
                            elemento.textContent = resultado.errores[campo]; 
                            elemento.style.pointerEvents = 'none';

                                setTimeout(function(){
                                  elemento.style.pointerEvents = '';
                                  elemento.textContent = '';
                                }, 3000);
                            }
                        }
                    }     
                } catch (error) {
                    console.error("Error:", error);
                } finally {
                    setTimeout(() => {
                    reagendarModal.hide();
                    }, 500);
                }
            }

        });
    }



});