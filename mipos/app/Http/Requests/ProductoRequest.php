<?php

namespace App\Http\Requests;

use App\Models\Producto;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $producto = $this->route('producto');
        $codigoInterno = Rule::unique('productos', 'codigo_interno');
        $codigoBarras = Rule::unique('productos', 'codigo_barras');

        if ($producto instanceof Producto) {
            $codigoInterno->ignore($producto);
            $codigoBarras->ignore($producto);
        }

        return [
            'nombre' => ['required', 'string', 'max:255'],
            'codigo_interno' => ['required', 'string', 'max:64', $codigoInterno],
            'codigo_barras' => ['nullable', 'string', 'max:64', $codigoBarras],
        ];
    }
}
