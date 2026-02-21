<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каток</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #ffffff;
            color: #1a1a1a;
        }

        /* Простая шапка */
        .header {
            background: white;
            border-bottom: 1px solid #eaeef2;
            padding: 16px 24px;
        }

        .header-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 22px;
            font-weight: 500;
            color: #2c3e50;
            text-decoration: none;
        }

        .nav {
            display: flex;
            gap: 32px;
        }

        .nav a {
            text-decoration: none;
            color: #5a6b7c;
            font-size: 15px;
        }

        .nav a:hover {
            color: #2c3e50;
        }

        .btn {
            padding: 8px 20px;
            border-radius: 6px;
            border: 1px solid #d0d9e2;
            background: white;
            color: #2c3e50;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn:hover {
            background: #f5f7fa;
            border-color: #b5c0cc;
        }

        .btn-blue {
            background: #2c3e50;
            border-color: #2c3e50;
            color: white;
        }

        .btn-blue:hover {
            background: #1e2b37;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 48px 24px;
        }

        /* Простые карточки */
        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-top: 32px;
        }

        .card {
            background: white;
            border: 1px solid #eaeef2;
            border-radius: 12px;
            padding: 24px;
        }

        .card:hover {
            box-shadow: 0 8px 20px rgba(0,0,0,0.03);
        }

        .price {
            font-size: 28px;
            font-weight: 500;
            color: #2c3e50;
            margin: 16px 0;
        }

        .price small {
            font-size: 14px;
            color: #8a9bb0;
            font-weight: normal;
        }

        /* Формы */
        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            color: #4a5a6a;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #dce3ec;
            border-radius: 8px;
            font-size: 15px;
        }

        .form-control:focus {
            outline: none;
            border-color: #2c3e50;
        }

        .select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #dce3ec;
            border-radius: 8px;
            background: white;
            font-size: 15px;
        }

        h2 {
            font-size: 32px;
            font-weight: 500;
            color: #1a1a1a;
            margin-bottom: 16px;
        }

        .hero {
            background: #f8fafc;
            padding: 64px 0;
        }

        .hero-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 48px;
            align-items: center;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: 500;
            line-height: 1.2;
            margin-bottom: 20px;
            color: #1a1a1a;
        }

        .hero p {
            font-size: 18px;
            color: #5a6b7c;
            margin-bottom: 32px;
        }

        .hero-actions {
            display: flex;
            gap: 12px;
        }

        /* Модалки */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.3);
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal-content {
            background: white;
            padding: 32px;
            border-radius: 16px;
            max-width: 400px;
            width: 90%;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .modal-header h3 {
            font-size: 20px;
            font-weight: 500;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #8a9bb0;
        }

        @media (max-width: 768px) {
            .header-inner {
                flex-direction: column;
                gap: 12px;
            }
            
            .nav {
                gap: 16px;
            }
            
            .hero-inner {
                grid-template-columns: 1fr;
            }
            
            .grid {
                grid-template-columns: 1fr;
            }
            
            h2 {
                font-size: 28px;
            }
            
            .hero h1 {
                font-size: 36px;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-inner">
            <a href="/" class="logo">⛸️ Каток</a>
            
            <nav class="nav">
                <a href="#about">О нас</a>
                <a href="#prices">Цены</a>
                <a href="#skates">Коньки</a>
                <a href="#contacts">Контакты</a>
            </nav>
            
            <button class="btn btn-blue" onclick="openModal('ticket')">Купить билет</button>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- Модалка билет -->
    <div id="ticketModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Входной билет</h3>
                <button class="modal-close" onclick="closeModal('ticket')">×</button>
            </div>
            
            <p style="font-size: 24px; margin-bottom: 24px;">300 ₽</p>
            
            <form action="/book-ticket" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">ФИО</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Телефон</label>
                    <input type="tel" name="phone" class="form-control phone-mask" placeholder="+7 (___) ___-__-__" required>
                </div>
                
                <button type="submit" class="btn btn-blue" style="width: 100%;">Оплатить</button>
            </form>
        </div>
    </div>

    <!-- Модалка аренды -->
    <div id="rentalModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Аренда коньков</h3>
                <button class="modal-close" onclick="closeModal('rental')">×</button>
            </div>
            
            <p style="margin-bottom: 16px;">150 ₽/час</p>
            
            <form action="/book-rental" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">ФИО</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Телефон</label>
                    <input type="tel" name="phone" class="form-control phone-mask" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Часов</label>
                    <select name="hours" class="select">
                        <option value="1">1 час</option>
                        <option value="2">2 часа</option>
                        <option value="3">3 часа</option>
                        <option value="4">4 часа</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 8px;">
                        <input type="checkbox" name="need_skates" value="1" onchange="document.getElementById('skateFields').style.display = this.checked ? 'block' : 'none'">
                        <span style="font-size: 14px;">Нужны коньки</span>
                    </label>
                </div>
                
                <div id="skateFields" style="display: none;">
                    <div class="form-group">
                        <label class="form-label">Размер</label>
                        <input type="text" name="skate_size" class="form-control" placeholder="Например: 41">
                    </div>
                </div>
                
                <button type="submit" class="btn btn-blue" style="width: 100%;">Забронировать</button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const phoneInputs = document.querySelectorAll('.phone-mask');
            phoneInputs.forEach(input => {
                input.addEventListener('input', function(e) {
                    let x = e.target.value.replace(/\D/g, '').match(/(\d{0,1})(\d{0,3})(\d{0,3})(\d{0,2})(\d{0,2})/);
                    e.target.value = !x[2] ? '+7 ' : '+7 (' + x[2] + (x[3] ? ') ' + x[3] : '') + (x[4] ? '-' + x[4] : '') + (x[5] ? '-' + x[5] : '');
                });
            });
        });

        function openModal(type) {
            document.getElementById(type + 'Modal').style.display = 'flex';
        }

        function closeModal(type) {
            document.getElementById(type + 'Modal').style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>