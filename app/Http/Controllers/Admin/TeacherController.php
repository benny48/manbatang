<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $items = Teacher::orderBy('sort_order')->orderBy('name')->paginate(20);

        return view('admin.teachers.index', [
            'items' => $items,
        ]);
    }

    public function create()
    {
        $teacher = new Teacher();

        return view('admin.teachers.form', [
            'teacher' => $teacher,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'nip'        => ['nullable', 'string', 'max:100'],
            'subject'    => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_visible' => ['nullable', 'boolean'],
        ]);

        $teacher = new Teacher($data);
        $teacher->sort_order = $data['sort_order'] ?? 0;
        $teacher->is_visible = $request->boolean('is_visible');
        $teacher->save();

        return redirect()
            ->route('admin.teachers.index')
            ->with('success', 'Data guru berhasil disimpan.');
    }

    public function edit(Teacher $teacher)
    {
        return view('admin.teachers.form', [
            'teacher' => $teacher,
        ]);
    }

    public function update(Request $request, Teacher $teacher)
    {
        $data = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'nip'        => ['nullable', 'string', 'max:100'],
            'subject'    => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_visible' => ['nullable', 'boolean'],
        ]);

        $teacher->fill($data);
        $teacher->sort_order = $data['sort_order'] ?? 0;
        $teacher->is_visible = $request->boolean('is_visible');
        $teacher->save();

        return redirect()
            ->route('admin.teachers.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();

        return redirect()
            ->route('admin.teachers.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }
}
