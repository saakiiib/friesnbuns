<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use DataTables;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    use Concerns\HandlesImageUpload;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $subscribers = NewsletterSubscriber::select(['id', 'email', 'status', 'created_at'])->orderBy('id', 'desc');

            return DataTables::of($subscribers)
                ->addIndexColumn()
                ->addColumn('status', fn ($row) => $this->statusSwitch($row, route('subscriber.toggleStatus'), '#subscriberTable'))
                ->addColumn('action', fn ($row) => $this->actionDropdown($row, route('subscriber.delete', $row->id), '#subscriberTable'))
                ->editColumn('created_at', fn ($row) => $row->created_at?->format('d M Y, h:i A'))
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        return spa('admin.subscriber.index');
    }

    public function edit($id)
    {
        return response()->json(NewsletterSubscriber::findOrFail($id));
    }

    public function update(Request $request)
    {
        $subscriber = NewsletterSubscriber::findOrFail($request->codeid);

        $validated = $request->validate([
            'email' => 'required|email|max:255|unique:newsletter_subscribers,email,' . $subscriber->id,
            'status' => 'nullable|in:0,1',
        ]);

        if ($subscriber->update($validated)) {
            return response()->json(['message' => 'Subscriber updated successfully!'], 200);
        }

        return response()->json(['message' => 'Failed to update subscriber.'], 500);
    }

    public function delete($id)
    {
        $subscriber = NewsletterSubscriber::find($id);
        if (! $subscriber) {
            return response()->json(['message' => 'Subscriber not found.'], 404);
        }
        $subscriber->delete();

        return response()->json(['message' => 'Subscriber deleted successfully.'], 200);
    }

    public function toggleStatus(Request $request)
    {
        $subscriber = NewsletterSubscriber::find($request->id);
        if (! $subscriber) {
            return response()->json(['message' => 'Subscriber not found'], 404);
        }
        $subscriber->status = $request->status;
        $subscriber->save();

        return response()->json(['message' => 'Subscriber status updated successfully'], 200);
    }
}
