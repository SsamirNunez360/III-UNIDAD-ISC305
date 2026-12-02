<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EstudianteController extends Controller
{
    public function index()
    {
        $estudiantes = Estudiante::orderBy('id')->get();
        return response()->json($estudiantes, 200);
    }

    public function show(int $id)
    {
        $estudiante = Estudiante::findOrFail($id);
        return response()->json($estudiante, 200);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'numero_cuenta' => ['required', 'regex:/^[0-9]{11}$/', 'unique:estudiantes,numero_cuenta'],
            'nombre' => ['required', 'string', 'max:100'],
            'carrera' => ['required', 'string', 'max:100'],
            'correo' => ['required', 'email', 'max:100', 'unique:estudiantes,correo'],
            'fecha_ingreso' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $estudiante = new Estudiante();
        $estudiante->numero_cuenta = $datos['numero_cuenta'];
        $estudiante->nombre = $datos['nombre'];
        $estudiante->carrera = $datos['carrera'];
        $estudiante->correo = $datos['correo'];
        $estudiante->fecha_ingreso = $datos['fecha_ingreso'];
        $estudiante->save();

        return response()->json($estudiante, 201);
    }

    public function update(Request $request, int $id)
    {
        $estudiante = Estudiante::findOrFail($id);

        $datos = $request->validate([
            'numero_cuenta' => [
                'required',
                'regex:/^[0-9]{11}$/',
                Rule::unique('estudiantes', 'numero_cuenta')->ignore($estudiante),
            ],
            'nombre' => ['required', 'string', 'max:100'],
            'carrera' => ['required', 'string', 'max:100'],
            'correo' => [
                'required',
                'email',
                'max:100',
                Rule::unique('estudiantes', 'correo')->ignore($estudiante),
            ],
            'fecha_ingreso' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $estudiante->numero_cuenta = $datos['numero_cuenta'];
        $estudiante->nombre = $datos['nombre'];
        $estudiante->carrera = $datos['carrera'];
        $estudiante->correo = $datos['correo'];
        $estudiante->fecha_ingreso = $datos['fecha_ingreso'];
        $estudiante->save();

        return response()->json($estudiante, 200);
    }

    public function destroy(int $id)
    {
        $estudiante = Estudiante::findOrFail($id);
        $estudiante->delete();

        return response()->noContent();
    }
}
