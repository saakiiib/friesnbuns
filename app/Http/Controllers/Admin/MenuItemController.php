<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MenuItemController extends Controller
{
    use Concerns\HandlesImageUpload;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $items = MenuItem::with('category')->select(['id', 'name', 'category_id', 'price', 'badge', 'is_featured', 'status', 'sort_order', 'image'])->orderBy('sort_order');

            return DataTables::of($items)
                ->addIndexColumn()
                ->addColumn('image', fn ($row) => $row->image ? '<img src="' . e($row->image) . '" class="img-thumbnail" style="max-width: 80px;">' : '')
                ->addColumn('category', fn ($row) => $row->category?->name ?? '<span class="text-muted">None</span>')
                ->addColumn('featured', fn ($row) => $row->is_featured ? '<span class="badge bg-warning text-dark">Featured</span>' : '<span class="text-muted">—</span>')
                ->addColumn('status', fn ($row) => $this->statusSwitch($row, route('menuItem.toggleStatus'), '#menuItemTable'))
                ->addColumn('action', fn ($row) => $this->actionDropdown($row, route('menuItem.delete', $row->id), '#menuItemTable'))
                ->rawColumns(['image', 'category', 'featured', 'status', 'action'])
                ->make(true);
        }

        $categories = Category::where('status', 1)->whereNull('parent_id')->orderBy('name')->get();

        return spa('admin.menu-item.index', compact('categories'));
    }

    private function validated(Request $request)
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'badge' => 'nullable|string|max:100',
            'allergens' => 'nullable|string|max:255',
            'is_featured' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name'], MenuItem::class);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['image'] = $this->resolveImage($request, null, 'menu-items');

        if (MenuItem::create($data)) {
            return response()->json(['message' => 'Menu item created successfully!'], 200);
        }

        return response()->json(['message' => 'Server error while creating menu item.'], 500);
    }

    public function edit($id)
    {
        return response()->json(MenuItem::findOrFail($id));
    }

    public function update(Request $request)
    {
        $data = $this->validated($request);
        $item = MenuItem::findOrFail($request->codeid);
        $data['slug'] = $this->uniqueSlug($data['name'], MenuItem::class, $item->id);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['image'] = $this->resolveImage($request, $item, 'menu-items');

        if ($item->update($data)) {
            return response()->json(['message' => 'Menu item updated successfully!'], 200);
        }

        return response()->json(['message' => 'Failed to update menu item.'], 500);
    }

    public function delete($id)
    {
        $item = MenuItem::find($id);
        if (! $item) {
            return response()->json(['message' => 'Menu item not found.'], 404);
        }
        if ($item->image && str_starts_with($item->image, '/uploads/') && file_exists(public_path($item->image))) {
            @unlink(public_path($item->image));
        }
        $item->delete();

        return response()->json(['message' => 'Menu item deleted successfully.'], 200);
    }

    public function toggleStatus(Request $request)
    {
        $item = MenuItem::find($request->id);
        if (! $item) {
            return response()->json(['message' => 'Menu item not found'], 404);
        }
        $item->status = $request->status;
        $item->save();

        return response()->json(['message' => 'Menu item status updated successfully'], 200);
    }
}
