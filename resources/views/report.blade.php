@extends('layouts.app')

@section('content')
<div class="booking-container">
    <div class="booking-header">
        <h1 class="section-title">Подать заявление</h1>
        <p class="section-subtitle">Заполните форму ниже, чтобы подать заявление</p>
    </div>

    <div class="booking-card">
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        <form action="{{ route('store') }}" method="POST" class="booking-form">
            @csrf

            <!-- Название проблемы (Title) -->
            <div class="form-group">
                <label for="title">Название проблемы</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required
                    class="form-input @error('title') is-invalid @enderror">
                @error('title')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <!-- Категория проблемы (Category ID) -->
            <div class="form-group">
                <label for="category_id">Категория проблемы</label>
                <select name="category_id" id="category_id"
                    class="form-input @error('category_id') is-invalid @enderror" required>
                    <option value="">Выберите категорию</option>
                    @forelse ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id')==$category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @empty
                    <option value="">Категории не найдены</option>
                    @endforelse
                </select>
                @error('category_id')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <!-- Описание проблемы (Description) -->
            <div class="form-group">
                <label for="description">Описание проблемы / Комментарий</label>
                <textarea id="description" name="description" rows="4" required
                    class="form-input @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                @error('description')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <!-- Дата происшествия (Date Incident) -->
            <div class="form-group">
                <label for="date_incident">Дата происшествия</label>
                <input type="date" id="date_incident" name="date_incident"
                    value="{{ old('date_incident', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required
                    class="form-input @error('date_incident') is-invalid @enderror">
                @error('date_incident')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <!-- Способ связи (Contact Method) -->
            <div class="form-group">
                <label for="contact_method">Способ связи</label>
                <select name="contact_method" id="contact_method"
                    class="form-input @error('contact_method') is-invalid @enderror" required>
                    <option value="email" {{ old('contact_method')=='email' ? 'selected' : '' }}>Email</option>
                    <option value="sms" {{ old('contact_method')=='sms' ? 'selected' : '' }}>SMS</option>
                </select>
                @error('contact_method')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <!-- Значение для связи (Contact Value) -->
            <div class="form-group">
                <label for="contact_value">Контактные данные (Email или телефон)</label>
                <input type="text" id="contact_value" name="contact_value"
                    value="{{ old('contact_value', $user->email ?? '') }}" required
                    class="form-input @error('contact_value') is-invalid @enderror"
                    placeholder="example@mail.com или +7...">
                @error('contact_value')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Отправить заявление</button>
            </div>
        </form>
    </div>
</div>
@endsection
