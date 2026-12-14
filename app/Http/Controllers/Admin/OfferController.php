<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OfferController extends Controller
{
    use Concerns\HandlesImageUpload;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $offers = Offer::select(['id', 'title', 'valid_note', 'status', 'sort_order', 'image'])->orderBy('sort_order');

            return DataTables::of($offers)
                ->addIndexColumn()
                ->addColumn('image', fn ($row) => $row->image ? '<img src="' . e($row->image) . '" class="img-thumbnail" style="max-width: 80px;">' : '')
                ->addColumn('status', fn ($row) => $this->statusSwitch($row, route('offer.toggleStatus'), '#offerTable'))
                ->addColumn('action', fn ($row) => $this->actionDropdown($row, route('offer.delete', $row->id), '#offerTable'))
                ->rawColumns(['image', 'status', 'action'])
                ->make(true);
        }

        return spa('admin.offer.index');
    }

    private function validated(Request $request)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'valid_note' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['title'], Offer::class);
        $data['image'] = $this->resolveImage($request, null, 'offers');

        if (Offer::create($data)) {
            return response()->json(['message' => 'Offer created successfully!'], 200);
        }

        return response()->json(['message' => 'Server error while creating offer.'], 500);
    }

    public function edit($id)
    {
        return response()->json(Offer::findOrFail($id));
    }

    public function update(Request $request)
    {
        $data = $this->validated($request);
        $offer = Offer::findOrFail($request->codeid);
        $data['slug'] = $this->uniqueSlug($data['title'], Offer::class, $offer->id);
        $data['image'] = $this->resolveImage($request, $offer, 'offers');

        if ($offer->update($data)) {
            return response()->json(['message' => 'Offer updated successfully!'], 200);
        }

        return response()->json(['message' => 'Failed to update offer.'], 500);
    }

    public function delete($id)
    {
        $offer = Offer::find($id);
        if (! $offer) {
            return response()->json(['message' => 'Offer not found.'], 404);
        }
        if ($offer->image && str_starts_with($offer->image, '/uploads/') && file_exists(public_path($offer->image))) {
            @unlink(public_path($offer->image));
        }
        $offer->delete();

        return response()->json(['message' => 'Offer deleted successfully.'], 200);
    }

    public function toggleStatus(Request $request)
    {
        $offer = Offer::find($request->id);
        if (! $offer) {
            return response()->json(['message' => 'Offer not found'], 404);
        }
        $offer->status = $request->status;
        $offer->save();

        return response()->json(['message' => 'Offer status updated successfully'], 200);
    }
}
