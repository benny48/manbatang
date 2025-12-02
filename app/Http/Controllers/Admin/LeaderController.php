<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Leader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LeaderController extends Controller
{
    public function index()
    {
        $items = Leader::with('parent')   // kalau di model sudah ada relasi parent()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.leaders.index', [
            'items' => $items,
        ]);
    }

    public function create()
    {
        $leader  = new Leader();
        $parents = Leader::orderBy('sort_order')
            ->orderBy('position')
            ->orderBy('name')
            ->get();

        return view('admin.leaders.form', [
            'leader'  => $leader,
            'parents' => $parents,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'position'   => ['required', 'string', 'max:255'],
            'photo'      => ['nullable', 'image', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_visible' => ['nullable', 'boolean'],
            'parent_id'  => ['nullable', 'exists:leaders,id'],
        ]);

        $leader = new Leader();
        $leader->name       = $data['name'];
        $leader->position   = $data['position'];
        $leader->sort_order = $data['sort_order'] ?? 0;
        $leader->is_visible = $request->boolean('is_visible');
        $leader->parent_id  = $data['parent_id'] ?? null;

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('leaders', 'public');
            $leader->photo_path = $path;
        }

        $leader->save();

        return redirect()
            ->route('admin.leaders.index')
            ->with('success', 'Data pimpinan berhasil disimpan.');
    }

    public function edit(Leader $leader)
    {
        // jangan boleh pilih dirinya sendiri sebagai atasan
        $parents = Leader::where('id', '!=', $leader->id)
            ->orderBy('sort_order')
            ->orderBy('position')
            ->orderBy('name')
            ->get();

        return view('admin.leaders.form', [
            'leader'  => $leader,
            'parents' => $parents,
        ]);
    }

    public function update(Request $request, Leader $leader)
    {
        $data = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'position'   => ['required', 'string', 'max:255'],
            'photo'      => ['nullable', 'image', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_visible' => ['nullable', 'boolean'],
            'parent_id'  => ['nullable', 'exists:leaders,id'],
        ]);

        $leader->name       = $data['name'];
        $leader->position   = $data['position'];
        $leader->sort_order = $data['sort_order'] ?? 0;
        $leader->is_visible = $request->boolean('is_visible');

        // jaga-jaga: jangan izinkan parent_id = id sendiri
        if (!empty($data['parent_id']) && $data['parent_id'] == $leader->id) {
            $leader->parent_id = null;
        } else {
            $leader->parent_id = $data['parent_id'] ?? null;
        }

        if ($request->hasFile('photo')) {
            if ($leader->photo_path) {
                Storage::disk('public')->delete($leader->photo_path);
            }
            $path = $request->file('photo')->store('leaders', 'public');
            $leader->photo_path = $path;
        }

        $leader->save();

        return redirect()
            ->route('admin.leaders.index')
            ->with('success', 'Data pimpinan berhasil diperbarui.');
    }

    public function destroy(Leader $leader)
    {
        if ($leader->photo_path) {
            Storage::disk('public')->delete($leader->photo_path);
        }

        // optional: set parent_id anak-anaknya ke null biar tidak orphan ke id yang sudah hilang
        Leader::where('parent_id', $leader->id)->update(['parent_id' => null]);

        $leader->delete();

        return redirect()
            ->route('admin.leaders.index')
            ->with('success', 'Data pimpinan berhasil dihapus.');
    }
}
