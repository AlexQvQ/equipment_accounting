@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Сотрудники</h1>
        <a href="{{ route('employees.create') }}" class="btn btn-primary">Добавить</a>
    </div>

    <table class="table table-striped table-bordered">
        <thead>
        <tr><th>#</th><th>ФИО</th><th>Должность</th><th>Отдел</th><th>Email</th><th></th></tr>
        </thead>
        <tbody>
        @forelse($employees as $employee)
            <tr>
                <td>{{ $employee->id }}</td>
                <td>{{ $employee->full_name }}</td>
                <td>{{ $employee->position }}</td>
                <td>{{ $employee->department ?? '—' }}</td>
                <td>{{ $employee->email ?? '—' }}</td>
                <td class="text-nowrap">
                    <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-info">Просмотр</a>
                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-warning">Изменить</a>
                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Удалить?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center">Нет данных</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $employees->links() }}
@endsection
