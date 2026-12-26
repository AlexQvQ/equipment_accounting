@extends('layouts.app')

@section('content')
    <h1>Добавить оборудование</h1>

    <form action="{{ route('equipments.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Название</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Серийный номер</label>
            <input type="text" name="serial_number" class="form-control" value="{{ old('serial_number') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Категория</label>
            <input type="text" name="category" class="form-control" value="{{ old('category') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Статус</label>
            <select name="status" class="form-select">
                <option value="available">Доступно</option>
                <option value="repair">В ремонте</option>
                <option value="written_off">Списано</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Дата покупки</label>
            <input type="date" name="purchase_date" class="form-control" value="{{ old('purchase_date') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Цена</label>
            <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}">
        </div>

        <button class="btn btn-success">Сохранить</button>
        <a href="{{ route('equipments.index') }}" class="btn btn-secondary">Назад</a>
    </form>
@endsection
