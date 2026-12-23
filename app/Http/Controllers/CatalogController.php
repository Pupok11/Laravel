<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Service;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index()
    {
        return view('catalog', ['branches' => Branch::all(), 'services' => Service::all()]);
    }

    public function save(Request $request, string $type, ?int $id = null)
    {
        $item = $this->item($type, $id);
        $rules = $type === 'branches' ?
        ['address' => 'required|string|max:255', 'phone' => ['nullable', 'regex:/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/']] :
        ['price' => 'required|numeric|min:0|max:99999999.99|decimal:0,2', 'duration_minutes' => 'required|integer|min:0'];
        $item->fill($request->validate(['name' => 'required|string|max:100'] + $rules))->save();

        return back()->with('success', 'Запись сохранена');
    }

    public function delete(string $type, int $id)
    {
        $item = $this->item($type, $id);
        if ($item->applications()->exists()) {
            return back()->withErrors(['name' => 'Удаление невозможно. Есть связанные заявки.']);
        }
        $item->delete();

        return back();
    }

    private function item($type, $id)
    {
        $model = match ($type) {
            'branches' => new Branch,
            'services' => new Service,
            default => abort(404),
        };

        return $id === null ? $model : $model->findOrFail($id);
    }
}
