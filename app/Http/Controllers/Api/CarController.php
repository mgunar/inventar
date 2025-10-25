<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $query = Car::query();

        if ($request->has('search')) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('registration_number', 'like', "%{$request->search}%");
        }

        return $query->with('parts')->get();
    }

    public function store(Request $request)
    {
        $validator = Car::validate($request->all());
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $car = Car::create($request->all());
        return response()->json($car, 201);
    }

    public function show(Car $car)
    {
        return $car->load('parts');
    }

    public function update(Request $request, Car $car)
    {
        $validator = Car::validate($request->all());
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $car->update($request->all());
        return response()->json($car);
    }

    public function destroy(Car $car)
    {
        $car->delete();
        return response()->json(null, 204);
    }
}
