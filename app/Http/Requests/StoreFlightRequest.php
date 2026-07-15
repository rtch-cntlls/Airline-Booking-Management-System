<?php

namespace App\Http\Requests;

use App\Models\Flight;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreFlightRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'flight_number'  => 'required|string|max:10|unique:flights,flight_number',
            'route_id'       => 'required|exists:routes,id',
            'airplane_id'    => 'required|exists:airplanes,id',
            'departure_time' => 'required|date|after:now',
            'arrival_time'   => 'required|date|after:departure_time',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->any()) {
                return;
            }

            $airplaneId = $this->input('airplane_id');
            $requestedDept = Carbon::parse($this->input('departure_time'));
            $requestedArr = Carbon::parse($this->input('arrival_time'));

            $turnaroundMinutes = 60;

            $bufferStart = $requestedDept->copy()->subMinutes($turnaroundMinutes);
            $bufferEnd = $requestedArr->copy()->addMinutes($turnaroundMinutes);

            $conflict = Flight::where('airplane_id', $airplaneId)
                ->where(function ($query) use ($bufferStart, $bufferEnd) {
                    $query->where('departure_time', '<', $bufferEnd)
                          ->where('arrival_time', '>', $bufferStart);
                })
                ->first();

            if ($conflict) {
                if ($conflict->departure_time < $requestedArr && $conflict->arrival_time > $requestedDept) {
                    $validator->errors()->add('airplane_id', sprintf(
                        "Airframe conflict: This aircraft is already assigned to active flight %s (%s to %s) during this time.",
                        strtoupper($conflict->flight_number),
                        $conflict->departure_time->format('H:i'),
                        $conflict->arrival_time->format('H:i')
                    ));
                } else {
                    $validator->errors()->add('departure_time', sprintf(
                        "Turnaround safety breach: Flight %s uses this asset until %s. Minimum required ground servicing window is %d minutes.",
                        strtoupper($conflict->flight_number),
                        $conflict->arrival_time->format('M d, H:i'),
                        $turnaroundMinutes
                    ));
                }
            }
        });
    }
}