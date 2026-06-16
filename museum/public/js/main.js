// Данные для демонстрации (заглушки)
const exhibitsData = [
    {
        id: 1,
        name: "Пистолет-пулемёт Шпагина (ППШ-41)",
        category: "weapon",
        categoryName: "Оружие и техника",
        year: "1941",
        shortDesc: "Легендарное оружие советской пехоты, символ Победы",
        imagePlaceholder: true
    },
    {
        id: 2,
        name: "Фронтовое письмо-треугольник",
        category: "documents",
        categoryName: "Документы и письма",
        year: "1943",
        shortDesc: "Письмо с фронта от старшего сержанта Иванова семье",
        imagePlaceholder: true
    },
    {
        id: 3,
        name: "Орден Славы III степени",
        category: "awards",
        categoryName: "Награды",
        year: "1944",
        shortDesc: "Награда за личное мужество на поле боя",
        imagePlaceholder: true
    },
    {
        id: 4,
        name: "Шинель солдатская",
        category: "uniform",
        categoryName: "Форма и снаряжение",
        year: "1942",
        shortDesc: "Шинель образца 1941 года, найдена поисковым отрядом",
        imagePlaceholder: true
    },
    {
        id: 5,
        name: "Танк Т-34",
        category: "weapon",
        categoryName: "Оружие и техника",
        year: "1943",
        shortDesc: "Легендарный средний танк, выпуск Сталинградского завода",
        imagePlaceholder: true
    },
    {
        id: 6,
        name: "Медаль «За отвагу»",
        category: "awards",
        categoryName: "Награды",
        year: "1943",
        shortDesc: "Одна из самых почетных солдатских медалей",
        imagePlaceholder: true
    }
];

const veteransData = [
    {
        id: 1,
        lastName: "Иванов",
        firstName: "Петр",
        patronymic: "Сидорович",
        rank: "Сержант",
        birthYear: "1923",
        deathYear: "1998",
        shortFeat: "Участвовал в обороне Сталинграда, форсировал Днепр",
        imagePlaceholder: true
    },
    {
        id: 2,
        lastName: "Кузнецова",
        firstName: "Анна",
        patronymic: "Васильевна",
        rank: "Медсестра",
        birthYear: "1925",
        deathYear: "2010",
        shortFeat: "Вынесла с поля боя 87 раненых бойцов",
        imagePlaceholder: true
    },
    {
        id: 3,
        lastName: "Смирнов",
        firstName: "Алексей",
        patronymic: "Николаевич",
        rank: "Лейтенант",
        birthYear: "1921",
        deathYear: "1945",
        shortFeat: "Погиб при взятии Берлина, закрыл собой амбразуру",
        imagePlaceholder: true
    }
];

// Функция для рендеринга карточек экспонатов
function renderExhibits(exhibits) {
    const container = document.getElementById('exhibitsList');
    const resultCount = document.getElementById('resultCount');
    
    if (!container) return;
    
    if (exhibits.length === 0) {
        container.innerHTML = '<div class="col-12 text-center py-5"><i class="fas fa-search fa-3x text-muted mb-3"></i><p>Экспонатов не найдено</p></div>';
        if (resultCount) resultCount.textContent = '0 экспонатов';
        return;
    }
    
    container.innerHTML = exhibits.map(exhibit => `
        <div class="col-md-6 col-lg-4">
            <div class="exhibit-card">
                <div class="exhibit-img-placeholder">
                    <i class="fas fa-camera fa-3x"></i>
                </div>
                <div class="exhibit-body">
                    <span class="badge-category">${exhibit.categoryName}</span>
                    <h5 class="mt-2">${exhibit.name}</h5>
                    <p class="text-muted small">${exhibit.year}</p>
                    <p class="small">${exhibit.shortDesc}</p>
                    <a href="exhibit-detail.html?id=${exhibit.id}" class="btn btn-sm btn-outline-gold">Подробнее →</a>
                </div>
            </div>
        </div>
    `).join('');
    
    if (resultCount) resultCount.textContent = `${exhibits.length} экспонатов`;
}

// Функция для рендеринга ветеранов
function renderVeterans(veterans) {
    const container = document.getElementById('veteransList');
    
    if (!container) return;
    
    if (veterans.length === 0) {
        container.innerHTML = '<div class="col-12 text-center py-5"><i class="fas fa-users fa-3x text-muted mb-3"></i><p>Ветеранов не найдено</p><a href="veteran-add.html" class="btn btn-gold">Добавить ветерана</a></div>';
        return;
    }
    
    container.innerHTML = veterans.map(veteran => `
        <div class="col-md-6 col-lg-4">
            <div class="veteran-card">
                <div class="veteran-img-placeholder">
                    <i class="fas fa-user-circle fa-4x"></i>
                </div>
                <div class="veteran-body">
                    <h5>${veteran.lastName} ${veteran.firstName} ${veteran.patronymic || ''}</h5>
                    <p class="text-muted small mb-1">${veteran.rank}</p>
                    <p class="small">${veteran.birthYear} — ${veteran.deathYear}</p>
                    <p class="small">${veteran.shortFeat.substring(0, 100)}...</p>
                    <button class="btn btn-sm btn-outline-gold veteran-detail" data-id="${veteran.id}">Подробнее</button>
                </div>
            </div>
        </div>
    `).join('');
}

