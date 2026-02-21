@extends('layouts.app')

@section('content')
    <!-- Герой -->
    <div class="hero">
        <div class="hero-inner">
            <div>
                <h1>Ледовый каток в центре города</h1>
                <p>Профессиональный лёд, удобные раздевалки и тёплая атмосфера</p>
                <div class="hero-actions">
                    <button class="btn btn-blue" onclick="openModal('ticket')">Купить билет</button>
                    <button class="btn" onclick="openModal('rental')">Аренда коньков</button>
                </div>
            </div>
            <div style="background: #f0f4f9; border-radius: 20px; height: 320px; display: flex; align-items: center; justify-content: center;">
                <span style="font-size: 120px;">⛸️ </span>
            </div>
        </div>
    </div>

    <!-- О нас -->
    <div class="container" id="about">
        <h2>О катке</h2>
        <div class="grid">
            <div class="card">
                <div style="font-size: 32px; margin-bottom: 12px;"></div>
                <h3 style="margin-bottom: 8px; font-weight: 500;">Идеальный лёд</h3>
                <p style="color: #5a6b7c;">Профессиональная заливка каждые 2 часа</p>
            </div>
            <div class="card">
                <div style="font-size: 32px; margin-bottom: 12px;"></div>
                <h3 style="margin-bottom: 8px; font-weight: 500;">Раздевалка</h3>
                <p style="color: #5a6b7c;">Тёплая, с индивидуальными шкафчиками</p>
            </div>
            <div class="card">
                <div style="font-size: 32px; margin-bottom: 12px;"></div>
                <h3 style="margin-bottom: 8px; font-weight: 500;">Кафе</h3>
                <p style="color: #5a6b7c;">Горячие напитки и выпечка</p>
            </div>
        </div>
    </div>

    <!-- Цены -->
    <div class="container" id="prices">
        <h2>Цены</h2>
        <div class="grid">
            <div class="card">
                <div style="font-size: 32px; margin-bottom: 12px;"></div>
                <h3 style="margin-bottom: 8px; font-weight: 500;">Входной билет</h3>
                <p style="color: #5a6b7c; margin-bottom: 16px;">Весь день</p>
                <div class="price">300 <small>₽</small></div>
                <button class="btn btn-blue" style="width: 100%;" onclick="openModal('ticket')">Купить</button>
            </div>
            
            <div class="card">
                <div style="font-size: 32px; margin-bottom: 12px;"></div>
                <h3 style="margin-bottom: 8px; font-weight: 500;">Аренда коньков</h3>
                <p style="color: #5a6b7c; margin-bottom: 16px;">В час</p>
                <div class="price">150 <small>₽/час</small></div>
                <button class="btn" style="width: 100%;" onclick="openModal('rental')">Выбрать</button>
            </div>
            
            <div class="card">
                <div style="font-size: 32px; margin-bottom: 12px;"></div>
                <h3 style="margin-bottom: 8px; font-weight: 500;">Тренер</h3>
                <p style="color: #5a6b7c; margin-bottom: 16px;">Индивидуально</p>
                <div class="price">1000 <small>₽</small></div>
                <button class="btn" style="width: 100%;">Запись</button>
            </div>
        </div>
    </div>

    <!-- Контакты -->
    <div class="container" id="contacts" style="border-top: 1px solid #eaeef2;">
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px; padding: 24px 0;">
            <div>
                <div style="font-weight: 500; margin-bottom: 8px;">Адрес</div>
                <div style="color: #5a6b7c;">ул. Ледовая, 1</div>
            </div>
            <div>
                <div style="font-weight: 500; margin-bottom: 8px;">Телефон</div>
                <div style="color: #5a6b7c;">+7 (999) 123-45-67</div>
            </div>
            <div>
                <div style="font-weight: 500; margin-bottom: 8px;">Часы</div>
                <div style="color: #5a6b7c;">10:00 — 22:00</div>
            </div>
        </div>
        
        <div style="padding: 24px 0 0; border-top: 1px solid #eaeef2; text-align: center; color: #8a9bb0; font-size: 14px;">
            Каток © 2026
        </div>
    </div>
@endsection