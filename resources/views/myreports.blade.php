@extends('layouts.app')

@section('content')
<div class="booking-container">
    <div class="booking-header">
        <h1 class="section-title">Мои заявления</h1>
        <p class="section-subtitle">Список всех ваших ранее поданных заявлений и их текущий статус</p>
    </div>

    <div class="booking-card" style="padding: 0; overflow-x: auto;">
        @if($reports->isEmpty())
        <p style="padding: 20px; text-align: center; color: #666;">Вы еще не подавали заявлений.</p>
        @else
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background-color: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                    <th style="padding: 15px;">Дата</th>
                    <th style="padding: 15px;">Название</th>
                    <th style="padding: 15px;">Категория</th>
                    <th style="padding: 15px;">Статус</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reports as $report)
                <tr style="border-bottom: 1px solid #dee2e6;">
                    <!-- Дата происшествия -->
                    <td style="padding: 15px;">
                        {{ date('d.m.Y', strtotime($report->date_incident)) }}
                    </td>

                    <!-- Название -->
                    <td style="padding: 15px; font-weight: bold;">
                        {{ $report->title }}
                    </td>

                    <!-- Категория -->
                    <td style="padding: 15px;">
                        {{ $report->category_name }}
                    </td>

                    <!-- Статус с цветовой индикацией на русском языке -->
                    <td style="padding: 15px;">
                        @if($report->status == 'Новый' || $report->status == 'Новое')
                        <span
                            style="color: #fff; background-color: #007bff; padding: 5px 10px; border-radius: 4px; font-size: 0.85em;">Новое</span>
                        @elseif($report->status == 'Решено')
                        <span
                            style="color: #fff; background-color: #28a745; padding: 5px 10px; border-radius: 4px; font-size: 0.85em;">Решено</span>
                        @elseif($report->status == 'Отклонено')
                        <span
                            style="color: #fff; background-color: #dc3545; padding: 5px 10px; border-radius: 4px; font-size: 0.85em;">Отклонено</span>
                        @else
                        <span
                            style="color: #fff; background-color: #6c757d; padding: 5px 10px; border-radius: 4px; font-size: 0.85em;">{{
                            $report->status }}</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection
