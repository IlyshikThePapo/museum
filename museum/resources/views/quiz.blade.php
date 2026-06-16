<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Тест — Знаете ли вы историю войны | Музей Победы</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        /* Дополнительные стили для теста */
        .quiz-hero {
            background: linear-gradient(135deg, #1a3a2b, #0a2218);
            padding: 60px 0;
            text-align: center;
            color: white;
            margin-bottom: 40px;
        }
        
        .quiz-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .quiz-header {
            background: linear-gradient(135deg, var(--gold), #b88a2e);
            padding: 30px;
            text-align: center;
            color: #1a1a1a;
        }
        
        .quiz-header h2 {
            margin-bottom: 10px;
        }
        
        .quiz-progress {
            padding: 20px 30px;
            background: #f8f9fa;
            border-bottom: 1px solid #eee;
        }
        
        .progress-bar-custom {
            height: 8px;
            background: var(--gold);
            border-radius: 4px;
            transition: width 0.3s ease;
        }
        
        .progress-text {
            display: flex;
            justify-content: space-between;
            margin-top: 8px;
            font-size: 14px;
            color: #666;
        }
        
        .quiz-question-area {
            padding: 30px;
        }
        
        .question-text {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 25px;
            line-height: 1.3;
        }
        
        .quiz-option {
            display: block;
            width: 100%;
            padding: 15px 20px;
            margin-bottom: 12px;
            background: #f5f5f0;
            border: 2px solid #e0e0d8;
            border-radius: 12px;
            text-align: left;
            font-size: 1rem;
            transition: all 0.2s;
            cursor: pointer;
        }
        
        .quiz-option:hover {
            background: #fff8e7;
            border-color: var(--gold);
            transform: translateX(5px);
        }
        
        .quiz-option.disabled {
            cursor: not-allowed;
            opacity: 0.7;
        }
        
        .quiz-option.correct {
            background: #d4edda;
            border-color: #28a745;
            color: #155724;
        }
        
        .quiz-option.wrong {
            background: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }
        
        .explanation-box {
            margin-top: 20px;
            padding: 15px;
            background: #e8f4fd;
            border-left: 4px solid var(--gold);
            border-radius: 8px;
            display: none;
        }
        
        .quiz-navigation {
            display: flex;
            justify-content: space-between;
            padding: 20px 30px 30px;
            border-top: 1px solid #eee;
        }
        
        .quiz-result {
            padding: 40px;
            text-align: center;
            display: none;
        }
        
        .score-circle {
            width: 180px;
            height: 180px;
            background: linear-gradient(135deg, var(--gold), #b88a2e);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 20px auto;
        }
        
        .score-number {
            font-size: 3.5rem;
            font-weight: bold;
            color: white;
        }
        
        .score-max {
            font-size: 1.2rem;
            color: rgba(255,255,255,0.8);
        }
        
        .result-message {
            font-size: 1.2rem;
            margin: 20px 0;
        }
        
        .share-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
        }
        
        .result-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 30px;
            font-size: 0.9rem;
            margin-top: 15px;
        }
        
        .badge-expert {
            background: linear-gradient(135deg, #ffd700, #ff8c00);
            color: #1a1a1a;
        }
        
        .badge-good {
            background: #28a745;
            color: white;
        }
        
        .badge-normal {
            background: #17a2b8;
            color: white;
        }
        
        .badge-bad {
            background: #6c757d;
            color: white;
        }
        
        @media (max-width: 768px) {
            .quiz-question-area {
                padding: 20px;
            }
            .question-text {
                font-size: 1.2rem;
            }
            .quiz-option {
                padding: 12px 15px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>

     <!-- Навигация -->
     <!-- Навигация -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fas fa-medal me-2"></i>
                <span>Музей Победы</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Главная</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('exhibits') }}">Экспонаты</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('immortal-regiment') }}">Бессмертный полк</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('news') }}">Новости</a></li>
                    
                    @guest
                        <!-- Гость не авторизован -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Личный кабинет</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('login') }}">Вход</a></li>
                                <li><a class="dropdown-item" href="{{ route('register') }}">Регистрация</a></li>
                            </ul>
                        </li>
                    @else
                        <!-- Авторизованный пользователь -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}">Личный кабинет</a></li>
                                <li><a class="dropdown-item" href="{{ url('veteran-add') }}">Добавить ветерана</a></li>
                                @if(Auth::user()->role === 'admin')
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ url('admin/dashboard') }}">Админ панель</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item" style="background: none; border: none; width: 100%; text-align: left;">
                                            Выйти
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Герой-секция теста -->
    <div class="quiz-hero">
        <div class="container">
            <h1 class="display-5 fw-bold"><i class="fas fa-star-of-life me-3"></i>Знаете ли вы историю войны?</h1>
            <p class="lead">Проверьте свои знания о Великой Отечественной войне 1941-1945 годов</p>
            <p class="small">10 вопросов · Результат с пояснениями · Поделитесь достижением</p>
        </div>
    </div>

    <div class="container mb-5">
        <div class="quiz-container">
            <!-- Приветственный экран -->
            <div id="startScreen">
                <div class="quiz-header">
                    <h2><i class="fas fa-pen-alt me-2"></i>Интеллектуальный тест</h2>
                    <p class="mb-0">Проверьте, насколько хорошо вы знаете героические страницы истории</p>
                </div>
                <div class="quiz-question-area text-center">
                    <i class="fas fa-medal fa-4x text-gold mb-4"></i>
                    <h3>Готовы проверить себя?</h3>
                    <p class="text-muted">В тесте 10 вопросов о ключевых событиях, битвах, героях и оружии Великой Отечественной войны.</p>
                    <p class="text-muted">После каждого ответа вы увидите пояснение, а в конце получите результат с оценкой.</p>
                    <button class="btn btn-gold btn-lg mt-3" onclick="startQuiz()">
                        <i class="fas fa-play me-2"></i>Начать тест
                    </button>
                </div>
            </div>

            <!-- Основное тело теста (скрыто изначально) -->
            <div id="quizBody" style="display: none;">
                <div class="quiz-progress">
                    <div class="progress-bar-custom" id="progressBar" style="width: 0%"></div>
                    <div class="progress-text">
                        <span><i class="fas fa-question-circle me-1"></i>Вопрос <span id="currentQuestionNum">1</span> из <span id="totalQuestions">10</span></span>
                        <span><i class="fas fa-star me-1"></i>Правильных: <span id="correctCount">0</span></span>
                    </div>
                </div>
                
                <div class="quiz-question-area">
                    <div class="question-text" id="questionText"></div>
                    <div id="optionsContainer"></div>
                    
                    <div class="explanation-box" id="explanationBox">
                        <i class="fas fa-info-circle me-2"></i>
                        <span id="explanationText"></span>
                    </div>
                </div>
                
                <div class="quiz-navigation">
                    <button class="btn btn-outline-secondary" id="prevBtn" onclick="prevQuestion()" disabled>
                        <i class="fas fa-arrow-left me-2"></i>Назад
                    </button>
                    <button class="btn btn-gold" id="nextBtn" onclick="nextQuestion()">
                        Далее<i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>

            <!-- Экран результатов (скрыт изначально) -->
            <div id="resultScreen" style="display: none;">
                <div class="quiz-result">
                    <i class="fas fa-star-of-life fa-4x text-gold mb-3"></i>
                    <h2>Ваш результат</h2>
                    
                    <div class="score-circle">
                        <div>
                            <span class="score-number" id="finalScore">0</span>
                            <span class="score-max">/10</span>
                        </div>
                    </div>
                    
                    <div class="result-message" id="resultMessage"></div>
                    <div class="result-badge" id="resultBadge"></div>
                    
                    <div class="share-buttons">
                        <button class="btn btn-outline-secondary" onclick="restartQuiz()">
                            <i class="fas fa-redo-alt me-2"></i>Пройти заново
                        </button>
                        <button class="btn btn-outline-secondary" onclick="shareResult()">
                            <i class="fas fa-share-alt me-2"></i>Поделиться
                        </button>
                    </div>
                    
                    <div class="mt-4">
                        <a href="exhibits.html" class="text-decoration-none">
                            <i class="fas fa-search me-1"></i>Узнать больше в нашем каталоге
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container text-center py-4">
            <small>&copy; 2024 Музей Победы. Все права защищены.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // ============================================
        // ВОПРОСЫ ДЛЯ ТЕСТА
        // ============================================
        const quizData = [
            {
                question: "Когда началась Великая Отечественная война?",
                options: ["22 июня 1941 года", "1 сентября 1939 года", "9 мая 1945 года", "23 августа 1942 года"],
                correct: 0,
                explanation: "22 июня 1941 года в 4 часа утра без объявления войны фашистская Германия напала на Советский Союз."
            },
            {
                question: "Сколько дней длилась блокада Ленинграда?",
                options: ["600 дней", "872 дня", "900 дней", "1418 дней"],
                correct: 1,
                explanation: "Блокада Ленинграда длилась 872 дня — с 8 сентября 1941 года по 27 января 1944 года."
            },
            {
                question: "Какое оружие советские солдаты ласково называли 'Катюша'?",
                options: ["Пистолет-пулемёт Шпагина", "Танк Т-34", "Реактивную установку залпового огня БМ-13", "Самолёт Ил-2"],
                correct: 2,
                explanation: "'Катюша' — неофициальное название реактивных установок залпового огня БМ-13, которое появилось во время войны."
            },
            {
                question: "Какое сражение стало коренным переломом в ходе Великой Отечественной войны?",
                options: ["Битва за Москву", "Сталинградская битва", "Курская битва", "Битва за Берлин"],
                correct: 1,
                explanation: "Сталинградская битва (17 июля 1942 — 2 февраля 1943) завершилась окружением и разгромом немецкой армии Паулюса."
            },
            {
                question: "Кто водрузил Знамя Победы над Рейхстагом?",
                options: ["Георгий Жуков и Константин Рокоссовский", "Михаил Егоров и Мелитон Кантария", "Александр Покрышкин и Иван Кожедуб", "Александр Матросов и Николай Гастелло"],
                correct: 1,
                explanation: "30 апреля 1945 года сержант Михаил Егоров и младший сержант Мелитон Кантария водрузили Знамя Победы над Рейхстагом."
            },
            {
                question: "Как назывался советский средний танк, признанный лучшим танком Второй мировой войны?",
                options: ["КВ-1", "ИС-2", "Т-34", "БТ-7"],
                correct: 2,
                explanation: "Танк Т-34 был принят на вооружение в 1940 году и считается лучшим средним танком Второй мировой войны."
            },
            {
                question: "Какой город первым принял на себя удар немецких войск 22 июня 1941 года?",
                options: ["Минск", "Киев", "Брест", "Смоленск"],
                correct: 2,
                explanation: "Брестская крепость первой приняла удар врага. Её героическая оборона длилась до 20 июля 1941 года."
            },
            {
                question: "Назовите самую массовую медаль Великой Отечественной войны?",
                options: ["Медаль 'За отвагу'", "Медаль 'За боевые заслуги'", "Медаль 'За оборону Москвы'", "Медаль 'За победу над Германией'"],
                correct: 3,
                explanation: "Медаль 'За победу над Германией в Великой Отечественной войне 1941-1945 гг.' была учреждена в 1945 году, ею награждено около 15 миллионов человек."
            },
            {
                question: "Кто из советских военачальников командовал Парадом Победы 24 июня 1945 года?",
                options: ["Георгий Жуков", "Константин Рокоссовский", "Иван Конев", "Александр Василевский"],
                correct: 0,
                explanation: "Парад Победы принимал Маршал Советского Союза Георгий Жуков, командовал парадом Маршал Константин Рокоссовский."
            },
            {
                question: "Как называлась операция советских войск по взятию Берлина?",
                options: ["'Багратион'", "'Уран'", "'Цитадель'", "'Берлинская наступательная операция'"],
                correct: 3,
                explanation: "Берлинская наступательная операция проходила с 16 апреля по 8 мая 1945 года и завершилась взятием столицы Германии."
            }
        ];

        // Переменные состояния
        let currentIndex = 0;
        let userAnswers = new Array(quizData.length).fill(null);
        let userAnswerStatus = new Array(quizData.length).fill(false);
        let answered = false;
        let totalQuestions = quizData.length;

        // DOM элементы
        let startScreen, quizBody, resultScreen;
        
        document.addEventListener('DOMContentLoaded', function() {
            startScreen = document.getElementById('startScreen');
            quizBody = document.getElementById('quizBody');
            resultScreen = document.getElementById('resultScreen');
            document.getElementById('totalQuestions').textContent = totalQuestions;
        });

        function startQuiz() {
            startScreen.style.display = 'none';
            quizBody.style.display = 'block';
            resultScreen.style.display = 'none';
            currentIndex = 0;
            userAnswers = new Array(quizData.length).fill(null);
            userAnswerStatus = new Array(quizData.length).fill(false);
            answered = false;
            updateUI();
            updateProgress();
            updateNavigationButtons();
        }

        function updateUI() {
            const q = quizData[currentIndex];
            document.getElementById('questionText').textContent = q.question;
            document.getElementById('currentQuestionNum').textContent = currentIndex + 1;
            
            const container = document.getElementById('optionsContainer');
            container.innerHTML = '';
            
            q.options.forEach((opt, idx) => {
                const btn = document.createElement('div');
                btn.className = 'quiz-option';
                if (userAnswers[currentIndex] !== null) {
                    btn.classList.add('disabled');
                    if (idx === q.correct) btn.classList.add('correct');
                    if (idx === userAnswers[currentIndex] && idx !== q.correct) btn.classList.add('wrong');
                }
                btn.innerHTML = `<span class="me-2">${String.fromCharCode(65+idx)}.</span> ${opt}`;
                btn.onclick = () => selectAnswer(idx);
                container.appendChild(btn);
            });
            
            const explanationBox = document.getElementById('explanationBox');
            if (userAnswers[currentIndex] !== null) {
                explanationBox.style.display = 'block';
                document.getElementById('explanationText').textContent = q.explanation;
            } else {
                explanationBox.style.display = 'none';
            }
        }

        function selectAnswer(selectedIdx) {
            if (userAnswers[currentIndex] !== null) return;
            
            const q = quizData[currentIndex];
            userAnswers[currentIndex] = selectedIdx;
            const isCorrect = (selectedIdx === q.correct);
            userAnswerStatus[currentIndex] = isCorrect;
            answered = true;
            
            updateCorrectCounter();
            updateUI();
            updateProgress();
        }

        function updateCorrectCounter() {
            const correctCount = userAnswers.filter((ans, idx) => ans !== null && ans === quizData[idx].correct).length;
            document.getElementById('correctCount').textContent = correctCount;
        }

        function updateProgress() {
            const answeredCount = userAnswers.filter(ans => ans !== null).length;
            const progressPercent = (answeredCount / totalQuestions) * 100;
            document.getElementById('progressBar').style.width = progressPercent + '%';
        }

        function updateNavigationButtons() {
            const prevBtn = document.getElementById('prevBtn');
            prevBtn.disabled = (currentIndex === 0);
        }

        function nextQuestion() {
            if (userAnswers[currentIndex] === null) {
                alert('Пожалуйста, выберите ответ, прежде чем продолжить');
                return;
            }
            
            if (currentIndex < totalQuestions - 1) {
                currentIndex++;
                answered = false;
                updateUI();
                updateNavigationButtons();
            } else {
                finishQuiz();
            }
        }

        function prevQuestion() {
            if (currentIndex > 0) {
                currentIndex--;
                answered = false;
                updateUI();
                updateNavigationButtons();
            }
        }

        function finishQuiz() {
            const correctCount = userAnswers.filter((ans, idx) => ans !== null && ans === quizData[idx].correct).length;
            const score = correctCount;
            
            quizBody.style.display = 'none';
            resultScreen.style.display = 'block';
            
            document.getElementById('finalScore').textContent = score;
            
            let message = '';
            let badgeClass = '';
            let badgeText = '';
            
            if (score >= 9) {
                message = 'Поздравляем! Вы настоящий знаток истории Великой Отечественной войны! Вы отлично знаете ключевые события, даты и героев.';
                badgeClass = 'badge-expert';
                badgeText = '🏅 Эксперт военной истории';
            } else if (score >= 7) {
                message = 'Хороший результат! Вы неплохо знаете историю. Рекомендуем посетить наш каталог, чтобы углубить знания о героических страницах войны.';
                badgeClass = 'badge-good';
                badgeText = '📚 Хорошие знания';
            } else if (score >= 5) {
                message = 'Неплохо, но есть над чем работать! Предлагаем вам ознакомиться с нашими экспонатами и статьями, чтобы узнать больше о Великой Отечественной войне.';
                badgeClass = 'badge-normal';
                badgeText = '📖 Нужно повторить';
            } else {
                message = 'К сожалению, вы набрали мало баллов. Но это отличный повод узнать больше! Посетите наш раздел экспонатов и Бессмертный полк.';
                badgeClass = 'badge-bad';
                badgeText = '🎓 Начать изучение истории';
            }
            
            document.getElementById('resultMessage').textContent = message;
            const badge = document.getElementById('resultBadge');
            badge.textContent = badgeText;
            badge.className = 'result-badge ' + badgeClass;
        }

        function restartQuiz() {
            startQuiz();
        }

        function shareResult() {
            const correctCount = userAnswers.filter((ans, idx) => ans !== null && ans === quizData[idx].correct).length;
            const shareText = `Я прошёл тест "Знаете ли вы историю войны?" и набрал ${correctCount}/10 баллов! Попробуйте свои силы на сайте Музея Победы!`;
            
            if (navigator.share) {
                navigator.share({
                    title: 'Мой результат в тесте Музея Победы',
                    text: shareText,
                    url: window.location.href
                }).catch(() => {
                    copyToClipboard(shareText);
                });
            } else {
                copyToClipboard(shareText);
            }
        }
        
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                alert('Текст скопирован! Поделитесь своим результатом в социальных сетях.');
            });
        }
    </script>
</body>
</html>