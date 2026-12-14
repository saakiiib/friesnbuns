<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LocationController extends Controller
{
    use Concerns\HandlesImageUpload;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $locations = Location::select(['id', 'name', 'city', 'phone', 'is_halal', 'status', 'sort_order'])->orderBy('sort_order');

            return DataTables::of($locations)
                ->addIndexColumn()
                ->addColumn('halal', fn ($row) => $row->is_halal ? '<span class="badge bg-success">Halal</span>' : '<span class="text-muted">—</span>')
                ->addColumn('status', fn ($row) => $this->statusSwitch($row, route('location.toggleStatus'), '#locationTable'))
                ->addColumn('action', fn ($row) => $this->actionDropdown($row, route('location.delete', $row->id), '#locationTable'))
                ->rawColumns(['halal', 'status', 'action'])
                ->make(true);
        }

        return spa('admin.location.index');
    }

    private function validated(Request $request, ?int $ignoreId = null)
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'postcode' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'opening_hours' => 'nullable|string',
            'map_url' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'is_halal' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name'], Location::class);
        $data['is_halal'] = $request->boolean('is_halal');
        $data['image'] = $this->resolveImage($request, null, 'locations');

        if (Location::create($data)) {
            return response()->json(['message' => 'Location created successfully!'], 200);
        }

        return response()->json(['message' => 'Server error while creating location.'], 500);
    }

    public function edit($id)
    {
        return response()->json(Location::findOrFail($id));
    }

    public function update(Request $request)
    {
        $data = $this->validated($request);
        $location = Location::findOrFail($request->codeid);
        $data['slug'] = $this->uniqueSlug($data['name'], Location::class, $location->id);
        $data['is_halal'] = $request->boolean('is_halal');
        $data['image'] = $this->resolveImage($request, $location, 'locations');

        if ($location->update($data)) {
            return response()->json(['message' => 'Location updated successfully!'], 200);
        }

        return response()->json(['message' => 'Failed to update location.'], 500);
    }

    public function delete($id)
    {
        $location = Location::find($id);
        if (! $location) {
            return response()->json(['message' => 'Location not found.'], 404);
        }
        if ($location->image && str_starts_with($location->image, '/uploads/') && file_exists(public_path($location->image))) {
            @unlink(public_path($location->image));
        }
        $location->delete();

        return response()->json(['message' => 'Location deleted successfully.'], 200);
    }

    public function toggleStatus(Request $request)
    {
        $location = Location::find($request->id);
        if (! $location) {
            return response()->json(['message' => 'Location not found'], 404);
        }
        $location->status = $request->status;
        $location->save();

        return response()->json(['message' => 'Location status updated successfully'], 200);
    }
}
