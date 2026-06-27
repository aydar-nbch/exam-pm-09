@extends('layouts.app')

@section('content')
<div class="booking-container" style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <div class="booking-header" style="text-align: center; margin-bottom: 30px;">
        <h1 class="section-title">Панель администратора</h1>
        <p class="section-subtitle font-tatar">Управление и модерация заявлений пользователей</p>
    </div>

    <!-- БЛОК ФИЛЬТРАЦИИ -->
    <div class="booking-card"
        style="margin-bottom: 25px; padding: 15px; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border-radius: 8px;">
        <form action="{{ route('admin.dashboard') }}" method="GET"
            style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
            <label for="status-filter" style="font-weight: bold; color: #333;">Фильтр по статусу:</label>
            <select name="status" id="status-filter" class="form-input"
                style="max-width: 200px; margin: 0; padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
                <option value="">Все статусы</option>
                <option value="Новое" {{ request('status')=='Новое' ? 'selected' : '' }}>Новое</option>
                <option value="Решено" {{ request('status')=='Решено' ? 'selected' : '' }}>Решено</option>
                <option value="Отклонено" {{ request('status')=='Отклонено' ? 'selected' : '' }}>Отклонено</option>
            </select>
            <button type="submit" class="btn btn-primary" style="margin: 0; padding: 8px 20px;">Применить</button>
            @if(request('status'))
            <a href="{{ route('admin.dashboard') }}"
                style="color: #6c757d; text-decoration: none; margin-left: 10px;">Сбросить</a>
            @endif
        </form>
    </div>

    <!-- КАРТОЧКИ ЗАЯВОК НА GRID -->
    @if($reports->isEmpty())
    <div class="booking-card" style="text-align: center; padding: 40px; color: #666;">
        <h3>Заявлений не найдено</h3>
    </div>
    @else
    <div
        style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; margin-bottom: 30px;">
        @foreach($reports as $report)
        <div class="booking-card"
            style="background: #fff; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); padding: 20px; display: flex; flex-direction: column; justify-content: space-between; border-top: 4px solid
                    @if($report->status == 'Решено') #28a745 @elseif($report->status == 'Отклонено') #dc3545 @else #007bff @endif;">

            <div>
                <!-- Шапка карточки (ID и Статус) -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                    <span style="font-size: 0.85em; color: #888; font-weight: bold;">ЗАЯВКА #{{ $report->id }}</span>

                    @if($report->status == 'Новое' || $report->status == 'Новый')
                    <span
                        style="color: #fff; background-color: #007bff; padding: 3px 8px; border-radius: 4px; font-size: 0.8em; font-weight: bold;">Новое</span>
                    @elseif($report->status == 'Решено')
                    <span
                        style="color: #fff; background-color: #28a745; padding: 3px 8px; border-radius: 4px; font-size: 0.8em; font-weight: bold;">Решено</span>
                    @elseif($report->status == 'Отклонено')
                    <span
                        style="color: #fff; background-color: #dc3545; padding: 3px 8px; border-radius: 4px; font-size: 0.8em; font-weight: bold;">Отклонено</span>
                    @else
                    <span
                        style="color: #fff; background-color: #6c757d; padding: 3px 8px; border-radius: 4px; font-size: 0.8em; font-weight: bold;">{{
                        $report->status }}</span>
                    @endif
                </div>

                <!-- Основная информация -->
                <h3 style="margin: 0 0 5px 0; font-size: 1.2em; color: #222;">{{ $report->title }}</h3>
                <span style="font-size: 0.85em; color: #6c757d; display: block; margin-bottom: 10px;">Категория:
                    <strong>{{ $report->category_name }}</strong></span>

                <p
                    style="font-size: 0.95em; color: #444; background: #f8f9fa; padding: 10px; border-radius: 5px; margin-bottom: 15px; min-height: 60px;">
                    {{ Str::limit($report->description, 120, '...') }}
                </p>

                <!-- Данные заявителя -->
                <div style="font-size: 0.9em; border-top: 1px dashed #eee; padding-top: 10px; margin-bottom: 15px;">
                    <div style="margin-bottom: 4px;">👤 <strong>{{ $report->user_name }}</strong></div>
                    <div>
                        📞
                        @if($report->contact == 'sms')
                        {{ $report->user_phone ?? 'Телефон не указан' }}
                        @elseif($report->contact == 'email')
                        {{ $report->user_email }}
                        @else
                        {{ $report->contact_value ?? 'Нет данных' }}
                        @endif
                        <span style="font-size: 0.8em; color: #888;">({{ $report->contact }})</span>
                    </div>
                </div>
            </div>

            <!-- Управление статусом -->
            <div style="background: #fafafa; padding: 10px; border-radius: 6px; border: 1px solid #eee;">
                <form action="{{ route('admin.reports.status', $report->id) }}" method="POST"
                    onsubmit="return confirm('Вы уверены, что хотите изменить статус этой заявки?')">
                    @csrf
                    @method('PATCH')
                    <div style="display: flex; gap: 5px;">
                        <select name="status"
                            style="flex-grow: 1; padding: 6px; border-radius: 4px; border: 1px solid #ccc; font-size: 0.9em; background: #fff;">
                            <option value="Новое" {{ $report->status == 'Новое' ? 'selected' : '' }}>Новое</option>
                            <option value="Решено" {{ $report->status == 'Решено' ? 'selected' : '' }}>Решено</option>
                            <option value="Отклонено" {{ $report->status == 'Отклонено' ? 'selected' : '' }}>Отклонено
                            </option>
                        </select>
                        <button type="submit" class="btn btn-primary"
                            style="margin: 0; padding: 6px 12px; font-size: 0.9em;">
                            Ок
                        </button>
                    </div>
                </form>
            </div>

        </div>
        @endforeach
    </div>
    @endif

    <!-- БЛОК ПАГИНАЦИИ -->
    @if(method_exists($reports, 'links'))
    <div style="margin-top: 20px; display: flex; justify-content: center;">
        {{ $reports->links() }}
    </div>
    @endif
</div>
@endsection