// Фильтрация экспонатов
function filterExhibits() {
    const category = document.getElementById('categoryFilter')?.value || 'all';
    const searchTerm = document.getElementById('searchInput')?.value.toLowerCase() || '';
    
    let filtered = [...exhibitsData];
    
    if (category !== 'all') {
        filtered = filtered.filter(e => e.category === category);
    }
    
    if (searchTerm) {
        filtered = filtered.filter(e => e.name.toLowerCase().includes(searchTerm));
    }
    
    renderExhibits(filtered);
}

// Поиск ветеранов
function searchVeterans() {
    const searchTerm = document.getElementById('veteranSearch')?.value.toLowerCase() || '';
    
    let filtered = [...veteransData];
    
    if (searchTerm) {
        filtered = filtered.filter(v => 
            v.lastName.toLowerCase().includes(searchTerm) || 
            v.firstName.toLowerCase().includes(searchTerm)
        );
    }
    
    renderVeterans(filtered);
}

// Анимация счетчиков на главной
function animateCounters() {
    const counters = document.querySelectorAll('[data-count]');
    
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-count'));
        let current = 0;
        const increment = target / 50;
        const updateCounter = () => {
            current += increment;
            if (current < target) {
                counter.textContent = Math.floor(current);
                setTimeout(updateCounter, 30);
            } else {
                counter.textContent = target;
            }
        };
        updateCounter();
    });
}

// Обработка формы добавления ветерана
function initVeteranForm() {
    const form = document.getElementById('addVeteranForm');
    const messageDiv = document.getElementById('formMessage');
    
    if (!form) return;
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Валидация
        const lastName = document.getElementById('lastName')?.value;
        const firstName = document.getElementById('firstName')?.value;
        const featDesc = document.getElementById('featDesc')?.value;
        
        if (!lastName || !firstName || !featDesc) {
            showMessage('Пожалуйста, заполните обязательные поля (Фамилия, Имя, Описание подвига)', 'danger');
            return;
        }
        
        // Имитация отправки
        showMessage('Ваша запись принята! Она будет опубликована после проверки модератором.', 'success');
        form.reset();
        
        // Скрыть сообщение через 5 секунд
        setTimeout(() => {
            messageDiv.style.display = 'none';
        }, 5000);
    });
}

function showMessage(text, type) {
    const messageDiv = document.getElementById('formMessage');
    if (!messageDiv) return;
    
    messageDiv.className = `alert alert-${type} mt-3`;
    messageDiv.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>${text}`;
    messageDiv.style.display = 'block';
    
    // Прокрутка к сообщению
    messageDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

// Загрузка последних экспонатов на главную
function loadLatestExhibits() {
    const container = document.getElementById('latestExhibits');
    if (!container) return;
    
    const latest = exhibitsData.slice(0, 4);
    container.innerHTML = latest.map(exhibit => `
        <div class="col-md-3 col-sm-6">
            <div class="exhibit-card">
                <div class="exhibit-img-placeholder">
                    <i class="fas fa-camera fa-2x"></i>
                </div>
                <div class="exhibit-body">
                    <span class="badge-category">${exhibit.categoryName}</span>
                    <h6 class="mt-2">${exhibit.name}</h6>
                    <p class="small text-muted">${exhibit.year}</p>
                </div>
            </div>
        </div>
    `).join('');
}

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    // Загрузка экспонатов на страницу каталога
    if (document.getElementById('exhibitsList')) {
        renderExhibits(exhibitsData);
        
        const categoryFilter = document.getElementById('categoryFilter');
        const searchInput = document.getElementById('searchInput');
        const resetBtn = document.getElementById('resetFilters');
        
        if (categoryFilter) categoryFilter.addEventListener('change', filterExhibits);
        if (searchInput) searchInput.addEventListener('input', filterExhibits);
        if (resetBtn) {
            resetBtn.addEventListener('click', function() {
                if (categoryFilter) categoryFilter.value = 'all';
                if (searchInput) searchInput.value = '';
                filterExhibits();
            });
        }
    }
    
    // Загрузка ветеранов
    if (document.getElementById('veteransList')) {
        renderVeterans(veteransData);
        
        const searchBtn = document.getElementById('searchVeteranBtn');
        const searchInput = document.getElementById('veteranSearch');
        
        if (searchBtn) searchBtn.addEventListener('click', searchVeterans);
        if (searchInput) searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') searchVeterans();
        });
    }
    
    // Анимация счетчиков на главной
    if (document.querySelector('[data-count]')) {
        animateCounters();
    }
    
    // Загрузка последних экспонатов
    loadLatestExhibits();
    
    // Инициализация формы
    initVeteranForm();
    
    // Добавление класса для кастомной кнопки
    const style = document.createElement('style');
    style.textContent = `
        .btn-outline-gold {
            border: 1px solid var(--gold);
            color: var(--gold);
            background: transparent;
        }
        .btn-outline-gold:hover {
            background-color: var(--gold);
            color: #1a1a1a;
        }
    `;
    document.head.appendChild(style);
});