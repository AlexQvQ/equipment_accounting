@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Выдачи оборудования</h1>
        <a href="{{ route('assignments.create') }}" class="btn btn-primary">Выдать оборудование</a>
    </div>

    <table class="table table-striped table-bordered">
        <thead>
        <tr><th>#</th><th>Оборудование</th><th>Сотрудник</th><th>Выдано</th><th>Возвращено</th><th></th></tr>
        </thead>
        <tbody>
        @forelse($assignments as $assignment)
            <tr>
                <td>{{ $assignment->id }}</td>
                <td>{{ $assignment->equipment->name }}</td>
                <td>{{ $assignment->employee->full_name }}</td>
                <td>{{ $assignment->issued_at }}</td>
                <td>{{ $assignment->returned_at ?? '—' }}</td>
                <td class="text-nowrap">
                    @if(!$assignment->returned_at)
                        <form action="{{ route('assignments.return', $assignment) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-success">Вернуть</button>
                        </form>
                    @endif
                    <form action="{{ route('assignments.destroy', $assignment) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Удалить запись?')">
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

    {{ $assignments->links() }}
@endsection
