<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cita;
use App\Models\Consulta;
use App\Models\Paciente;
use App\Models\Persona;
use App\Models\Auditoria;
use App\Services\CitaExcelExporter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CitaController extends Controller
{
    public function agendar(Request $request)
    {

        $errores = [];

        if (empty($request->pacienteNombre1)) {
            $errores['pacienteNombre1'] = "Complete esta informacion";
        }

        if (empty($request->pacienteApellido1)) {
            $errores['pacienteApellido1'] = "Complete esta informacion";
        }

        if ($request->naciPaReg === null || trim($request->naciPaReg) === '') {

            $errores['naciPaReg'] = "Ingrese la fecha de nacimiento del paciente";
        }

        if (empty($request->nacPaReg)) {
            $errores['nacPaReg'] = "Complete esta informacion";
        }

        if ($request->cedulaPaReg === null || trim($request->cedulaPaReg) === '') {
            $errores['cedulaPaReg'] = "Complete esta informacion";
        } elseif (!ctype_digit($request->cedulaPaReg)) {
            $errores['cedulaPaReg'] = "La cédula debe contener solo números";
        } elseif (strlen($request->cedulaPaReg) < 7 || strlen($request->cedulaPaReg) > 8) {
            $errores['cedulaPaReg'] = "La cédula debe tener entre 7 y 8 dígitos";
        }

        $cedulaEval = $request->nacPaReg.'-'.$request->cedulaPaReg;

        $cedulaExist = Persona::where('cedula', $cedulaEval)->exists();

        if ($cedulaExist) {
            $errores['cedulaPaReg'] = "Este paciente ya esta registrado en el sistema, agende su cita desde el listado de pacientes";
        }

        $fechaActual = new \DateTime();
        $fechaNacimiento = new \DateTime($request->naciPaReg);

        $diferencia = $fechaActual->diff($fechaNacimiento);
        $edad = $diferencia->y;

        if ($edad >= 18) {
            $errores['naciPaReg'] = "El paciente debe ser menor de 18 años";
        }

        if (empty($request->represNombre1)) {
            $errores['represNombre1'] = "Complete esta informacion";
        }

        if (empty($request->represApellido1)) {
            $errores['represApellido1'] = "Complete esta informacion";
        }

        if (empty($request->hc)) {
            $errores['hcReg'] = "Debe ingresar el Nº de historia clinica del nuevo paciente";
        }

        $hcExistente = Paciente::where('hc', $request->hc)->exists();

        if ($hcExistente) {
            $errores['hcReg'] = "Nº de historia clinica no disponible";
        }

        if (empty($request->fechaHora)) {
            $errores['fechaHora'] = "Complete esta informacion";
        }

        $fechaAgendada = new \DateTime($request->fechaCita);

        if ($request->fechaCita === null || trim($request->fechaCita) === '') {
            $errores['fechaCita'] = "Debe seleccionar una fecha";
        } else if ($fechaAgendada <= $fechaActual) {
            $errores['fechaCita'] = "La fecha debe ser después de la actual";
        }

        if (!empty($errores)) {
            return response()->json([
                "status" => "errores",
                "errores" => $errores
            ]);
            exit;
        }

        try {
            $persona = new Persona();
            
            if (!empty($request->pacienteNombre2)) {
                $persona->nombres = $request->pacienteNombre1." ".$request->pacienteNombre2;
            } else {
                $persona->nombres = $request->pacienteNombre1;
            }

            if (!empty($request->pacienteApellido2)) {
                $persona->apellidos = $request->pacienteApellido1." ".$request->pacienteApellido2;
            } else {
                $persona->apellidos = $request->pacienteApellido1;
            }

            $cedulaPa = $request->nacPaReg.'-'.$request->cedulaPaReg;

            $persona->fecha_nacimiento = $request->naciPaReg;
            $persona->cedula = $cedulaPa;

            if ($persona->save()) {
                $paciente = new Paciente();
                $paciente->persona_id = $persona->persona_id;
                $paciente->hc = $request->hc;
                $paciente->status = 0;

                if ($paciente->save()) {
                    $consulta = new Consulta();
                    $consulta->paciente_id = $paciente->paciente_id;
                    $consulta->status = 0;
                    $consulta->tipo = 1;
                    if ($consulta->save()) {
                        $cita = new Cita();

                        if (!empty($request->pacienteNombre2)) {
                            $cita->nombres_paciente = $request->pacienteNombre1." ".$request->pacienteNombre2;
                        } else {
                            $cita->nombres_paciente = $request->pacienteNombre1;
                        }

                        if (!empty($request->pacienteApellido2)) {
                            $cita->apellidos_paciente = $request->pacienteApellido1." ".$request->pacienteApellido2;
                        } else {
                            $cita->apellidos_paciente = $request->pacienteApellido1;
                        }

                        if (!empty($request->represNombre2)) {
                            $cita->nombres_representante = $request->represNombre1." ".$request->represNombre2;
                        } else {
                            $cita->nombres_representante = $request->represNombre1;
                        }

                        if (!empty($request->represApellido2)) {
                            $cita->apellidos_representante = $request->represApellido1." ".$request->represApellido2;
                        } else {
                            $cita->apellidos_representante = $request->represApellido1;
                        }

                        $cita->numero_hc = $request->hc;
                        $cita->fecha_hora = $request->fechaCita.' '.$request->fechaHora.':00';
                        $cita->consulta_id = $consulta->consulta_id;

                        if ($cita->save()) {

                            $usuario = $request->usuCitaReg;

                            // Guardar para auditar
                            $aud = new Auditoria;
                            $aud->descripcion = 'Agendo una cita para una Primera Consulta a '.$cita->nombres_paciente.' '.$cita->apellidos_paciente;
                            $aud->modulo = 'Citas';
                            $aud->id_usuario = $usuario;
                            $aud->accion = "Registro";

                            if ($aud->save()) {
                                return response()->json(['status' => 'exito', 'mensaje' => 'Cita agendada con exito']);
                            }
                            
                        } else {
                            return response()->json(['status' => 'error', 'mensaje' => 'No se ha podido agendar la cita']);
                        }
                    }
                }
            }

            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error', 
                'mensaje' => 'Error de servidor o base de datos: '. $e->getMessage()
            ]);
        }
    }

    public function precargar($id){
        $cita = Cita::with('consulta.paciente.persona')->where('cita_id', $id)->first();
        return response()->json($cita);
    }

    public function reprogramar(Request $request)
    {
        $errores = [];

        if (empty($request->pacienteNombreRep1)) {
            $errores['pacienteNombreRep1'] = "Solo debe ingresar el primer nombre";
        }

        if (empty($request->pacienteApellidoRep1)) {
            $errores['pacienteApellidoRep1'] = "Solo debe ingresar el primer apellido";
        }

        if (empty($request->represNombreRep1)) {
            $errores['represNombreRep1'] = "Solo debe ingresar el primer nombre";
        }

        if (empty($request->represApellidoRep1)) {
            $errores['represApellidoRep1'] = "Solo debe ingresar el primer apellido";
        }

        if (empty($request->hcRep)) {
            $errores['hcRep'] = "Debe ingresar el Nº de historia clinica del nuevo paciente";
        }

        if (empty($request->fechaHoraRep)) {
            $errores['fechaHoraRep'] = "Debe ingresar la hora para la cita";
        }

        if (empty($request->nacPaRep)) {
            $errores['nacPaRep'] = "Complete esta informacion";
        }

        if ($request->cedulaPaRep === null || trim($request->cedulaPaRep) === '') {
            $errores['cedulaPaRep'] = "Complete esta informacion";
        } elseif (!ctype_digit($request->cedulaPaRep)) {
            $errores['cedulaPaRep'] = "La cédula debe contener solo números";
        } elseif (strlen($request->cedulaPaRep) < 7 || strlen($request->cedulaPaRep) > 8) {
            $errores['cedulaPaRep'] = "La cédula debe tener entre 7 y 8 dígitos";
        }

        $fechaActual = new \DateTime();

        $fechaAgendada = new \DateTime($request->fechaCitaRep);

        if ($request->fechaCitaRepro === null || trim($request->fechaCitaRepro) === '') {
            $errores['fechaCitaRepro'] = "Debe seleccionar una fecha";
        } else if ($fechaAgendada <= $fechaActual) {
            $errores['fechaCitaRepro'] = "La fecha debe ser después de la actual";
        }

        if (!empty($errores)) {
            return response()->json([
                "status" => "errores",
                "errores" => $errores
            ]);
            exit;
        }

        try {
            $hc = $request->hcRep;
            $cedulaPa = $request->nacPaReg.'-'.$request->cedulaPaReg;

            $persona = Persona::whereHas('paciente', function ($query) use ($hc) {
                $query->where('hc', $hc);
            })
            ->first();

            if ($persona) {
                
                $pacienteId = $persona->paciente->paciente_id;
            }

            if (!empty($request->pacienteNombreRep2)) {
                $nombres = $request->pacienteNombreRep1." ".$request->pacienteNombreRep2;
            } else {
                $nombres = $request->pacienteNombreRep1;
            }

            if (!empty($request->pacienteApellidoRep2)) {
                $apellidos = $request->pacienteApellidoRep1." ".$request->pacienteApellidoRep2;
            } else {
                $apellidos = $request->pacienteApellidoRep1;
            }

            if ($persona->update([
                'nombres' => $nombres,
                'apellidos' => $apellidos,
                'cedula' => $cedulaPa
            ])) {
                $consulta = Consulta::where('paciente_id', $pacienteId)->first();
                $consultaId = $consulta->consulta_id;
            }

            if ($consulta->update([
                'fecha_hora' => $request->fechaCitaRep.' '.$request->fechaHoraRep.':00'])) {
                $cita = Cita::where('consulta_id', $consultaId);
            }

            if (!empty($request->represNombreRep2)) {
                $nombresR = $request->represNombreRep1." ".$request->represNombreRep2;
            } else {
                $nombresR = $request->represNombreRep1;
            }

            if (!empty($request->represApellidoRep2)) {
                $apellidosR = $request->represApellidoRep1." ".$request->represApellidoRep2;
            } else {
                $apellidosR = $request->represApellidoRep1;
            }

            if ($cita->update([
                'nombres_paciente' => $nombres,
                'apellidos_paciente' => $apellidos,
                'nombres_representante' => $nombresR,
                'apellidos_representante' => $apellidosR,
                'fecha_hora' => $request->fechaCitaRep.' '.$request->fechaHoraRep.':00'])) {

                $usuario = $request->usuCitaRep;

                // Guardar para auditar
                $aud = new Auditoria;
                $aud->descripcion = 'Reprogramo una cita a '.$cita->nombres_paciente.' '.$cita->apellidos_paciente;
                $aud->modulo = 'Citas';
                $aud->id_usuario = $usuario;
                $aud->accion = "Actualizacion";

                if ($aud->save()) {
                    return response()->json(['status' => 'exito', 'mensaje' => 'Cita reprogramada con exito']);
                }

            } else {
                return response()->json(['status' => 'error', 'mensaje' => 'No se ha podido reprogramar la cita']);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error', 
                'mensaje' => 'Error de servidor o base de datos: '. $e->getMessage()
            ]);
        }
    }

    public function buscarPa(Request $request)
    {
        try {
            DB::beginTransaction();

            $errores = [];

            if ($request->naciPaReag === null || trim($request->naciPaReag) === '') {
                $errores['naciPaReag'] = "Complete esta informacion";
            }

            if ($request->cedulaPaReag === null || trim($request->cedulaPaReag) === '') {
            $errores['cedulaPaReag'] = "Complete esta informacion";
            } elseif (!ctype_digit($request->cedulaPaReag)) {
                $errores['cedulaPaReag'] = "La cédula debe contener solo números";
            } elseif (strlen($request->cedulaPaReag) < 7 || strlen($request->cedulaPaReag) > 8) {
                $errores['cedulaPaReag'] = "La cédula debe tener entre 7 y 8 dígitos";
            }

            if (!empty($errores)) {
                return response()->json([
                    "status" => "errores",
                    "errores" => $errores,
                    "mensaje" => "Complete la informacion correctamente"
                ]);
                exit;
            } else {

                $cedula = $request->naciPaReag.'-'.$request->cedulaPaReag;

                $paciente = Paciente::with(['persona', 'ultimaConsulta'])
                    ->whereHas('persona', function ($query) use ($cedula) {
                        $query->where('cedula', $cedula);
                    })
                    ->first();

                $pacienteAlta = $paciente?->ultimaConsulta?->status === 2;

                if (!$pacienteAlta) {
                    return response()->json([
                        'status' => 'error',
                        'mensaje' => 'Este paciente tiene consultas sin completar'
                    ]);
                }


                if ($paciente) {
                    DB::commit();

                    return response()->json([
                        'status' => 'encontrado',
                        'paciente' => $paciente
                    ]);
                } else {
                    return response()->json([
                        'status' => 'error',
                        'mensaje' => 'El paciente no se encuentra registrado en el sistema, agende su cita desde una fecha en el calendario'
                    ]);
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

    public function reagendar(Request $request)
    {
        $errores = [];

        if (empty($request->pacienteNombreReag1)) {
            $errores['pacienteNombreReag1'] = "Solo debe ingresar el primer nombre";
        }

        if (empty($request->pacienteApellidoReag1)) {
            $errores['pacienteApellidoReag1'] = "Solo debe ingresar el primer apellido";
        }

        if (empty($request->represNombreReag1)) {
            $errores['represNombreReag1'] = "Solo debe ingresar el primer nombre";
        }

        if (empty($request->represApellidoReag1)) {
            $errores['represApellidoReag1'] = "Solo debe ingresar el primer apellido";
        }

        if (empty($request->hcReag)) {
            $errores['hcReag'] = "Debe ingresar el Nº de historia clinica del nuevo paciente";
        }

        if (empty($request->fechaHoraReag)) {
            $errores['fechaHoraReag'] = "Debe ingresar la hora para la cita";
        }

        if (empty($request->nacPaReag)) {
            $errores['nacPaReag'] = "Complete esta informacion";
        }

        if ($request->cedPaReag === null || trim($request->cedPaReag) === '') {
            $errores['cedPaReag'] = "Complete esta informacion";
        } elseif (!ctype_digit($request->cedPaReag)) {
            $errores['cedPaReag'] = "La cédula debe contener solo números";
        } elseif (strlen($request->cedPaReag) < 7 || strlen($request->cedPaReag) > 8) {
            $errores['cedPaReag'] = "La cédula debe tener entre 7 y 8 dígitos";
        }

        $hcExistente = Paciente::where('hc', $request->hcReag)->exists();

        if ($hcExistente) {
            $errores['hcReag'] = "Nº de historia clinica no disponible";
        }

        $fechaActual = new \DateTime();

        $fechaAgendada = new \DateTime($request->fechaCitaReag);

        if ($request->fechaCitaReag === null || trim($request->fechaCitaReag) === '') {
            $errores['fechaCitaReag'] = "Debe seleccionar una fecha";
        }
        else if ($fechaAgendada <= $fechaActual) {
            $errores['fechaCitaReag'] = "La fecha debe ser después de la actual";
        }

        if (!empty($errores)) {
            return response()->json([
                "status" => "errores",
                "errores" => $errores
            ]);
            exit;
        }

        try {
            $hc = $request->hcReag;
            $paciente = $request->paCitaReag;

            if (!empty($request->pacienteNombreReag2)) {
                $nombres = $request->pacienteNombreReag1." ".$request->pacienteNombreReag2;
            } else {
                $nombres = $request->pacienteNombreReag1;
            }

            if (!empty($request->pacienteApellidoReag2)) {
                $apellidos = $request->pacienteApellidoReag1." ".$request->pacienteApellidoReag2;
            } else {
                $apellidos = $request->pacienteApellidoReag1;
            }


            

            $consulta = new Consulta();
            $consulta->paciente_id = $paciente;
            $consulta->status = 0;
            $consulta->tipo = 1;
            
            if ($consulta->save()) {
                $cita = new Cita();

                if (!empty($request->pacienteNombreReag2)) {
                    $cita->nombres_paciente = $request->pacienteNombreReag1." ".$request->pacienteNombreReag2;
                } else {
                    $cita->nombres_paciente = $request->pacienteNombreReag1;
                }

                if (!empty($request->pacienteApellidoReag2)) {
                    $cita->apellidos_paciente = $request->pacienteApellidoReag1." ".$request->pacienteApellidoReag2;
                } else {
                    $cita->apellidos_paciente = $request->pacienteApellidoReag1;
                }

                if (!empty($request->represNombreReag2)) {
                    $cita->nombres_representante = $request->represNombreReag1." ".$request->represNombreReag2;
                } else {
                    $cita->nombres_representante = $request->represNombreReag1;
                }

                if (!empty($request->represApellidoReag2)) {
                    $cita->apellidos_representante = $request->represApellidoReag1." ".$request->represApellidoReag2;
                } else {
                    $cita->apellidos_representante = $request->represApellidoReag1;
                }

                $cita->numero_hc = $request->hcReag;
                $cita->fecha_hora = $request->fechaCitaReag.' '.$request->fechaHoraReag.':00';
                $cita->consulta_id = $consulta->consulta_id;

                if ($cita->save()) {

                    $usuario = $request->usuCitaReag;

                    // Guardar para auditar
                    $aud = new Auditoria;
                    $aud->descripcion = 'Agendo una cita para una Primera Consulta a '.$cita->nombres_paciente.' '.$cita->apellidos_paciente;
                    $aud->modulo = 'Citas';
                    $aud->id_usuario = $usuario;
                    $aud->accion = "Registro";

                    if ($aud->save()) {
                        return response()->json(['status' => 'exito', 'mensaje' => 'Cita agendada con exito']);
                    }
                    
                } else {
                    return response()->json(['status' => 'error', 'mensaje' => 'No se ha podido agendar la cita']);
                }
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error', 
                'mensaje' => 'Error de servidor o base de datos: '. $e->getMessage()
            ]);
        }
    }

    public function listarCitas(Request $request)
    {
        $citas = Cita::with('consulta')->get();
        
        return response()->json($citas);
    }

    public function exportarPdf()
    {
        $citas = $this->filasExportacion();
        $fechaEmision = Carbon::now();

        return Pdf::loadView('reportes.citas_pdf', [
            'citas' => $citas,
            'fecha_emision' => $fechaEmision->format('d/m/Y H:i'),
        ])->setPaper('a4', 'landscape')
            ->download('reporte_citas_' . $fechaEmision->format('Ymd_His') . '.pdf');
    }

    public function exportarExcel(CitaExcelExporter $exportador)
    {
        $citas = $this->filasExportacion();
        $fechaEmision = Carbon::now();
        $reporte = $exportador->generar($citas, $fechaEmision);
        $nombreArchivo = 'reporte_citas_' . $fechaEmision->format('Ymd_His') . '.xlsx';

        return response()->streamDownload(function () use ($reporte) {
            try {
                (new Xlsx($reporte))->save('php://output');
            } finally {
                $reporte->disconnectWorksheets();
            }
        }, $nombreArchivo, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function filasExportacion(): Collection
    {
        $citas = Cita::with('consulta.enfermedad')
            ->orderBy('fecha_hora')
            ->get();

        $conteosPorFecha = $citas->countBy(function (Cita $cita) {
            return $cita->fecha_hora
                ? Carbon::parse($cita->fecha_hora)->toDateString()
                : 'sin-fecha';
        });

        return $citas->map(function (Cita $cita) use ($conteosPorFecha) {
            $fecha = $cita->fecha_hora ? Carbon::parse($cita->fecha_hora) : null;
            $consulta = $cita->consulta;
            $consultaAsociada = $consulta
                ? 'Consulta #' . $consulta->consulta_id
                : 'Sin consulta asociada';

            if ($consulta?->enfermedad?->descripcion) {
                $consultaAsociada .= ' - ' . $consulta->enfermedad->descripcion;
            }

            return [
                'fecha_hora' => $fecha?->format('d/m/Y H:i') ?? 'Sin fecha',
                'numero_hc' => $cita->numero_hc ?? 'No registrado',
                'paciente' => trim(($cita->nombres_paciente ?? '') . ' ' . ($cita->apellidos_paciente ?? '')) ?: 'No registrado',
                'representante' => trim(($cita->nombres_representante ?? '') . ' ' . ($cita->apellidos_representante ?? '')) ?: 'No registrado',
                'consulta' => $consultaAsociada,
                'conteo_fecha' => $conteosPorFecha[$fecha?->toDateString() ?? 'sin-fecha'],
            ];
        });
    }


}
