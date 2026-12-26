@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Оборудование</h1>
        <a href="{{ route('equipments.create') }}" class="btn btn-primary">Добавить</a>
    </div>

    <table class="table table-striped table-bordered">
        <thead>
        <tr>
            <th>#</th>
            <th>Название</th>
            <th>Серийный номер</th>
            <th>Категория</th>
            <th>Статус</th>
            <th>У сотрудника</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        @forelse($equipments as $equipment)
            <tr>
                <td>{{ $equipment->id }}</td>
                <td>{{ $equipment->name }}</td>
                <td>{{ $equipment->serial_number }}</td>
                <td>{{ $equipment->category }}</td>
                <td>
                    @php
                        $labels = [
                            'available' => 'Доступно',
                            'issued' => 'Выдано',
                            'repair' => 'В ремонте',
                            'written_off' => 'Списано',
                        ];
                    @endphp
                    <span class="badge bg-secondary">{{ $labels[$equipment->status] ?? $equipment->status }}</span>
                </td>
                <td>{{ $equipment->currentAssignment?->employee?->full_name ?? '—' }}</td>
                <td class="text-nowrap">
                    <a href="{{ route('equipments.show', $equipment) }}" class="btn btn-sm btn-info">Просмотр</a>
                    <a href="{{ route('equipments.edit', $equipment) }}" class="btn btn-sm btn-warning">Изменить</a>
                    <form action="{{ route('equipments.destroy', $equipment) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Удалить?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center">Нет данных</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $equipments->links() }}
@endsection
