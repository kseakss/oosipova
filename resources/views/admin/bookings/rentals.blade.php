@extends('admin.layouts.admin')

@section('content')
<h2 style="margin-bottom: 24px;">Бронирования коньков</h2>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>ФИО</th>
            <th>Телефон</th>
            <th>Часы</th>
            <th>Коньки</th>
            <th>Размер</th>
            <th>Сумма</th>
            <th>Статус</th>
            <th>Дата</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rentals as $rental)
        <tr>
            <td>{{ $rental->id }}</td>
            <td>{{ $rental->full_name }}</td>
            <td>{{ $rental->phone }}</td>
            <td>{{ $rental->hours }} ч</td>
            <td>{{ $rental->skate ? $rental->skate->brand . ' ' . $rental->skate->model : 'Свои' }}</td>
            <td>{{ $rental->skate_size ?? '-' }}</td>
            <td>{{ $rental->total_amount }} ₽</td>
            <td>
                <span class="badge {{ $rental->status == 'paid' ? 'badge-success' : 'badge-warning' }}">
                    {{ $rental->status }}
                </span>
            </td>
            <td>{{ $rental->created_at->format('d.m.Y H:i') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection