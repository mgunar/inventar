<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Part;
use Illuminate\Http\Request;

class PartController extends Controller
{
    public function index(Request $request)
    {
        $query = Part::query();

        if ($request->has('car_id')) {
            $query->where('car_id', $request->car_id);
        }

        if ($request->has('search')) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('serialnumber', 'like', "%{$request->search}%");
        }

        return $query->with('car')->get();
    }

    public function store(Request $request)
    {
        $validator = Part::validate($request->all());
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $part = Part::create($request->all());
        return response()->json($part, 201);
    }

    public function show(Part $part)
    {
        return $part->load('car');
    }

    public function update(Request $request, Part $part)
    {
        $validator = Part::validate($request->all());
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $part->update($request->all());
        return response()->json($part);
    }

    public function destroy(Part $part)
    {
        $part->delete();
        return response()->json(null, 204);
    }
}
