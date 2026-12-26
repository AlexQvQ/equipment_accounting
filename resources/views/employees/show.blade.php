@extends('layouts.app')

@section('content')
    <h1>{{ $employee->full_name }}</h1>

    <table class="table table-bordered">
        <tr><th>Должность</th><td>{{ $employee->position }}</td></tr>
        <tr><th>Отдел</th><td>{{ $employee->department ?? '—' }}</td></tr>
        <tr><th>Email</th><td>{{ $employee->email ?? '—' }}</td></tr>
    </table>

    <h2>Выданное оборудование</h2>
    <table class="table table-striped">
        <thead>
        <tr><th>Оборудование</th><th>Выдано</th><th>Возвращено</th></tr>
        </thead>
        <tbody>
        @forelse($employee->assignments as $assignment)
            <tr>
                <td>{{ $assignment->equipment->name }}</td>
                <td>{{ $assignment->issued_at }}</td>
                <td>{{ $assignment->returned_at ?? '—' }}</td>
            </tr>
        @empty
            <tr><td colspan="3">Нет записей</td></tr>
        @endforelse
        </tbody>
    </table>

    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Назад</a>
@endsection
