<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index()
    {
        $equipments = Equipment::with('currentAssignment.employee')
            ->orderBy('name')
            ->paginate(10);

        return view('equipments.index', compact('equipments'));
    }

    public function create()
    {
        return view('equipments.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'serial_number' => 'required|string|unique:equipments,serial_number',
            'category' => 'required|string|max:100',
            'status' => 'required|in:available,issued,repair,written_off',
            'purchase_date' => 'nullable|date',
            'price' => 'nullable|numeric|min:0',
        ]);

        Equipment::create($data);

        return redirect()->route('equipments.index')->with('success', 'Оборудование добавлено');
    }

    public function show(Equipment $equipment)
    {
        $equipment->load('assignments.employee');

        return view('equipments.show', compact('equipment'));
    }

    public function edit(Equipment $equipment)
    {
        return view('equipments.edit', compact('equipment'));
    }

    public function update(Request $request, Equipment $equipment)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'serial_number' => 'required|string|unique:equipments,serial_number,' . $equipment->id,
            'category' => 'required|string|max:100',
            'status' => 'required|in:available,issued,repair,written_off',
            'purchase_date' => 'nullable|date',
            'price' => 'nullable|numeric|min:0',
        ]);

        $equipment->update($data);

        return redirect()->route('equipments.index')->with('success', 'Оборудование обновлено');
    }

    public function destroy(Equipment $equipment)
    {
        $equipment->delete();

        return redirect()->route('equipments.index')->with('success', 'Оборудование удалено');
    }
}
