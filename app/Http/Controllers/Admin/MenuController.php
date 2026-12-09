<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $rootMenus = Menu::whereNull('parent_id')
            ->with(['children' => function ($q) {
                $q->orderBy('order');
            }])
            ->orderBy('order')
            ->get();

        $allParents = Menu::whereNull('parent_id')->orderBy('name')->get();

        return view('admin.menu.index', compact('rootMenus', 'allParents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'url' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:menus,id',
            'icon' => 'nullable|string|max:50',
            'target' => 'required|in:_self,_blank',
            'type' => 'required|in:internal,external',
            'badge_category' => 'nullable|string|max:50',
            'is_active' => 'nullable|boolean',
        ]);

        $maxOrder = Menu::where('parent_id', $validated['parent_id'] ?? null)->max('order') ?? 0;
        $validated['order'] = $maxOrder + 1;
        $validated['is_active'] = $request->boolean('is_active', true);

        Menu::create($validated);

        return redirect()->route('admin.menus.index')->with('success', 'Menu baru berhasil ditambahkan.');
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'url' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:menus,id',
            'icon' => 'nullable|string|max:50',
            'target' => 'required|in:_self,_blank',
            'type' => 'required|in:internal,external',
            'badge_category' => 'nullable|string|max:50',
            'is_active' => 'nullable|boolean',
        ]);

        // Cegah menu menjadikan dirinya sendiri sebagai parent
        if (isset($validated['parent_id']) && $validated['parent_id'] == $menu->id) {
            $validated['parent_id'] = null;
        }

        $validated['is_active'] = $request->boolean('is_active', false);
        $menu->update($validated);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function toggle(Menu $menu)
    {
        $menu->update(['is_active' => !$menu->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $menu->is_active,
            'message' => 'Status menu berhasil diubah.',
        ]);
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil dihapus.');
    }

    public function reorder(Request $request)
    {
        $items = $request->input('items', []);

        foreach ($items as $item) {
            Menu::where('id', $item['id'])->update([
                'order' => $item['order'],
                'parent_id' => $item['parent_id'] ?? null,
            ]);
        }

        return response()->json(['success' => true]);
    }
}
