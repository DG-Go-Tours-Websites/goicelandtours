<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Generic list manager driven by config/admin_crud.php. */
class CrudController extends Controller
{
    private function def(string $kind): array
    {
        return config("admin_crud.{$kind}") ?? abort(404);
    }

    public function index(string $kind)
    {
        $def = $this->def($kind);
        $model = $def['model'];

        return view('admin.crud.index', ['kind' => $kind, 'def' => $def, 'rows' => $model::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function create(string $kind)
    {
        $def = $this->def($kind);

        return view('admin.crud.form', ['kind' => $kind, 'def' => $def, 'row' => new $def['model']]);
    }

    public function store(Request $request, string $kind)
    {
        $def = $this->def($kind);
        $def['model']::create($this->data($request, $def));

        return redirect()->route('admin.crud.index', $kind)->with('status', ucfirst($def['singular']).' created.');
    }

    public function edit(string $kind, int $id)
    {
        $def = $this->def($kind);

        return view('admin.crud.form', ['kind' => $kind, 'def' => $def, 'row' => $def['model']::findOrFail($id)]);
    }

    public function update(Request $request, string $kind, int $id)
    {
        $def = $this->def($kind);
        $row = $def['model']::findOrFail($id);
        $row->update($this->data($request, $def, $row->id));

        return redirect()->route('admin.crud.index', $kind)->with('status', ucfirst($def['singular']).' saved.');
    }

    public function destroy(string $kind, int $id)
    {
        $def = $this->def($kind);
        $row = $def['model']::findOrFail($id);
        if ($kind === 'tour-types' && $row->packages()->exists()) {
            return back()->withErrors(['delete' => 'This tour type still has packages. Move or delete them first.']);
        }
        $row->delete();

        return redirect()->route('admin.crud.index', $kind)->with('status', ucfirst($def['singular']).' deleted.');
    }

    private function data(Request $request, array $def, ?int $ignoreId = null): array
    {
        $rules = [];
        foreach ($def['fields'] as $name => [$label, $type, $rule]) {
            $rules[$name] = explode('|', $rule);
            if ($name === 'slug') {
                $rules[$name][] = Rule::unique((new $def['model'])->getTable(), 'slug')->ignore($ignoreId);
            }
        }
        $validated = $request->validate($rules);

        $data = [];
        foreach ($def['fields'] as $name => [$label, $type]) {
            $data[$name] = $type === 'checkbox' ? $request->boolean($name) : ($validated[$name] ?? null);
            if (is_string($data[$name])) {
                $data[$name] = strip_tags($data[$name]);
            }
            if ($name === 'sort_order') {
                $data[$name] = (int) $data[$name];
            }
        }

        return $data;
    }
}
