@extends('admin.layouts.admin')

@section('content')
<h2 style="margin-bottom: 24px;">Оплаченные билеты</h2>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>ФИО</th>
            <th>Телефон</th>
            <th>Сумма</th>
            <th>Статус</th>
            <th>Дата</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tickets as $ticket)
        <tr>
            <td>{{ $ticket->id }}</td>
            <td>{{ $ticket->full_name }}</td>
            <td>{{ $ticket->phone }}</td>
            <td>{{ $ticket->total_amount }} ₽</td>
            <td>
                <span class="badge {{ $ticket->status == 'paid' ? 'badge-success' : 'badge-warning' }}">
                    {{ $ticket->status }}
                </span>
            </td>
            <td>{{ $ticket->created_at->format('d.m.Y H:i') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection