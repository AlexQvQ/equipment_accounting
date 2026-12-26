@extends('layouts.app')

@section('content')
    <h1>Редактировать: {{ $employee->full_name }}</h1>

    <form action="{{ route('employees.update', $employee) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">ФИО</label>
            <input type="text" name="full_name" class="form-control" value="{{ old('full_name', $employee->full_name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Должность</label>
            <input type="text" name="position" class="form-control" value="{{ old('position', $employee->position) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Отдел</label>
            <input type="text" name="department" class="form-control" value="{{ old('department', $employee->department) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $employee->email) }}">
        </div>

        <button class="btn btn-success">Сохранить</button>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Назад</a>
    </form>
@endsection
