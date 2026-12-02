<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConsultaMedicaRequest;
use App\Models\Cita;
use App\Models\Consulta;
use App\Models\Enfermedad;
use App\Models\Paciente;
use App\Models\Persona;
use App\Models\User;
use App\Models\Auditoria;
use App\Models\Protocolo;
use App\Models\MedicinaProt;
use App\Models\MedicinaTrat;
use App\Models\Tratamiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ConsultaController extends Controller
{
    public function listarConP(Request $request)
    {
        $query = Consulta::with(['paciente.persona', 'enfermedad', 'cita'])->where('status', 0);

        if ($request->filled('busqueda')) {
            $busqueda = $request->string('busqueda')->trim();
            $query->where(function ($consulta) use ($busqueda) {
                $consulta->whereHas('paciente', function ($paciente) use ($busqueda) {
                    $paciente->where('hc', 'like', "%{$busqueda}%")
                        ->orWhereHas('persona', function ($persona) use ($busqueda) {
                            $persona->where('nombres', 'like', "%{$busqueda}%")
                                ->orWhere('apellidos', 'like', "%{$busqueda}%")
                                ->orWhereRaw("CONCAT(nombres, ' ', apellidos) ILIKE ?", ["%{$busqueda}%"]);
                        });
                })->orWhereHas('cita', function ($cita) use ($busqueda) {
                    $cita->where('numero_hc', 'like', "%{$busqueda}%")
                        ->orWhere('nombres_paciente', 'like', "%{$busqueda}%")
                        ->orWhere('apellidos_paciente', 'like', "%{$busqueda}%");
                });
            });
        }

        if ($request->filled('fecha')) {
            $query->whereDate('fecha_hora', $request->input('fecha'));
        }

        if ($request->input('usuario')) {
            $usuario = $request->input('usuario');
        }

        // Guardar para auditar
        $aud = new Auditoria;
        $aud->descripcion = 'Ingreso al listado de consultas pendientes';
        $aud->modulo = 'Consultas Medicas';
        $aud->id_usuario = $usuario;
        $aud->accion = "Listado";

        if ($aud->save()) {
            return response()->json(
                $query->orderBy('fecha_hora', 'desc')->get()
            );
        }

    }

    public function listarConR(Request $request)
    {
        $query = Consulta::with(['paciente.persona', 'enfermedad', 'cita'])->where('status', 1);

        if ($request->filled('busqueda')) {
            $busqueda = $request->string('busqueda')->trim();
            $query->where(function ($consulta) use ($busqueda) {
                $consulta->whereHas('paciente', function ($paciente) use ($busqueda) {
                    $paciente->where('hc', 'like', "%{$busqueda}%")
                        ->orWhereHas('persona', function ($persona) use ($busqueda) {
                            $persona->where('nombres', 'like', "%{$busqueda}%")
                                ->orWhere('apellidos', 'like', "%{$busqueda}%")
                                ->orWhereRaw("CONCAT(nombres, ' ', apellidos) ILIKE ?", ["%{$busqueda}%"]);
                        });
                })->orWhereHas('cita', function ($cita) use ($busqueda) {
                    $cita->where('numero_hc', 'like', "%{$busqueda}%")
                        ->orWhere('nombres_paciente', 'like', "%{$busqueda}%")
                        ->orWhere('apellidos_paciente', 'like', "%{$busqueda}%");
                });
            });
        }

        if ($request->filled('fecha')) {
            $query->whereDate('fecha_hora', $request->input('fecha'));
        }

        if ($request->input('usuario')) {
            $usuario = $request->input('usuario');
        }

        // Guardar para auditar
        $aud = new Auditoria;
        $aud->descripcion = 'Ingreso al listado de consultas realizadas';
        $aud->modulo = 'Consultas Medicas';
        $aud->id_usuario = $usuario;
        $aud->accion = "Listado";

        if ($aud->save()) {
            return response()->json(
                $query->orderBy('fecha_hora', 'desc')->get()
            );
        }
    }

    public function obtenerEnf(){
        $enfermedades = Enfermedad::all(); 
        return response()->json($enfermedades);
    }

    public function precargarConP($id)
    {
        $consulta = Cita::with('consulta.paciente.persona', 'consulta.enfermedad')->where('cita_id', $id)->first();
        return response()->json($consulta);
    }

    public function registrarCon1(Request $request)
    {
        try {
            DB::beginTransaction();

            $errores = [];

            if (empty($request->enfConPriReg)) {
                $errores['alertEnfConPriReg'] = "Complete esta informacion";
            }

            if ($request->pesoConPriReg === null || $request->pesoConPriReg === '') {
                $errores['alertPesoConPriReg'] = "Complete esta informacion";
            } elseif (!is_numeric($request->pesoConPriReg) || $request->pesoConPriReg <= 0) {
                $errores['alertPesoConPriReg'] = "Ingrese un valor numérico válido y mayor a 0";
            }

            if ($request->tallaConPriReg === null || $request->tallaConPriReg === '') {
                $errores['alertTallaConPriReg'] = "Complete esta informacion";
            } elseif (!is_numeric($request->tallaConPriReg) || $request->tallaConPriReg <= 0) {
                $errores['alertTallaConPriReg'] = "Ingrese un valor numérico válido y mayor a 0";
            }

            if ($request->scConPriReg === null || $request->scConPriReg === '') {
                $errores['alertScConPriReg'] = "Complete esta informacion";
            } elseif (!is_numeric($request->scConPriReg) || $request->scConPriReg <= 0) {
                $errores['alertScConPriReg'] = "Ingrese un valor numérico válido y mayor a 0";
            }

            if ($request->fcConPriReg === null || $request->fcConPriReg === '') {
                $errores['alertFcConPriReg'] = "Complete esta informacion";
            } elseif (!is_numeric($request->fcConPriReg) || $request->fcConPriReg < 0) {
                $errores['alertFcConPriReg'] = "Ingrese un valor numérico válido";
            }

            if ($request->frConPriReg === null || $request->frConPriReg === '') {
                $errores['alertFrConPriReg'] = "Complete esta informacion";
            } elseif (!is_numeric($request->frConPriReg) || $request->frConPriReg < 0) {
                $errores['alertFrConPriReg'] = "Ingrese un valor numérico válido";
            }

            if ($request->antePersoConPriReg === null || trim($request->antePersoConPriReg) === '') {
                $errores['alertAntePersoConPriReg'] = "Complete esta informacion";
            } elseif (strlen($request->antePersoConPriReg) > 5000) {
                $errores['alertAntePersoConPriReg'] = "El texto es demasiado largo (máximo 5000 caracteres)";
            }

            if ($request->anteFamiConPriReg === null || trim($request->anteFamiConPriReg) === '') {
                $errores['alertAnteFamiConPriReg'] = "Complete esta informacion";
            } elseif (strlen($request->anteFamiConPriReg) > 5000) {
                $errores['alertAnteFamiConPriReg'] = "El texto es demasiado largo (máximo 5000 caracteres)";
            }

            if ($request->signosConPriReg === null || trim($request->signosConPriReg) === '') {
                $errores['alertSignosConPriReg'] = "Complete esta informacion";
            } elseif (strlen($request->signosConPriReg) > 5000) {
                $errores['alertSignosConPriReg'] = "El texto es demasiado largo (máximo 5000 caracteres)";
            }

            if ($request->subjConPriReg === null || trim($request->subjConPriReg) === '') {
                $errores['alertSubjConPriReg'] = "Complete esta informacion";
            } elseif (strlen($request->subjConPriReg) > 5000) {
                $errores['alertSubjConPriReg'] = "El texto es demasiado largo (máximo 5000 caracteres)";
            }

            if ($request->planConPriReg === null || trim($request->planConPriReg) === '') {
                $errores['alertPlanConPriReg'] = "Complete esta informacion";
            } elseif (strlen($request->planConPriReg) > 5000) {
                $errores['alertPlanConPriReg'] = "El texto es demasiado largo (máximo 5000 caracteres)";
            }

            if (empty($request->citaFechaConPriReg)) {
                $errores['alertCitaFechaConPriReg'] = "Complete esta informacion";
            }

            $fechaAgendada = new \DateTime($request->citaFechaConPriReg);
            $fechaActual = new \DateTime();

            if ($fechaAgendada <= $fechaActual) {
                $errores['alertCitaFechaConPriReg'] = "La fecha debe ser después de la actual";
            }


            if (empty($request->citaHoraConPriReg)) {
                $errores['alertCitaHoraConPriReg'] = "Complete esta informacion";
            }

            if (empty($request->hcPaConPriReg)) {
                $errores['alertHcPaConPriReg'] = "Complete esta informacion";
            }       

            if ($request->nombrePa1ConPriReg === null || trim($request->nombrePa1ConPriReg) === '') {
                $errores['alertNombrePa1ConPriReg'] = "Complete esta informacion";
            } elseif (strlen(trim($request->nombrePa1ConPriReg)) < 2) {
                $errores['alertNombrePa1ConPriReg'] = "Ingrese un nombre válido";
            }

            if ($request->nombrePa2ConPriReg !== null && trim($request->nombrePa2ConPriReg) !== '') {
                if (strlen(trim($request->nombrePa2ConPriReg)) < 2) {
                    $errores['alertNombrePa2ConPriReg'] = "Ingrese un nombre válido";
                }
            }

            if ($request->apellidoPa1ConPriReg === null || trim($request->apellidoPa1ConPriReg) === '') {
                $errores['alertApellidoPa1ConPriReg'] = "Complete esta informacion";
            } elseif (strlen(trim($request->apellidoPa1ConPriReg)) < 2) {
                $errores['alertApellidoPa1ConPriReg'] = "Ingrese un apellido válido";
            }

            if ($request->apellidoPa2ConPriReg !== null && trim($request->apellidoPa2ConPriReg) !== '') {
                if (strlen(trim($request->apellidoPa2ConPriReg)) < 2) {
                    $errores['alertApellidoPa2ConPriReg'] = "Ingrese un apellido válido";
                }
            }

            if (empty($request->sexoPaConPriReg)) {
                $errores['alertSexoPaConPriReg'] = "Complete esta informacion";
            }

            if ($request->emailPaConPriReg === null || trim($request->emailPaConPriReg) === '') {
                $errores['alertEmailPaConPriReg'] = "Complete esta informacion";
            } elseif (!filter_var($request->emailPaConPriReg, FILTER_VALIDATE_EMAIL)) {
                $errores['alertEmailPaConPriReg'] = "Ingrese una dirección de correo electrónico válida";
            }

            if ($request->tlfPaConPriReg === null || trim($request->tlfPaConPriReg) === '') {
                $errores['alertTlfPaConPriReg'] = "Complete esta informacion";
            } else {
                $tlfLimpio = trim($request->tlfPaConPriReg);
                
                if (!preg_match('/^[0-9]{7,15}$/', $tlfLimpio)) {
                    $errores['alertTlfPaConPriReg'] = "Ingrese un número telefónico válido (solo números, entre 7 y 15 dígitos)";
                }
            }

            if ($request->dirPaConPriReg === null || trim($request->dirPaConPriReg) === '') {
                $errores['alertDirPaConPriReg'] = "Complete esta informacion";
            } elseif (strlen(trim($request->dirPaConPriReg)) < 10) {
                $errores['alertDirPaConPriReg'] = "Ingrese una dirección más detallada (mínimo 10 caracteres)";
            }

            if (empty($request->estadoPaConPriReg)) {
                $errores['alertEstadoPaConPriReg'] = "Complete esta informacion";
            }

            if (empty($request->muniPaConPriReg)) {
                $errores['alertMuniPaConPriReg'] = "Complete esta informacion";
            }

            if (empty($request->parroquiaPaConPriReg)) {
                $errores['alertParroquiaPaConPriReg'] = "Complete esta informacion";
            }

            if (!empty($errores)) {
                return response()->json([
                    "status" => "error",
                    "errores" => $errores,
                    "mensaje" => "Complete la informacion corectamente"
                ]);
                exit;
            } else {

                $usuario = $request->usuConPriReg;

                $tiempoActual = new \DateTime();
                $fechaHora = $tiempoActual->format('Y-m-d H:i:s');
                $fechaHoraProx = new \DateTime("$request->citaFechaConPriReg $request->citaHoraConPriReg");
                $proxCita = $fechaHoraProx->format('Y-m-d H:i:s');

                $consulta = Consulta::with('paciente.persona')->where('consulta_id', $request->conPriReg)->first();

                $consulta->medico_id = $usuario;
                $consulta->enfermedad_id = $request->enfConPriReg;
                $consulta->fecha_hora = $fechaHora;
                $consulta->peso = $request->pesoConPriReg;
                $consulta->talla = $request->tallaConPriReg;
                $consulta->sc = $request->scConPriReg;
                $consulta->fc = $request->fcConPriReg;
                $consulta->fr = $request->frConPriReg;
                $consulta->ante_personal = $request->antePersoConPriReg;
                $consulta->ante_familiar = $request->anteFamiConPriReg;
                $consulta->sintomas = $request->signosConPriReg;
                $consulta->subjetivo = $request->subjConPriReg;
                $consulta->plan_trabajo = $request->planConPriReg;
                $consulta->proxima_cita = $proxCita;
                $consulta->status = 1;

                if ($consulta->save()) {

                    $idPaciente = $consulta->paciente_id;

                    if (empty($request->nombrePa2ConPriReg)) {
                        $nombresPa = $request->nombrePa1ConPriReg;
                    } else {
                        $nombresPa = $request->nombrePa1ConPriReg.' '.$request->nombrePa2ConPriReg;
                    }
                    
                    if (empty($request->apellidoPa2ConPriReg)) {
                        $apellidosPa = $request->apellidoPa1ConPriReg;
                    } else {
                        $apellidosPa = $request->apellidoPa1ConPriReg.' '.$request->apellidoPa2ConPriReg;
                    }
                    
                    $sexoPa = $request->sexoPaConPriReg;
                    $emailPa = $request->emailPaConPriReg;
                    $telfPa = $request->tlfPaConPriReg;
                    $dirPa = $request->dirPaConPriReg;
                    $estadoPa = $request->estadoPaConPriReg;
                    $muniPa = $request->muniPaConPriReg;
                    $parroquiaPa = $request->parroquiaPaConPriReg;

                    $paciente = Paciente::where('paciente_id', $idPaciente)->with('persona')->first();

                    $paciente->persona->nombres = $nombresPa;
                    $paciente->persona->apellidos = $apellidosPa;
                    $paciente->persona->sexo = $sexoPa;
                    $paciente->persona->telefono = $telfPa;
                    $paciente->persona->email = $emailPa;
                    $paciente->persona->direccion_exacta = $dirPa;
                    $paciente->persona->estado_id = $estadoPa;
                    $paciente->persona->municipio_id = $muniPa;
                    $paciente->persona->parroquia_id = $parroquiaPa;

                    if ($paciente->persona->save()) {

                        $consultaInter = new Consulta;

                        $consultaInter->paciente_id = $paciente->paciente_id;
                        $consultaInter->enfermedad_id = $request->enfConPriReg;
                        $consultaInter->ante_personal = $request->antePersoConPriReg;
                        $consultaInter->ante_familiar = $request->anteFamiConPriReg;
                        $consultaInter->sintomas = $request->signosConPriReg;
                        $consultaInter->tipo = 2;
                        $consultaInter->fecha_hora = $proxCita;
                        $consultaInter->status = 0;

                        if ($consultaInter->save()) {

                            $citaAnterior = Cita::where('consulta_id', $consulta->consulta_id)->whereNotNull('nombres_representante')->first();
                            $cita = new Cita;

                            $cita->nombres_paciente = $nombresPa;
                            $cita->apellidos_paciente = $apellidosPa;
                            $cita->nombres_representante = $citaAnterior->nombres_representante;
                            $cita->apellidos_representante = $citaAnterior->apellidos_representante;
                            $cita->numero_hc = $paciente->hc;
                            $cita->fecha_hora = $proxCita;
                            $cita->consulta_id = $consultaInter->consulta_id;

                            if ($cita->save()) {
                                
                                DB::commit();

                                // Guardar para auditar
                                $aud = new Auditoria;
                                $aud->descripcion = 'Atendio una Primera Consulta';
                                $aud->modulo = 'Consultas Medicas';
                                $aud->id_usuario = $usuario;
                                $aud->accion = "Registro";

                                if ($aud->save()) {
                                    return response()->json([
                                        'status' => 'exito', 
                                        'mensaje' => 'Se ha registrado la consulta exitosamente'
                                    ]);
                                }
                            }
                        }
                    }
                }
            }

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'mensaje' => 'Error de servidor o base de datos: '. $e->getMessage()
            ]);
        }
    }

    public function precargarProts()
    {
        $protocolos = Protocolo::all(); 
        return response()->json($protocolos);
    }

    public function precargarMeds($id)
    {
        $medicinas = MedicinaProt::with('medicina')->where('id_protocolo', $id)->get(); 
        return response()->json($medicinas);
    }

    public function registrarCon2(Request $request)
    {
        try {
            DB::beginTransaction();

            $errores = [];

            if (empty($request->enfConControlReg)) {
                $errores['alertEnfConControlReg'] = "Complete esta informacion";
            }

            if ($request->pesoConControlReg === null || $request->pesoConControlReg === '') {
                $errores['alertPesoConControlReg'] = "Complete esta informacion";
            } elseif (!is_numeric($request->pesoConControlReg) || $request->pesoConControlReg <= 0) {
                $errores['alertPesoConControlReg'] = "Ingrese un valor numérico válido y mayor a 0";
            }

            if ($request->tallaConControlReg === null || $request->tallaConControlReg === '') {
                $errores['alertTallaConControlReg'] = "Complete esta informacion";
            } elseif (!is_numeric($request->tallaConControlReg) || $request->tallaConControlReg <= 0) {
                $errores['alertTallaConControlReg'] = "Ingrese un valor numérico válido y mayor a 0";
            }

            if ($request->scConControlReg === null || $request->scConControlReg === '') {
                $errores['alertScConControlReg'] = "Complete esta informacion";
            } elseif (!is_numeric($request->scConControlReg) || $request->scConControlReg <= 0) {
                $errores['alertScConControlReg'] = "Ingrese un valor numérico válido y mayor a 0";
            }

            if ($request->fcConControlReg === null || $request->fcConControlReg === '') {
                $errores['alertFcConControlReg'] = "Complete esta informacion";
            } elseif (!is_numeric($request->fcConControlReg) || $request->fcConControlReg < 0) {
                $errores['alertFcConControlReg'] = "Ingrese un valor numérico válido";
            }

            if ($request->frConControlReg === null || $request->frConControlReg === '') {
                $errores['alertFrConControlReg'] = "Complete esta informacion";
            } elseif (!is_numeric($request->frConControlReg) || $request->frConControlReg < 0) {
                $errores['alertFrConControlReg'] = "Ingrese un valor numérico válido";
            }

            if ($request->antePersoConControlReg === null || trim($request->antePersoConControlReg) === '') {
                $errores['alertAntePersoConControlReg'] = "Complete esta informacion";
            } elseif (strlen($request->antePersoConControlReg) > 5000) {
                $errores['alertAntePersoConControlReg'] = "El texto es demasiado largo (máximo 5000 caracteres)";
            }

            if ($request->anteFamiConControlReg === null || trim($request->anteFamiConControlReg) === '') {
                $errores['alertAnteFamiConControlReg'] = "Complete esta informacion";
            } elseif (strlen($request->anteFamiConControlReg) > 5000) {
                $errores['alertAnteFamiConControlReg'] = "El texto es demasiado largo (máximo 5000 caracteres)";
            }

            if ($request->signosConControlReg === null || trim($request->signosConControlReg) === '') {
                $errores['alertSignosConControlReg'] = "Complete esta informacion";
            } elseif (strlen($request->signosConControlReg) > 5000) {
                $errores['alertSignosConControlReg'] = "El texto es demasiado largo (máximo 5000 caracteres)";
            }

            if ($request->subjConControlReg === null || trim($request->subjConControlReg) === '') {
                $errores['alertSubjConControlReg'] = "Complete esta informacion";
            } elseif (strlen($request->subjConControlReg) > 5000) {
                $errores['alertSubjConControlReg'] = "El texto es demasiado largo (máximo 5000 caracteres)";
            }

            if ($request->planConControlReg === null || trim($request->planConControlReg) === '') {
                $errores['alertPlanConControlReg'] = "Complete esta informacion";
            } elseif (strlen($request->planConControlReg) > 5000) {
                $errores['alertPlanConControlReg'] = "El texto es demasiado largo (máximo 5000 caracteres)";
            }

            if (empty($request->citaFechaConControlReg)) {
                $errores['alertCitaFechaConControlReg'] = "Complete esta informacion";
            }

            $fechaAgendada = new \DateTime($request->citaFechaConControlReg);
            $fechaActual = new \DateTime();

            if ($fechaAgendada <= $fechaActual) {
                $errores['alertCitaFechaConControlReg'] = "La fecha debe ser después de la actual";
            }

            if (empty($request->citaHoraConControlReg)) {
                $errores['alertCitaHoraConControlReg'] = "Complete esta informacion";
            }

            if (empty($request->hcPaConControlReg)) {
                $errores['alertHcPaConControlReg'] = "Complete esta informacion";
            }

            if ($request->nombrePa1ConControlReg === null || trim($request->nombrePa1ConControlReg) === '') {
                $errores['alertNombrePa1ConControlReg'] = "Complete esta informacion";
            } elseif (strlen(trim($request->nombrePa1ConControlReg)) < 2) {
                $errores['alertNombrePa1ConControlReg'] = "Ingrese un nombre válido";
            }

            if ($request->nombrePa2ConControlReg !== null && trim($request->nombrePa2ConControlReg) !== '') {
                if (strlen(trim($request->nombrePa2ConControlReg)) < 2) {
                    $errores['alertNombrePa2ConControlReg'] = "Ingrese un nombre válido";
                }
            }

            if ($request->apellidoPa1ConControlReg === null || trim($request->apellidoPa1ConControlReg) === '') {
                $errores['alertApellidoPa1ConControlReg'] = "Complete esta informacion";
            } elseif (strlen(trim($request->apellidoPa1ConControlReg)) < 2) {
                $errores['alertApellidoPa1ConControlReg'] = "Ingrese un apellido válido";
            }

            if ($request->apellidoPa2ConControlReg !== null && trim($request->apellidoPa2ConControlReg) !== '') {
                if (strlen(trim($request->apellidoPa2ConControlReg)) < 2) {
                    $errores['alertApellidoPa2ConControlReg'] = "Ingrese un apellido válido";
                }
            }

            if (empty($request->sexoPaConControlReg)) {
                $errores['alertSexoPaConControlReg'] = "Complete esta informacion";
            }

            if ($request->emailPaConControlReg === null || trim($request->emailPaConControlReg) === '') {
                $errores['alertEmailPaConControlReg'] = "Complete esta informacion";
            } elseif (!filter_var($request->emailPaConControlReg, FILTER_VALIDATE_EMAIL)) {
                $errores['alertEmailPaConControlReg'] = "Ingrese una dirección de correo electrónico válida";
            }

            if ($request->tlfPaConControlReg === null || trim($request->tlfPaConControlReg) === '') {
                $errores['alertTlfPaConControlReg'] = "Complete esta informacion";
            } else {
                $tlfLimpio = trim($request->tlfPaConControlReg);
                
                if (!preg_match('/^[0-9]{7,15}$/', $tlfLimpio)) {
                    $errores['alertTlfPaConControlReg'] = "Ingrese un número telefónico válido (solo números, entre 7 y 15 dígitos)";
                }
            }


            if ($request->dirPaConControlReg === null || trim($request->dirPaConControlReg) === '') {
                $errores['alertDirPaConControlReg'] = "Complete esta informacion";
            } elseif (strlen(trim($request->dirPaConControlReg)) < 10) {
                $errores['alertDirPaConControlReg'] = "Ingrese una dirección más detallada (mínimo 10 caracteres)";
            }

            if (empty($request->estadoPaConControlReg)) {
                $errores['alertEstadoPaConControlReg'] = "Complete esta informacion";
            }

            if (empty($request->muniPaConControlReg)) {
                $errores['alertMuniPaConControlReg'] = "Complete esta informacion";
            }

            if (empty($request->parroquiaPaConControlReg)) {
                $errores['alertParroquiaPaConControlReg'] = "Complete esta informacion";
            }

            if (!empty($errores)) {
                return response()->json([
                    "status" => "error",
                    "errores" => $errores,
                    "mensaje" => "Complete la informacion correctamente"
                ]);
                exit;
            }

            if (!$request->has('protocolos') || empty($request->input('protocolos'))) {
                return response()->json([
                    "status" => "error",
                    "mensaje" => "Establezca un tratamiento en la pagina 3",
                ]);
            }

            $datosProtocolos = $request->input('protocolos');

            foreach ($datosProtocolos as $protocoloId => $contenido) {
                $medicinas = $contenido['medicinas'] ?? [];
                $vias = $contenido['vias'] ?? [];

                foreach ($medicinas as $medicinaId => $nombreMedicina) {
                    $viaSeleccionada = $vias[$medicinaId] ?? null;

                    if ($viaSeleccionada === null || trim($viaSeleccionada) === '') {
                        return response()->json([
                            "status" => "error",
                            "mensaje" => "Complete la informacion correctamente"
                        ]);
                    }
                }
            }

            $usuario = $request->usuConControlReg;

            $tiempoActual = new \DateTime();
            $fechaHora = $tiempoActual->format('Y-m-d H:i:s');
            $fechaHoraProx = new \DateTime("$request->citaFechaConControlReg $request->citaHoraConControlReg");
            $proxCita = $fechaHoraProx->format('Y-m-d H:i:s');

            $consulta = Consulta::with('paciente.persona')->where('consulta_id', $request->conControlReg)->first();

            $consulta->medico_id = $usuario;
            $consulta->enfermedad_id = $request->enfConControlReg;
            $consulta->fecha_hora = $fechaHora;
            $consulta->peso = $request->pesoConControlReg;
            $consulta->talla = $request->tallaConControlReg;
            $consulta->sc = $request->scConControlReg;
            $consulta->fc = $request->fcConControlReg;
            $consulta->fr = $request->frConControlReg;
            $consulta->ante_personal = $request->antePersoConControlReg;
            $consulta->ante_familiar = $request->anteFamiConControlReg;
            $consulta->sintomas = $request->signosConControlReg;
            $consulta->subjetivo = $request->subjConControlReg;
            $consulta->plan_trabajo = $request->planConControlReg;
            $consulta->proxima_cita = $proxCita;
            $consulta->status = 1;

            if ($consulta->save()) {

                $idPaciente = $consulta->paciente_id;

                $nombresPa = $request->nombrePa1ConControlReg.' '.$request->nombrePa2ConControlReg;
                $apellidosPa = $request->apellidoPa1ConControlReg.' '.$request->apellidoPa2ConControlReg;
                $sexoPa = $request->sexoPaConControlReg;
                $emailPa = $request->emailPaConControlReg;
                $telfPa = $request->tlfPaConControlReg;
                $dirPa = $request->dirPaConControlReg;
                $estadoPa = $request->estadoPaConControlReg;
                $muniPa = $request->muniPaConControlReg;
                $parroquiaPa = $request->parroquiaPaConControlReg;

                $paciente = Paciente::where('paciente_id', $idPaciente)->with('persona')->first();

                $paciente->persona->nombres = $nombresPa;
                $paciente->persona->apellidos = $apellidosPa;
                $paciente->persona->sexo = $sexoPa;
                $paciente->persona->telefono = $telfPa;
                $paciente->persona->email = $emailPa;
                $paciente->persona->direccion_exacta = $dirPa;
                $paciente->persona->estado_id = $estadoPa;
                $paciente->persona->municipio_id = $muniPa;
                $paciente->persona->parroquia_id = $parroquiaPa;

                if ($paciente->persona->save()) {

                    $request->validate([
                        'protocolos' => 'required|array',
                    ]);

                    $tratamiento = Tratamiento::create([
                        'status' => 0
                    ]);

                    $datosProtocolos = $request->input('protocolos');

                    foreach ($datosProtocolos as $protocolo => $contenido) {
                        
                        $medicinas = $contenido['medicinas'] ?? [];
                        $vias = $contenido['vias'] ?? [];

                        foreach ($medicinas as $medicina => $nombreMedicina) {
                            $via = $vias[$medicina] ?? null;

                            MedicinaTrat::create([
                                'paciente_id' => $paciente->paciente_id,
                                'consulta_id' => $consulta->consulta_id,
                                'protocolo_id' => $protocolo,
                                'medico_id' => $request->usuConControlReg,
                                'medicina_id' => $medicina,
                                'tratamiento_id' => $tratamiento->tratamiento_id,
                                'via_admin' => $via,
                                'status' => 0,
                            ]);
                        }
                    }

                    $consultaInter = new Consulta;

                    $consultaInter->paciente_id = $paciente->paciente_id;
                    $consultaInter->enfermedad_id = $request->enfConControlReg;
                    $consultaInter->ante_personal = $request->antePersoConControlReg;
                    $consultaInter->ante_familiar = $request->anteFamiConControlReg;
                    $consultaInter->sintomas = $request->signosConControlReg;
                    $consultaInter->tipo = 2;
                    $consultaInter->fecha_hora = $proxCita;
                    $consultaInter->status = 0;

                    if ($consultaInter->save()) {

                        $citaAnterior = Cita::where('consulta_id', $consulta->consulta_id)->whereNotNull('nombres_representante')->first();
                        $cita = new Cita;

                        $cita->nombres_paciente = $nombresPa;
                        $cita->apellidos_paciente = $apellidosPa;
                        $cita->nombres_representante = $citaAnterior->nombres_representante;
                        $cita->apellidos_representante = $citaAnterior->apellidos_representante;
                        $cita->numero_hc = $paciente->hc;
                        $cita->fecha_hora = $proxCita;
                        $cita->consulta_id = $consultaInter->consulta_id;

                        if ($cita->save()) {
                            
                            DB::commit();

                            // Guardar para auditar
                            $aud = new Auditoria;
                            $aud->descripcion = 'Atendio una Consulta de Control';
                            $aud->modulo = 'Consultas Medicas';
                            $aud->id_usuario = $usuario;
                            $aud->accion = "Registro";

                            if ($aud->save()) {
                                return response()->json([
                                    'status' => 'exito', 
                                    'mensaje' => 'Se ha registrado la consulta exitosamente'
                                ]);
                            }
                        }
                    }
                }
            }

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'mensaje' => 'Error de servidor o base de datos: '. $e->getMessage()
            ]);
        }
    }

    public function ver(Request $request, $id) {
        
        $usuario = $request->input('usuario');

        $detalles = Cita::with('consulta', 'consulta.paciente', 'consulta.medico', 'consulta.enfermedad', 'consulta.medico.persona', 'consulta.paciente.persona')->where('cita_id', $id)->first();

        // Guardar para auditar
        $aud = new Auditoria;
        $aud->descripcion = 'Consulto la informacion de una consulta medica realizada';
        $aud->modulo = 'Consultas Medicas';
        $aud->id_usuario = $usuario;
        $aud->accion = "Consulta";

        if ($aud->save()) {
            return response()->json($detalles);
        }
    }

    public function RegAlta (Request $request) {
        try {
            DB::beginTransaction();

            $errores = [];

            if ($request->justAlta === null || trim($request->justAlta) === '') {
                $errores['justAlta'] = "Complete esta informacion";
            } elseif (strlen($request->justAlta) > 5000) {
                $errores['justAlta'] = "El texto es demasiado largo (máximo 5000 caracteres)";
            }

            if (!empty($errores)) {
                return response()->json([
                    "status" => "error",
                    "errores" => $errores,
                    "mensaje" => "Complete la informacion correctamente"
                ]);
                exit;
            } else {

                $usuario = $request->usuAlta;
                $idCita = $request->conAlta;

                $cita = Cita::with('consulta.paciente.persona', 'consulta.enfermedad')->where('cita_id', $idCita)->first();

                $paciente = $cita->consulta->paciente->persona->nombres.' '.$cita->consulta->paciente->persona->apellidos;
                $cita->consulta->status = 2;
                $cita->consulta->medico_id = $usuario;
                $cita->consulta->plan_trabajo = 'Se le asigna el alta al Paciente. Motivo: '.$request->justAlta;

                if ($cita->consulta->save()) {
                    DB::commit();


                    // Guardar para auditar
                    $aud = new Auditoria;
                    $aud->descripcion = 'Asigno el alta al paciente'.$paciente;
                    $aud->modulo = 'Consultas Medicas';
                    $aud->id_usuario = $usuario;
                    $aud->accion = "Alta";

                    if ($aud->save()) {
                        return response()->json([
                            'status' => 'exito', 
                            'mensaje' => 'Se ha asignado el alta exitosamente'
                        ]);
                    }
                }

            }

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'mensaje' => 'Error de servidor o base de datos: '. $e->getMessage()
            ]);
        }
    }
}
