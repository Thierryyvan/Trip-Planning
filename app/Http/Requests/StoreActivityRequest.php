<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreActivityRequest extends FormRequest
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
            'day' => 'required|date',
            'duration_minutes' => 'nullable|integer',
            'price_per_person' => 'required|numeric|min:0',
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
                    $day = \Carbon\Carbon::parse($this->day);
                    $tripStart = \Carbon\Carbon::parse($trip->starts_at);
                    $tripEnd = \Carbon\Carbon::parse($trip->ends_at);

                    if ($day->lt($tripStart) || $day->gt($tripEnd)) {
                        $validator->errors()->add(
                            'day',
                            "L'activité doit être planifiée entre le {$trip->starts_at} et le {$trip->ends_at}."
                        );
                    }
                }
            }
        });
    }
}
