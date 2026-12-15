<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TestimonialController extends Controller
{
    use Concerns\HandlesImageUpload;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $testimonials = Testimonial::select(['id', 'name', 'location_name', 'quote', 'rating', 'status', 'sort_order'])->orderBy('sort_order');

            return DataTables::of($testimonials)
                ->addIndexColumn()
                ->editColumn('quote', fn ($row) => Str::limit($row->quote, 60))
                ->addColumn('status', fn ($row) => $this->statusSwitch($row, route('testimonial.toggleStatus'), '#testimonialTable'))
                ->addColumn('action', fn ($row) => $this->actionDropdown($row, route('testimonial.delete', $row->id), '#testimonialTable'))
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        return spa('admin.testimonial.index');
    }

    private function validated(Request $request)
    {
        return $request->validate([
            'name' => 'nullable|string|max:255',
            'location_name' => 'nullable|string|max:255',
            'quote' => 'required|string|max:1000',
            'rating' => 'nullable|integer|min:1|max:5',
            'sort_order' => 'nullable|integer|min:0',
        ]);
    }

    public function store(Request $request)
    {
        if (Testimonial::create($this->validated($request))) {
            return response()->json(['message' => 'Testimonial created successfully!'], 200);
        }

        return response()->json(['message' => 'Server error while creating testimonial.'], 500);
    }

    public function edit($id)
    {
        return response()->json(Testimonial::findOrFail($id));
    }

    public function update(Request $request)
    {
        $testimonial = Testimonial::findOrFail($request->codeid);

        if ($testimonial->update($this->validated($request))) {
            return response()->json(['message' => 'Testimonial updated successfully!'], 200);
        }

        return response()->json(['message' => 'Failed to update testimonial.'], 500);
    }

    public function delete($id)
    {
        $testimonial = Testimonial::find($id);
        if (! $testimonial) {
            return response()->json(['message' => 'Testimonial not found.'], 404);
        }
        $testimonial->delete();

        return response()->json(['message' => 'Testimonial deleted successfully.'], 200);
    }

    public function toggleStatus(Request $request)
    {
        $testimonial = Testimonial::find($request->id);
        if (! $testimonial) {
            return response()->json(['message' => 'Testimonial not found'], 404);
        }
        $testimonial->status = $request->status;
        $testimonial->save();

        return response()->json(['message' => 'Testimonial status updated successfully'], 200);
    }
}
