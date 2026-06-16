@extends('layouts.app')

@section('content')
<style>
    /* Дополнительные стили для генератора писем */
    .hero {
        background: linear-gradient(135deg, #2c1810, #1a0f0a);
        padding: 50px 0;
        text-align: center;
        color: #f4e4c1;
    }

    .hero h1 {
        font-size: 2.5rem;
        margin-bottom: 10px;
    }

    .main-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .row {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
    }

    .col {
        flex: 1;
        min-width: 300px;
    }

    .form-card {
        background: white;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .form-card h3 {
        margin-bottom: 20px;
        color: #c9a03d;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-family: inherit;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 150px;
    }

    .btn {
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-gold {
        background: #c9a03d;
        color: #1a1a1a;
        width: 100%;
    }

    .btn-gold:hover {
        background: #b88a2e;
    }

    .button-group {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }

    .btn-secondary {
        background: #4a6a5a;
        color: white;
        flex: 1;
    }

    .btn-secondary:hover {
        background: #3a5a4a;
    }

    .example-buttons {
        margin-top: 15px;
        text-align: center;
    }

    .example-btn {
        background: #e9ecef;
        border: none;
        padding: 6px 15px;
        margin: 3px;
        border-radius: 20px;
        font-size: 12px;
        cursor: pointer;
    }

    .example-btn:hover {
        background: #c9a03d;
        color: white;
    }

    .preview-card {
        background: #2c1810;
        border-radius: 16px;
        padding: 25px;
        position: sticky;
        top: 100px;
    }

    .preview-title {
        color: #f4e4c1;
        text-align: center;
        margin-bottom: 15px;
        font-size: 18px;
    }

    .letter {
        background: #f4e4c1;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        position: relative;
        font-family: 'Courier New', monospace;
    }

    .stamp {
        position: absolute;
        top: 15px;
        right: 15px;
        background: #8b1a1a;
        color: #c9a03d;
        padding: 5px 12px;
        font-size: 10px;
        font-weight: bold;
        border-radius: 3px;
        transform: rotate(5deg);
    }

    .watermark {
        position: absolute;
        bottom: 10px;
        right: 15px;
        font-size: 8px;
        color: rgba(0, 0, 0, 0.15);
    }

    .letter-body {
        min-height: 280px;
        margin: 25px 0 20px 0;
        line-height: 1.6;
        font-size: 13px;
        color: #2c1810;
    }

    .letter-signature {
        text-align: right;
        margin-top: 20px;
        font-style: italic;
    }

    .letter-footer {
        font-size: 11px;
        color: #5a3a2a;
        margin-top: 10px;
    }

    @media (max-width: 768px) {
        .preview-card {
            position: static;
        }
        .hero h1 {
            font-size: 1.8rem;
        }
    }

    @media print {
        .navbar, .hero, .form-card, .button-group, .example-buttons, .footer {
            display: none !important;
        }
        .preview-card {
            background: none;
            padding: 0;
            position: static;
        }
        .letter {
            box-shadow: none;
            padding: 0;
        }
        .stamp, .watermark {
            display: none;
        }
    }
</style>

<div class="hero">
    <div class="container">
        <h1>✉ Письмо с фронта</h1>
        <p>Напишите письмо от имени солдата и сохраните его</p>
    </div>
</div>

<div class="main-container">
    <div class="row">
        <div class="col">
            <div class="form-card">
                <h3>Составьте письмо</h3>

                <div class="form-group">
                    <label>Имя солдата</label>
                    <input type="text" id="soldierName" value="Алексей Смирнов">
                </div>

                <div class="form-group">
                    <label>Кому адресовано</label>
                    <input type="text" id="recipient" value="Дорогая мама">
                </div>

                <div class="form-group">
                    <label>Текст письма</label>
                    <textarea id="letterText">Здравствуйте, мои родные!

Я жив и здоров. Не волнуйтесь за меня. Бьём фашистов с каждым днём всё сильнее.

Настроение боевое. Сослуживцы передают привет.

Ждите меня с Победой!</textarea>
                </div>

                <div class="form-group">
                    <label>Дата</label>
                    <input type="text" id="letterDate" value="15 мая 1943 года">
                </div>

                <div class="form-group">
                    <label>Место</label>
                    <input type="text" id="letterPlace" value="Действующая армия">
                </div>

                <button class="btn btn-gold" id="updateBtn">Обновить письмо</button>

                <div class="button-group">
                    <button class="btn btn-secondary" id="copyBtn">📋 Копировать текст</button>
                    <button class="btn btn-secondary" id="printBtn">🖨 Сохранить как PDF</button>
                </div>

                <div class="example-buttons">
                    <button class="example-btn" id="exHero">Подвиг</button>
                    <button class="example-btn" id="exLove">Любовное</button>
                    <button class="example-btn" id="exShort">Короткое</button>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="preview-card">
                <div class="preview-title">
                    📄 Ваше письмо
                </div>

                <div id="letterBox">
                    <div class="letter">
                        <div class="stamp">
                            ПОЛЕВАЯ ПОЧТА
                        </div>
                        <div class="letter-body">
                            <div id="showRecipient" class="fw-bold"></div>
                            <div id="showText"></div>
                        </div>
                        <div class="letter-signature" id="showSignature"></div>
                        <div class="letter-footer" id="showFooter"></div>
                        <div class="watermark">Музей Победы</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Получаем элементы
    const soldierName = document.getElementById('soldierName');
    const recipient = document.getElementById('recipient');
    const letterText = document.getElementById('letterText');
    const letterDate = document.getElementById('letterDate');
    const letterPlace = document.getElementById('letterPlace');

    const showRecipient = document.getElementById('showRecipient');
    const showText = document.getElementById('showText');
    const showSignature = document.getElementById('showSignature');
    const showFooter = document.getElementById('showFooter');

    function updateLetter() {
        let name = soldierName.value;
        let to = recipient.value;
        let text = letterText.value;
        let date = letterDate.value;
        let place = letterPlace.value;

        if (name === "") name = "Солдат";
        if (to === "") to = "Дорогие мои";
        if (text === "") text = "Я жив и здоров.";
        if (date === "") date = "1943 год";
        if (place === "") place = "С фронта";

        showRecipient.innerHTML = to + "!<br><br>";
        showText.innerHTML = text.replace(/\n/g, "<br>");
        showSignature.innerHTML = "Ваш " + name;
        showFooter.innerHTML = date + " · " + place;
    }

    function getPlainText() {
        let name = soldierName.value || "Солдат";
        let to = recipient.value || "Дорогие мои";
        let text = letterText.value || "Я жив и здоров.";
        let date = letterDate.value || "1943 год";
        let place = letterPlace.value || "С фронта";
        return to + "!\n\n" + text + "\n\nВаш " + name + "\n" + date + " · " + place;
    }

    document.getElementById('copyBtn').onclick = function() {
        const text = getPlainText();
        navigator.clipboard.writeText(text).then(() => {
            alert('✓ Текст письма скопирован в буфер обмена!');
        }).catch(() => {
            alert('Не удалось скопировать текст');
        });
    };

    document.getElementById('printBtn').onclick = function() {
        window.print();
    };

    document.getElementById('exHero').onclick = () => {
        soldierName.value = "Сергей Петров";
        recipient.value = "Дорогие мои родные";
        letterText.value = "Здравствуйте, мои близкие!\n\nЯ жив и здоров. Только что вернулся с передовой. Фашисты бегут! Мы их крепко побили. Наше командование говорит, что скоро Победа.\n\nБерегите себя. Ждите меня домой.";
        letterDate.value = "15 февраля 1944 года";
        letterPlace.value = "Полевая почта № 123";
        updateLetter();
    };

    document.getElementById('exLove').onclick = () => {
        soldierName.value = "Михаил Соколов";
        recipient.value = "Любимая Катюша";
        letterText.value = "Здравствуй, моя родная!\n\nКаждый день думаю о тебе. В окопах, после боя, глядя на звёзды. Твои письма согревают душу.\n\nОбещаю вернуться живым.\n\nЛюблю тебя очень сильно.";
        letterDate.value = "10 сентября 1943 года";
        letterPlace.value = "На передовой";
        updateLetter();
    };

    document.getElementById('exShort').onclick = () => {
        soldierName.value = "Василий Егоров";
        recipient.value = "Семье";
        letterText.value = "Я жив!\n\nВоюем.\n\nВерю в Победу.\n\nБерегите себя.\n\nСкоро будем вместе.\n\nПобеда будет за нами!";
        letterDate.value = "3 ноября 1943 года";
        letterPlace.value = "На позициях";
        updateLetter();
    };

    document.getElementById('updateBtn').onclick = updateLetter;

    soldierName.oninput = updateLetter;
    recipient.oninput = updateLetter;
    letterText.oninput = updateLetter;
    letterDate.oninput = updateLetter;
    letterPlace.oninput = updateLetter;

    updateLetter();
</script>
@endsection