<?php

namespace App\Http\Requests;

use App\Models\Partida;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StorePartidaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'mandante_id' => ['required', 'exists:equipes,id'],
            'visitante_id' => ['required', 'exists:equipes,id'],
            'gols_mandante' => ['required', 'integer', 'min:0', 'max:99'],
            'gols_visitante' => ['required', 'integer', 'min:0', 'max:99'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($this->input('mandante_id') === $this->input('visitante_id')) {
                    $validator->errors()->add(
                        'equipes',
                        'Equipes iguais'
                    );
                }
            },

            function (Validator $validator) {
                $partidaDuplicada = Partida::query()
                    ->where('mandante_id', $this->input('mandante_id'))
                    ->where('visitante_id', $this->input('visitante_id'))
                    ->exists();

                if ($partidaDuplicada) {
                    $validator->errors()->add(
                        'equipes',
                        'Já existe uma partida com essa dupla!'
                    );
                }
            }
        ];
    }
}
