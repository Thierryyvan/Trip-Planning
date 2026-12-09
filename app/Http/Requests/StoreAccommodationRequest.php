<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAccommodationRequest extends FormRequest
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
            'title' => 'required',
            'nights' => 'required|integer',
            'price_per_night' => 'required|numeric',
            'capacity' => 'required|integer',
            'destination_id' => 'required|exists:destinations,id',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $destination = \App\Models\Destination::find($this->destination_id);

            if ($destination) {
                $trip = $destination->trip;

                if ($trip) {
                    if ($trip->people_count > $this->capacity) {
                        $validator->errors()->add(
                            'capacity',
                            "La capacité de l'hébergement est insuffisante pour {$trip->people_count} personnes."
                        );
                    }
                }
            }
        });
    }
}
