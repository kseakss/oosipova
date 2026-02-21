@extends('admin.layouts.admin')

@section('content')
<h2 style="margin-bottom: 24px;">Добавить коньки</h2>

<form method="POST" action="{{ route('admin.skates.store') }}">
    @csrf
    
    <div class="grid-2">
        <div class="form-group">
            <label class="form-label">Бренд</label>
            <input type="text" name="brand" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label class="form-label">Модель</label>
            <input type="text" name="model" class="form-control" required>
        </div>
    </div>
    
    <div class="form-group">
        <label class="form-label">Размеры (через запятую)</label>
        <input type="text" name="sizes" class="form-control" placeholder="36, 37, 38, 39, 40" required>
    </div>
    
    <div class="form-group">
        <label class="form-label">Количество пар</label>
        <input type="number" name="quantity" class="form-control" min="0" required>
    </div>
    
    <button type="submit" class="btn btn-primary">Сохранить</button>
    <a href="{{ route('admin.skates.index') }}" style="margin-left: 8px; color: #4a5568;">Отмена</a>
</form>
@endsection