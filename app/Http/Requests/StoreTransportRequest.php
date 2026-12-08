<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['admin', 'gestionnaire']);
    }

    public function rules(): array
    {
        $transport = $this->route('transport');
        $transportId = is_object($transport) ? $transport->id : $transport;
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'citerne_id'                  => [$isUpdate ? 'nullable' : 'required', 'exists:citernes,id'],
            'date'                        => ['required', 'date', 'before_or_equal:today'],
            'reference'                   => ['nullable', 'string', 'max:50', Rule::unique('transports', 'reference')->ignore($transportId)],
            'notes'                       => ['nullable', 'string', 'max:1000'],
            'allocations'                 => ['required', 'array', 'min:1'],
            'allocations.*.station_id'    => ['required', 'exists:stations,id'],
            'allocations.*.volume'        => ['required', 'integer', 'min:1'],
            'allocations.*.rate_snapshot' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'citerne_id.required'                    => 'Veuillez sélectionner une citerne.',
            'citerne_id.exists'                      => 'La citerne sélectionnée n\'existe pas.',
            'date.before_or_equal'                   => 'La date ne peut pas être dans le futur.',
            'allocations.required'                   => 'Au moins une allocation de station est requise.',
            'allocations.*.station_id.required'      => 'Chaque allocation doit avoir une station.',
            'allocations.*.station_id.exists'        => 'La station sélectionnée n\'existe pas.',
            'allocations.*.volume.required'          => 'Le volume est obligatoire.',
            'allocations.*.volume.min'               => 'Le volume doit être supérieur à zéro.',
            'allocations.*.rate_snapshot.required'   => 'Le taux est obligatoire.',
            'allocations.*.rate_snapshot.min'        => 'Le taux doit être supérieur à zéro.',
        ];
    }
}
