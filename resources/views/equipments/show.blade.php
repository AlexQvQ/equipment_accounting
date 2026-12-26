@extends('layouts.app')

@section('content')
    <h1>{{ $equipment->name }}</h1>

    <table class="table table-bordered">
        <tr><th>Серийный номер</th><td>{{ $equipment->serial_number }}</td></tr>
        <tr><th>Категория</th><td>{{ $equipment->category }}</td></tr>
        <tr><th>Статус</th><td>{{ $equipment->status }}</td></tr>
        <tr><th>Дата покупки</th><td>{{ $equipment->purchase_date ?? '—' }}</td></tr>
        <tr><th>Цена</th><td>{{ $equipment->price ?? '—' }}</td></tr>
    </table>

    <h2>История выдач</h2>
    <table class="table table-striped">
        <thead>
        <tr><th>Сотрудник</th><th>Выдано</th><th>Возвращено</th><th>Примечание</th></tr>
        </thead>
        <tbody>
        @forelse($equipment->assignments as $assignment)
            <tr>
                <td>{{ $assignment->employee->full_name }}</td>
                <td>{{ $assignment->issued_at }}</td>
                <td>{{ $assignment->returned_at ?? '—' }}</td>
                <td>{{ $assignment->note ?? '—' }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Нет записей</td></tr>
        @endforelse
        </tbody>
    </table>

    <a href="{{ route('equipments.index') }}" class="btn btn-secondary">Назад</a>
@endsection
