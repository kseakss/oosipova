@extends('admin.layouts.admin')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <h2>Коньки для аренды</h2>
    <a href="{{ route('admin.skates.create') }}" class="btn btn-primary">+ Добавить коньки</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Бренд</th>
            <th>Модель</th>
            <th>Размеры</th>
            <th>Количество</th>
            <th>Статус</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        @foreach($skates as $skate)
        <tr>
            <td>{{ $skate->id }}</td>
            <td>{{ $skate->brand }}</td>
            <td>{{ $skate->model }}</td>
            <td>{{ is_array($skate->sizes) ? implode(', ', $skate->sizes) : $skate->sizes }}</td>
            <td>{{ $skate->quantity }}</td>
            <td>
                <span class="badge {{ $skate->is_active ? 'badge-success' : 'badge-warning' }}">
                    {{ $skate->is_active ? 'Активен' : 'Неактивен' }}
                </span>
            </td>
            <td>
                <a href="{{ route('admin.skates.edit', $skate) }}" style="color: #2c3e50; margin-right: 8px;">✏️</a>
                <form action="{{ route('admin.skates.destroy', $skate) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="color: #e53e3e; background: none; border: none; cursor: pointer;" onclick="return confirm('Удалить?')">🗑️</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection