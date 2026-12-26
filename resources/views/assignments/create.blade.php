@extends('layouts.app')

@section('content')
    <h1>Выдать оборудование</h1>

    @if($equipments->isEmpty())
        <div class="alert alert-warning">Нет доступного оборудования для выдачи.</div>
    @endif

    <form action="{{ route('assignments.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Оборудование</label>
            <select name="equipment_id" class="form-select" required>
                <option value="">— выберите —</option>
                @foreach($equipments as $equipment)
                    <option value="{{ $equipment->id }}">{{ $equipment->name }} ({{ $equipment->serial_number }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Сотрудник</label>
            <select name="employee_id" class="form-select" required>
                <option value="">— выберите —</option>
                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}">{{ $employee->full_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Дата выдачи</label>
            <input type="date" name="issued_at" class="form-control" value="{{ old('issued_at', now()->toDateString()) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Примечание</label>
            <textarea name="note" class="form-control" rows="3">{{ old('note') }}</textarea>
        </div>

        <button class="btn btn-success">Выдать</button>
        <a href="{{ route('assignments.index') }}" class="btn btn-secondary">Назад</a>
    </form>
@endsection
