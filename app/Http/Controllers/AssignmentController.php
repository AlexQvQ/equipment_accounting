<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Employee;
use App\Models\Equipment;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index()
    {
        $assignments = Assignment::with(['equipment', 'employee'])
            ->latest()
            ->paginate(10);

        return view('assignments.index', compact('assignments'));
    }

    public function create()
    {
        $equipments = Equipment::where('status', 'available')->orderBy('name')->get();
        $employees = Employee::orderBy('full_name')->get();

        return view('assignments.create', compact('equipments', 'employees'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'equipment_id' => 'required|exists:equipments,id',
            'employee_id' => 'required|exists:employees,id',
            'issued_at' => 'required|date',
            'note' => 'nullable|string',
        ]);

        $equipment = Equipment::findOrFail($data['equipment_id']);

        if ($equipment->status !== 'available') {
            return back()->withErrors('Оборудование недоступно для выдачи');
        }

        Assignment::create($data);
        $equipment->update(['status' => 'issued']);

        return redirect()->route('assignments.index')->with('success', 'Оборудование выдано');
    }

    public function show(Assignment $assignment)
    {
        return view('assignments.show', compact('assignment'));
    }

    public function returnEquipment(Assignment $assignment)
    {
        if ($assignment->returned_at) {
            return back()->withErrors('Оборудование уже возвращено');
        }

        $assignment->update(['returned_at' => now()]);
        $assignment->equipment->update(['status' => 'available']);

        return redirect()->route('assignments.index')->with('success', 'Оборудование возвращено');
    }

    public function destroy(Assignment $assignment)
    {
        if ($assignment->isActive()) {
            $assignment->equipment->update(['status' => 'available']);
        }

        $assignment->delete();

        return redirect()->route('assignments.index')->with('success', 'Запись удалена');
    }
}
