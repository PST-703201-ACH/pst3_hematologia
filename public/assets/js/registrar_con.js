document.addEventListener('DOMContentLoaded', function() {
    async function cargarParroquias() {
        const select1 = document.getElementById('parroquiaPaConPriReg');
        const select2 = document.getElementById('parroquiaPaConControlReg');

        try {
            const respuesta = await fetch('/obtener-parroquias');
            const parroquias = await respuesta.json();

            parroquias.forEach(parroquia => {
                const option = document.createElement('option');
                option.value = parroquia.parroquia_id;
                option.textContent = parroquia.nombre;
                
                select1.appendChild(option);
                select2.appendChild(option.cloneNode(true)); // <-- Clona el nodo para el segundo select
            });

        } catch (error) {
            console.error("Error al cargar parroquias:", error);
        }
    }

    async function cargarMunicipios() {
        const select1 = document.getElementById('muniPaConPriReg');
        const select2 = document.getElementById('muniPaConControlReg');

        try {
            const respuesta = await fetch('/obtener-municipios');
            const municipios = await respuesta.json();

            municipios.forEach(municipio => {
                const option = document.createElement('option');
                option.value = municipio.municipio_id;
                option.textContent = municipio.nombre;
                
                select1.appendChild(option);
                select2.appendChild(option.cloneNode(true)); // <-- Aquí también
            });

        } catch (error) {
            console.error("Error al cargar municipios:", error);
        }
    }

    async function cargarEstados() {
        const select1 = document.getElementById('estadoPaConPriReg');
        const select2 = document.getElementById('estadoPaConControlReg');

        try {
            const respuesta = await fetch('/obtener-estados');
            const estados = await respuesta.json();

            estados.forEach(estado => {
                const option = document.createElement('option');
                option.value = estado.estado_id;
                option.textContent = estado.nombre;
                
                select1.appendChild(option);
                select2.appendChild(option.cloneNode(true)); // <-- Y aquí
            });

        } catch (error) {
            console.error("Error al cargar estados:", error);
        }
    }

    cargarEstados();
    cargarMunicipios();
    cargarParroquias();

    const formularioConPri = document.getElementById('formRegConPri');
    const formularioConControl = document.getElementById('formRegConControl');
    const registroModal = new bootstrap.Modal(document.getElementById('registrandoModalCon'));

    if (formularioConPri) {
        formularioConPri.addEventListener('submit', async function(con) {
            const confirmacion = confirm("¿Está seguro de registrar esta consulta?");
            con.preventDefault();
            if (confirmacion) {

                const datos = new FormData(formularioConPri);
                registroModal.show();

                try {
                    const respuesta = await fetch(formularioConPri.action, {
                        method: 'POST',
                        body: datos,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const resultado = await respuesta.json();

                    if(resultado.status === "exito") {
                        let alertaCon = `
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="icon fas fa-check"></i> 
                                ${resultado.mensaje}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        `;

                        formularioConPri.reset();
                        intercambiarVista('seccion-consultas');
                        
                        document.getElementById('alertCon').innerHTML = alertaCon;
                        listarConsultaP();
                        setTimeout(function (){
                            document.getElementById('alertCon').innerHTML = "";
                        }, 3000);

                    }else if(resultado.status === "error") {
                        let alertaCon = `
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="icon fas fa-xmark"></i> 
                                ${resultado.mensaje}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        `;
                        document.getElementById('alertCreateConPri').innerHTML = alertaCon;
                        setTimeout(function (){
                            document.getElementById('alertCreateConPri').innerHTML = "";
                        }, 3000);

                        if (resultado.errores) {
                            for (let campo in resultado.errores) {
                            let elemento = document.getElementById(campo);
                                if (elemento) {
                                elemento.textContent = resultado.errores[campo]; 
                                elemento.style.pointerEvents = 'none';

                                    setTimeout(function(){
                                      elemento.style.pointerEvents = '';
                                      elemento.textContent = "";
                                    }, 3000);
                                }
                            }
                        }
                    }     
                } catch (error) {
                    console.error("Error:", error);
                } finally {
                    setTimeout(() => {
                    registroModal.hide();
                    }, 500);
                }
            }
        });
    }

    if (formularioConControl) {
        formularioConControl.addEventListener('submit', async function(con) {
            const confirmacion = confirm("¿Está seguro de registrar esta consulta?");
            con.preventDefault();
            if (confirmacion) {

                const datos = new FormData(formularioConControl);
                registroModal.show();

                try {
                    const respuesta = await fetch(formularioConControl.action, {
                        method: 'POST',
                        body: datos,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const resultado = await respuesta.json();

                    if(resultado.status === "exito") {
                        let alertaCon = `
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="icon fas fa-check"></i> 
                                ${resultado.mensaje}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        `;

                        formularioConControl.reset();
                        intercambiarVista('seccion-consultas');
                        
                        document.getElementById('alertCon').innerHTML = alertaCon;
                        document.getElementById('medsTrat').innerHTML = '';
                        listarConsultaP();
                        setTimeout(function (){
                            document.getElementById('alertCon').innerHTML = "";
                        }, 3000);
                    }else if(resultado.status === "error") {
                        let alertaCon = `
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="icon fas fa-xmark"></i> 
                                ${resultado.mensaje}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        `;
                        document.getElementById('alertCreateConControl').innerHTML = alertaCon;
                        setTimeout(function (){
                            document.getElementById('alertCreateConControl').innerHTML = "";
                        }, 3000);

                        if (resultado.errores) {
                            for (let campo in resultado.errores) {
                            let elemento = document.getElementById(campo);
                                if (elemento) {
                                elemento.textContent = resultado.errores[campo]; 
                                elemento.style.pointerEvents = 'none';

                                    setTimeout(function(){
                                      elemento.style.pointerEvents = '';
                                      elemento.textContent = "";
                                    }, 3000);
                                }
                            }
                        }

                        if (resultado.errores && resultado.errores['via']) {
                            
                            const elementosVias = document.querySelectorAll('.seleccion-via');

                            elementosVias.forEach(elemento => {
                                const originalValue = elemento.value;

                                if (elemento.value === "" || elemento.value === null) {
                                    
                                    elemento.className = 'form-control border border-danger text-danger';
                                    elemento.style.pointerEvents = 'none';

                                    setTimeout(function() {
                                        elemento.className = 'form-control';
                                        elemento.style.pointerEvents = '';
                                        elemento.value = originalValue;
                                    }, 3000);
                                }
                            });
                        }

                    }     
                } catch (error) {
                    console.error("Error:", error);
                } finally {
                    setTimeout(() => {
                    registroModal.hide();
                    }, 500);
                }
            }
        });
    }
});

async function asignarAlta(boton) {
    const id = boton.getAttribute('data-id');
    const altaModal = new bootstrap.Modal(document.getElementById('altaModal'));
    altaModal.show();
    document.getElementById('conAlta').value = id;
    document.getElementById('usuAlta').value = document.getElementById('usuario').textContent;
}

const formularioAlta = document.getElementById('formRegAlta');
const registroModal = new bootstrap.Modal(document.getElementById('registrandoModalAlta'));

if (formularioAlta) {
    formularioAlta.addEventListener('submit', async function(alt) {
        const confirmacion = confirm("¿Está seguro de asignar el alta?");
        alt.preventDefault();
        if (confirmacion) {

            const datos = new FormData(formularioAlta);
            registroModal.show();
            const altaModal = new bootstrap.Modal(document.getElementById('altaModal'));

            try {
                const respuesta = await fetch(formularioAlta.action, {
                    method: 'POST',
                    body: datos,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const resultado = await respuesta.json();

                if(resultado.status === "exito") {
                    let alertaAlta = `
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="icon fas fa-check"></i> 
                            ${resultado.mensaje}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    `;
                    document.getElementById('alertCon').innerHTML = alertaAlta;
                    listarConsultaP();
                    setTimeout(function (){
                        document.getElementById('alertCon').innerHTML = "";
                    }, 3000);

                    formularioAlta.reset();
                    document.querySelector('#altaModal [data-dismiss="modal"]').click();


                    intercambiarVista('seccion-consultas');
                }else if(resultado.status === "error") {
                    let alertaAlta = `
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="icon fas fa-xmark"></i> 
                            ${resultado.mensaje}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    `;
                    document.getElementById('alertCreateAlta').innerHTML = alertaAlta;
                    setTimeout(function (){
                        document.getElementById('alertCreateAlta').innerHTML = "";
                    }, 3000);

                    if (resultado.errores) {
                        for (let campo in resultado.errores) {
                        let elemento = document.getElementById(campo);
                            if (elemento) {
                            elemento.textContent = resultado.errores[campo]; 
                            elemento.style.pointerEvents = 'none';

                                setTimeout(function(){
                                  elemento.style.pointerEvents = '';
                                  elemento.textContent = "";
                                }, 3000);
                            }
                        }
                    }
                }     
            } catch (error) {
                console.error("Error:", error);
            } finally {
                setTimeout(() => {
                registroModal.hide();
                }, 500);
            }
        }
    });
}

async function precargarDatosCon(boton) {
    document.getElementById('formRegConPri').reset();
    document.getElementById('formRegConControl').reset();
    const id = boton.getAttribute('data-id');

    try {
        var respuesta = await fetch(`/medico/obtener-enfermedades`);
        const datosEnf = await respuesta.json();
        const selectEnf1 = document.querySelector('select[name="enfConPriReg"]');
        const selectEnf2 = document.querySelector('select[name="enfConControlReg"]');
        selectEnf1.innerHTML = '';
        selectEnf1.innerHTML = '<option value="" disabled selected>Seleccione la enfermedad</option>';
        selectEnf2.innerHTML = '';
        selectEnf2.innerHTML = '<option value="" disabled selected>Seleccione la enfermedad</option>';

        datosEnf.forEach(enf => {
            const option = document.createElement('option');
            option.value = enf.enfermedad_id;
            option.textContent = enf.descripcion;
            selectEnf1.appendChild(option);
            selectEnf2.appendChild(option.cloneNode(true));
        });

        respuesta = await fetch(`/medico/precargar-con/${id}`);
        const datosCon = await respuesta.json();

        let enfCon = datosCon?.consulta?.enfermedad?.enfermedad_id;

        if (enfCon === null || enfCon === undefined) {
            enfCon = '';
        }

        let nombresPa = datosCon.consulta.paciente.persona.nombres;
        let apellidosPa = datosCon.consulta.paciente.persona.apellidos;

        let representante = datosCon.nombres_representante+' '+datosCon.apellidos_representante;
        let hc = datosCon.consulta.paciente.hc;
        let nombrePa = nombresPa.split(" ");
        let apellidoPa = apellidosPa.split(" ");

        let cedula = datosCon.consulta.paciente.persona.cedula;
        let cedulaPa = cedula.split("-");
        let naciPa = datosCon.consulta.paciente.persona.fecha_nacimiento;

        const fechaNac = new Date(naciPa.replace(' ', 'T'));
        const hoy = new Date();

        const cumpleEsteAnio = new Date(hoy.getFullYear(), fechaNac.getMonth(), fechaNac.getDate(), fechaNac.getHours(), fechaNac.getMinutes());

        const edad = hoy.getFullYear() - fechaNac.getFullYear() - (hoy < cumpleEsteAnio ? 1 : 0);

        document.getElementById("edadPaConReg").textContent = `${edad} años`;

        let sexoPa = datosCon.consulta.paciente.persona.sexo;
        let emailPa = datosCon.consulta.paciente.persona.email;
        let telfPa = datosCon.consulta.paciente.persona.telefono;
        let dirPa = datosCon.consulta.paciente.persona.direccion_exacta;
        let estPa = datosCon.consulta.paciente.persona.estado_id;
        let muniPa = datosCon.consulta.paciente.persona.municipio_id;
        let parroquiaPa = datosCon.consulta.paciente.persona.parroquia_id;

        let tipo = '';
        let boton1 = document.createElement('button');
        let boton2 = document.createElement('button');

        const seccionControl1 = document.getElementById('seccion-consultaControl-registrar1');
        const seccionControl2 = document.getElementById('seccion-consultaControl-registrar2');

        boton1.className = 'btn btn-outline-primary m-1';
        boton1.textContent = '1';
        boton1.type = 'button';
        boton2.className = 'btn btn-outline-primary m-1';
        boton2.textContent = '2';
        boton2.type = 'button';


        function actualizarBotonesControl() {
            if (seccionControl1.classList.contains('d-none')) {
                boton1.className = 'btn btn-outline-primary m-1';
            } else {
                boton1.className = 'btn btn-primary m-1';
            }

            if (seccionControl2.classList.contains('d-none')) {
                boton2.className = 'btn btn-outline-primary m-1';
            } else {
                boton2.className = 'btn btn-primary m-1';
            }
        }

        if (datosCon.consulta.tipo == 1){
            document.getElementById('btnPagsConReg').innerHTML = '';
            document.getElementById('btnConAnte').innerHTML = '';
            document.getElementById('formConControl').classList.add('d-none');
            document.getElementById('formConPri').classList.remove('d-none');

            tipo = 'Primera consulta';

            document.getElementById('nombrePaConReg').textContent = nombresPa+' '+apellidosPa;
            document.getElementById('nombreRepConReg').textContent = representante;
            document.getElementById('hcConReg').textContent = hc;
            document.getElementById('tipoConPriReg').textContent = tipo;
            document.getElementById('conPriReg').value = datosCon.consulta.consulta_id;
            document.getElementById('usuConPriReg').value = document.getElementById('usuario').textContent;
            
            document.querySelector('input[name="nombrePa1ConPriReg"]').value = nombrePa[0];
            
            if (nombrePa[1]) {
                document.querySelector('input[name="nombrePa2ConPriReg"]').value = nombrePa[1];
            }

            document.querySelector('input[name="apellidoPa1ConPriReg"]').value = apellidoPa[0];
            

            if (apellidoPa[1]) {
                document.querySelector('input[name="apellidoPa2ConPriReg"]').value = apellidoPa[1];
            }

            document.querySelector('input[name="hcPaConPriReg"]').value = hc;
            document.querySelector('span[name="nacPaConPriReg"]').textContent = cedulaPa[0];
            document.querySelector('span[name="cedulaPaConPriReg"]').textContent = cedulaPa[1];


        }else if (datosCon.consulta.tipo == 2){

            document.getElementById('formConPri').classList.add('d-none');
            document.getElementById('formConControl').classList.remove('d-none');

            tipo = 'Consulta de control';

            seccionControl2.classList.add('d-none');
            seccionControl1.classList.remove('d-none');

            document.getElementById('btnPagsConReg').innerHTML = '';
            document.getElementById('btnPagsConReg').appendChild(boton1);
            document.getElementById('btnPagsConReg').appendChild(boton2);
            document.getElementById('btnConAnte').innerHTML = `
                <button 
                    type="button" 
                    onclick="verConAnte()" 
                    class="btn btn-sm btn-info" >
                        <i class="fas fa-solid fa-info"></i> Antecedentes
                </button>
            `;

            actualizarBotonesControl();

            boton1.addEventListener('click', function () {
                seccionControl2.classList.add('d-none');
                seccionControl1.classList.remove('d-none');
                actualizarBotonesControl();
            });

            boton2.addEventListener('click', function () {
                seccionControl1.classList.add('d-none');
                seccionControl2.classList.remove('d-none');
                actualizarBotonesControl();
            });

            document.querySelector('select[name="enfConControlReg"]').value = enfCon;
            document.querySelector('textarea[name="antePersoConControlReg"]').value = datosCon.consulta.ante_personal;
            document.querySelector('textarea[name="anteFamiConControlReg"]').value = datosCon.consulta.ante_familiar;
            document.querySelector('textarea[name="signosConControlReg"]').value = datosCon.consulta.sintomas;

            document.getElementById('nombrePaConReg').textContent = nombresPa+' '+apellidosPa;
            document.getElementById('nombreRepConReg').textContent = representante;
            document.getElementById('hcConReg').textContent = hc;
            document.getElementById('tipoConControlReg').textContent = tipo;
            document.getElementById('conControlReg').value = datosCon.consulta.consulta_id;
            document.getElementById('usuConControlReg').value = document.getElementById('usuario').textContent;
            
            document.querySelector('input[name="nombrePa1ConControlReg"]').value = nombrePa[0];
            
            if (nombrePa[1]) {
                document.querySelector('input[name="nombrePa2ConControlReg"]').value = nombrePa[1];
            }

            document.querySelector('input[name="apellidoPa1ConControlReg"]').value = apellidoPa[0];
            

            if (apellidoPa[1]) {
                document.querySelector('input[name="apellidoPa2ConControlReg"]').value = apellidoPa[1];
            }

            document.querySelector('input[name="hcPaConControlReg"]').value = hc;
            document.querySelector('span[name="nacPaConControlReg"]').textContent = cedulaPa[0];
            document.querySelector('span[name="cedulaPaConControlReg"]').textContent = cedulaPa[1];
            
            document.querySelector('select[name="sexoPaConControlReg"]').value = sexoPa;
            document.querySelector('input[name="emailPaConControlReg"]').value = emailPa;
            document.querySelector('input[name="tlfPaConControlReg"]').value = telfPa;
            document.querySelector('textarea[name="dirPaConControlReg"]').value = dirPa;
            document.querySelector('select[name="estadoPaConControlReg"]').value = estPa;
            document.querySelector('select[name="muniPaConControlReg"]').value = muniPa;
            document.querySelector('select[name="parroquiaPaConControlReg"]').value = parroquiaPa;

        }

    } catch (error) { 
        console.error("Error al pre-cargar datos:", error);
    }
}

function verConAnte() {
    const altaAnte = new bootstrap.Modal(document.getElementById('modalAntecedentesInfo'));
    altaAnte.show();
}

// Precargar protocolos
let protocolos = [];
async function precargarProts() {
    try {
        const respuesta = await fetch('/medico/obtener-protocolos');
        
        protocolos = await respuesta.json(); 
    } catch (error) {
        console.error("Error al cargar:", error);
    }
}

precargarProts();

const protocolosSeleccionables = [...protocolos];

function enumerarMedProt(tbody) {
    const nums = tbody.querySelectorAll('.numMed');

    nums.forEach((num, index) => {
        num.textContent = index + 1; 
    });
}

function asignarProt() {
    // Creacion de tabla
    const contenedorTabla = document.getElementById('medsTrat');

    const tablaProt = document.createElement('table');
    tablaProt.className = 'table table-striped';

    // Creacion de encabezado
    const theadTabla = document.createElement('thead');

    // Primera fila del encabezado
    const trProt0 = document.createElement('tr');
    const thProt0 = document.createElement('th');
    thProt0.colSpan = 3;
    const selectProt = document.createElement('select');

    selectProt.className = 'form-control seleccion-prot';
    selectProt.innerHTML = '<option value="" disabled selected>Seleccione un protocolo</option>';

    thProt0.appendChild(selectProt);


    const thProt1 = document.createElement('th');
    const btnEliminarProt = document.createElement('button');
    btnEliminarProt.type = "button";
    btnEliminarProt.className = "btn btn-danger elimProt";
    const iconoBoton0 = document.createElement('i');
    iconoBoton0.className = "fas fa-solid fa-minus";
    btnEliminarProt.appendChild(iconoBoton0);
    thProt1.appendChild(btnEliminarProt);

    btnEliminarProt.addEventListener('click', function() {
        const protocolo = btnEliminarProt.closest('table');
        if (protocolo) {
            protocolo.remove();
            filtrarProtocolos();
        }
    });
    
    trProt0.appendChild(thProt0);
    trProt0.appendChild(thProt1);

    const tbodyProt = document.createElement('tbody');

    selectProt.addEventListener('change', () => {
        selectProt.disabled = true;

        const id = selectProt.value;
        selectProt.name = `protocolo[${id}]`;

        filtrarProtocolos();

        async function precargarProts() {
            const respuesta = await fetch(`/medico/obtener-medicinasProt/${id}`);
            let medicinas = await respuesta.json();

            const trProt1 = document.createElement('tr');
            const thProt2 = document.createElement('th');
            thProt2.textContent = '#';
            const thProt3 = document.createElement('th');
            thProt3.textContent = 'Medicina';
            const thProt4 = document.createElement('th');
            thProt4.textContent = 'Via de administracion';
            trProt1.appendChild(thProt2);
            trProt1.appendChild(thProt3);
            trProt1.appendChild(thProt4);
            theadTabla.appendChild(trProt1);

            medicinas.forEach(med => {
                if (tbodyProt.querySelector(`input[name="protocolos[${id}][medicinas][${med.medicina.medicina_id}]"]`)) {
                    return;
                }

                const trProt2 = document.createElement('tr');
                const tdProt1 = document.createElement('td');
                tdProt1.className = 'numMed';
                const tdProt2 = document.createElement('td');
                const inputMed = document.createElement('input');
                inputMed.className = 'form-control';
                inputMed.value = `${med.medicina.descripcion}`;
                inputMed.name = `protocolos[${id}][medicinas][${med.medicina.medicina_id}]`;
                inputMed.readOnly = true;
                const tdProt3 = document.createElement('td');
                const selectVia = document.createElement('select');
                selectVia.className = 'form-control seleccion-via';
                selectVia.innerHTML = '<option value="" disabled selected>Seleccione una via de administracion</option>'
                +'<option value="1">Intramuscular</option>'
                +'<option value="2">Indovenoso</option>'
                +'<option value="3">Oral</option>';
                selectVia.name = `protocolos[${id}][vias][${med.medicina.medicina_id}]`;
                tdProt3.appendChild(selectVia);
                tdProt2.appendChild(inputMed);

                const tdProt4 = document.createElement('td');
                const btnEliminarMed = document.createElement('button');
                btnEliminarMed.type = "button";
                btnEliminarMed.className = "btn btn-danger elimMed";
                const iconoBoton1 = document.createElement('i');
                iconoBoton1.className = "fas fa-solid fa-minus";
                btnEliminarMed.appendChild(iconoBoton1);
                tdProt4.appendChild(btnEliminarMed);

                trProt2.appendChild(tdProt1);
                trProt2.appendChild(tdProt2);
                trProt2.appendChild(tdProt3);
                trProt2.appendChild(tdProt4);

                tbodyProt.appendChild(trProt2);

                enumerarMedProt(tbodyProt);

                tablaProt.appendChild(tbodyProt);

                btnEliminarMed.addEventListener('click', function () {
                    const medicina = btnEliminarMed.closest('tr');
                    
                    if (medicina) {
                        medicina.remove();
                        enumerarMedProt(tbodyProt); 
                    }
                });

            });

        }

        precargarProts();
    });

    protocolos.forEach(prot => {
        selectProt.innerHTML += `<option value="${prot.protocolo_id}">${prot.nombre}</option>`;
    });

    // Union de elementos del cuerpo
    theadTabla.appendChild(trProt0);
    tablaProt.appendChild(theadTabla);

    tablaProt.appendChild(tbodyProt);
    
    // Union de la tabla al contenedor
    contenedorTabla.appendChild(tablaProt);

}

function filtrarProtocolos() {
    const seleccionados = Array.from(document.querySelectorAll('.seleccion-prot'))
   .map(select => select.value)
   .filter(val => val !== "");

    // Busca todos los selects y deshabilita las opciones que ya se usaron
    document.querySelectorAll('.seleccion-prot').forEach(select => {
        select.querySelectorAll('option').forEach(option => {
            if (option.value !== "" && seleccionados.includes(option.value) && select.value !== option.value) {
                option.hidden = true;
            } else {
                option.hidden = false;
            }
        });
    });
}

// Boton de crear nuevo protocolo
document.getElementById('btnNuevoProt').addEventListener('click', () => {
    asignarProt();

    filtrarProtocolos();
});



