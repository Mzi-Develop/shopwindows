// Константы для расчета цены
const KRASNODAR_COORDS = { lat: 45.0355, lng: 38.9753 };
const BASE_COEFFICIENT = 1.0; // Коэффициент для Краснодара

// Кэш для хранения рассчитанных коэффициентов
const coefficientCache = {};

// Функция для расчета расстояния между двумя точками в км (формула гаверсинусов)
function calculateDistance(lat1, lon1, lat2, lon2) {
    const R = 6371; // Радиус Земли в км
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;
    const a = 
        Math.sin(dLat/2) * Math.sin(dLat/2) +
        Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * 
        Math.sin(dLon/2) * Math.sin(dLon/2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    return Math.round(R * c); // Округляем до целых км
}

// Функция для получения коэффициента цены в зависимости от расстояния
function getCoefficientByDistance(distance) {
    if (distance <= 50) return 1.0;      // 0-50 км: базовая цена
    if (distance <= 100) return 1.05;    // 51-100 км: +5%
    if (distance <= 200) return 1.10;    // 101-200 км: +10%
    if (distance <= 500) return 1.15;    // 201-500 км: +15%
    if (distance <= 1000) return 1.20;   // 501-1000 км: +20%
    if (distance <= 2000) return 1.30;   // 1001-2000 км: +30%
    return 1.40;                         // Более 2000 км: +40%
}

// Основная функция: получить коэффициент цены для текущего города
function getCurrentCityCoefficient() {
    try {
        const currentCityElement = document.getElementById('currentCity');
        if (!currentCityElement) {
            console.warn('Элемент currentCity не найден');
            return BASE_COEFFICIENT;
        }
        
        const cityName = currentCityElement.textContent.trim();
        
        // Проверяем кэш
        if (coefficientCache[cityName]) {
            return coefficientCache[cityName];
        }
        
        // Если город Краснодар - коэффициент 1.0
        if (cityName === 'Краснодар' || cityName === 'Krasnodar') {
            coefficientCache[cityName] = BASE_COEFFICIENT;
            return BASE_COEFFICIENT;
        }
        
        // Получаем координаты города
        let cityCoords = null;
        
        // Сначала ищем в cityCoordinates (глобальная переменная из cities.js)
        if (typeof cityCoordinates !== 'undefined' && cityCoordinates[cityName]) {
            cityCoords = cityCoordinates[cityName];
        }
        // Если не нашли, ищем в массиве russianCities
        else if (typeof russianCities !== 'undefined') {
            const city = russianCities.find(c => c.city === cityName);
            if (city && city.lat && city.lng) {
                cityCoords = { lat: city.lat, lng: city.lng };
            }
        }
        
        // Если координаты не найдены
        if (!cityCoords || !cityCoords.lat || !cityCoords.lng) {
            console.warn(`Координаты для города ${cityName} не найдены`);
            
            // Определяем примерный коэффициент по названию региона
            const regionCoefficient = estimateCoefficientByRegion(cityName);
            coefficientCache[cityName] = regionCoefficient;
            return regionCoefficient;
        }
        
        // Рассчитываем расстояние до Краснодара
        const distance = calculateDistance(
            KRASNODAR_COORDS.lat, KRASNODAR_COORDS.lng,
            cityCoords.lat, cityCoords.lng
        );
        
        // Получаем коэффициент на основе расстояния
        const coefficient = getCoefficientByDistance(distance);
        
        // Сохраняем в кэш
        coefficientCache[cityName] = coefficient;
        
        // Логируем для отладки
        console.log(`Город: ${cityName}, Расстояние до Краснодара: ${distance} км, Коэффициент: ${coefficient}`);
        
        return coefficient;
        
    } catch (error) {
        console.error('Ошибка при расчете коэффициента:', error);
        return BASE_COEFFICIENT;
    }
}

// Функция для оценки коэффициента по региону (если нет координат)
function estimateCoefficientByRegion(cityName) {
    const cityNameLower = cityName.toLowerCase();
    
    // Краснодарский край и близкие регионы
    if (cityNameLower.includes('краснодар') || 
        cityNameLower.includes('krasnodar') ||
        cityNameLower.includes('сочи') || cityNameLower.includes('sochi') ||
        cityNameLower.includes('анапа') || cityNameLower.includes('anapa') ||
        cityNameLower.includes('геленджик') || cityNameLower.includes('gelendzhik') ||
        cityNameLower.includes('новороссийск') || cityNameLower.includes('novorossiysk') ||
        cityNameLower.includes('туапсе') || cityNameLower.includes('tuapse') ||
        cityNameLower.includes('армавир') || cityNameLower.includes('armavir')) {
        return 1.05; // +5%
    }
    
    // Ростовская область и соседние
    if (cityNameLower.includes('ростов') || cityNameLower.includes('rostov') ||
        cityNameLower.includes('таганрог') || cityNameLower.includes('taganrog') ||
        cityNameLower.includes('шахты') || cityNameLower.includes('shakhty') ||
        cityNameLower.includes('новочеркасск') || cityNameLower.includes('novocherkassk') ||
        cityNameLower.includes('волгодонск') || cityNameLower.includes('volgodonsk') ||
        cityNameLower.includes('батайск') || cityNameLower.includes('bataysk') ||
        cityNameLower.includes('азов') || cityNameLower.includes('azov')) {
        return 1.10; // +10%
    }
    
    // Ставропольский край
    if (cityNameLower.includes('ставрополь') || cityNameLower.includes('stavropol') ||
        cityNameLower.includes('пятигорск') || cityNameLower.includes('pyatigorsk') ||
        cityNameLower.includes('кисловодск') || cityNameLower.includes('kislovodsk') ||
        cityNameLower.includes('ессентуки') || cityNameLower.includes('yessentuki') ||
        cityNameLower.includes('минводы') || cityNameLower.includes('mineralnye vody') ||
        cityNameLower.includes('невинномысск') || cityNameLower.includes('nevinnomyssk')) {
        return 1.10; // +10%
    }
    
    // Южные регионы
    if (cityNameLower.includes('волгоград') || cityNameLower.includes('volgograd') ||
        cityNameLower.includes('астрахань') || cityNameLower.includes('astrakhan') ||
        cityNameLower.includes('элиста') || cityNameLower.includes('elista') ||
        cityNameLower.includes('махачкала') || cityNameLower.includes('makhachkala') ||
        cityNameLower.includes('грозный') || cityNameLower.includes('grozny') ||
        cityNameLower.includes('владикавказ') || cityNameLower.includes('vladikavkaz')) {
        return 1.15; // +15%
    }
    
    // Центральная Россия
    if (cityNameLower.includes('москва') || cityNameLower.includes('moscow') ||
        cityNameLower.includes('санкт-петербург') || cityNameLower.includes('saint petersburg') ||
        cityNameLower.includes('нижний новгород') || cityNameLower.includes('nizhny novgorod') ||
        cityNameLower.includes('казань') || cityNameLower.includes('kazan') ||
        cityNameLower.includes('самара') || cityNameLower.includes('samara') ||
        cityNameLower.includes('воронеж') || cityNameLower.includes('voronezh')) {
        return 1.30; // +30%
    }
    
    // Урал и Сибирь
    if (cityNameLower.includes('екатеринбург') || cityNameLower.includes('yekaterinburg') ||
        cityNameLower.includes('челябинск') || cityNameLower.includes('chelyabinsk') ||
        cityNameLower.includes('пермь') || cityNameLower.includes('perm') ||
        cityNameLower.includes('омск') || cityNameLower.includes('omsk') ||
        cityNameLower.includes('новосибирск') || cityNameLower.includes('novosibirsk') ||
        cityNameLower.includes('красноярск') || cityNameLower.includes('krasnoyarsk') ||
        cityNameLower.includes('иркутск') || cityNameLower.includes('irkutsk')) {
        return 1.40; // +40%
    }
    
    // Дальний Восток
    if (cityNameLower.includes('хабаровск') || cityNameLower.includes('khabarovsk') ||
        cityNameLower.includes('владивосток') || cityNameLower.includes('vladivostok') ||
        cityNameLower.includes('якутск') || cityNameLower.includes('yakutsk') ||
        cityNameLower.includes('петропавловск-камчатский') || cityNameLower.includes('petropavlovsk-kamchatsky') ||
        cityNameLower.includes('южно-сахалинск') || cityNameLower.includes('yuzhno-sakhalinsk')) {
        return 1.50; // +50%
    }
    
    // По умолчанию для неизвестных городов
    return 1.7; 
}

// Функция для расчета цены с учетом коэффициента
function calculatePriceWithCoefficient(basePrice) {
    const coefficient = getCurrentCityCoefficient();
    const finalPrice = Math.round(basePrice * coefficient);
    
    return {
        basePrice: basePrice,
        coefficient: coefficient,
        finalPrice: finalPrice,
        formattedPrice: formatPrice(finalPrice),
        formattedCoefficient: coefficient.toFixed(2)
    };
}

// Функция для форматирования цены
function formatPrice(price) {
    return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ");
}

// Функция для обновления всех цен на странице
function updateAllPrices() {
    const coefficient = getCurrentCityCoefficient();
    
    // 1. Обновляем отображение коэффициента
    
    // 2. Обновляем цены товаров
    updateProductPrices(coefficient);
    
    // 3. Пересчитываем калькуляторы, если они активны
    recalculateCalculators(coefficient);
}

// Обновление отображения коэффициента
function updateCoefficientDisplay(coefficient) {
    // Создаем или обновляем элемент для отображения коэффициента
    let coeffElement = document.getElementById('priceCoefficientInfo');
    
    if (!coeffElement) {
        // Создаем новый элемент
        coeffElement = document.createElement('span');
        coeffElement.id = 'priceCoefficientInfo';
        coeffElement.className = 'text-xs text-gray-500 ml-2 hidden md:inline';
        coeffElement.innerHTML = `(×<span id="coefficientValue">${coefficient.toFixed(2)}</span>)`;
        coeffElement.title = `Коэффициент цены для вашего города`;
        
        // Добавляем рядом с кнопкой выбора города
        const citySelector = document.querySelector('.city-selector');
        if (citySelector) {
            citySelector.appendChild(coeffElement);
        }
    } else {
        // Обновляем существующий
        const valueElement = coeffElement.querySelector('#coefficientValue');
        if (valueElement) {
            valueElement.textContent = coefficient.toFixed(2);
        }
    }
}

// Обновление цен товаров
function updateProductPrices(coefficient) {
    document.querySelectorAll('.order-btn').forEach(button => {
        // Сохраняем базовую цену в data-атрибут, если еще не сохранена
        if (!button.hasAttribute('data-base-price')) {
            const currentPrice = parseInt(button.getAttribute('data-price'));
            button.setAttribute('data-base-price', currentPrice);
        }
        
        const basePrice = parseInt(button.getAttribute('data-base-price'));
        const newPrice = Math.round(basePrice * coefficient);
        
        // Обновляем отображаемую цену
        const priceElement = button.closest('.product-card')?.querySelector('.text-lg.font-bold');
        if (priceElement) {
            priceElement.textContent = formatPrice(newPrice) + ' ₽';
        }
        
        // Обновляем data-price для кнопки
        button.setAttribute('data-price', newPrice.toString());
    });
}

// Пересчет калькуляторов
function recalculateCalculators(coefficient) {
    // Если калькулятор подоконника был рассчитан
    const windowsillResult = document.getElementById('windowsill-result');
    if (windowsillResult && !windowsillResult.classList.contains('hidden')) {
        // Вызываем пересчет
        if (typeof calculateWindowsill === 'function') {
            calculateWindowsill();
        }
    }
    
    // Если калькулятор отливов был рассчитан
    const drainResult = document.getElementById('drain-result');
    if (drainResult && !drainResult.classList.contains('hidden')) {
        // Вызываем пересчет
        if (typeof calculateDrain === 'function') {
            calculateDrain();
        }
    }
}

// Инициализация при загрузке
document.addEventListener('DOMContentLoaded', function() {
    // Даем время загрузиться всем скриптам
    setTimeout(() => {
        updateAllPrices();
    }, 500);
});

// Экспорт функций, если нужно
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        getCurrentCityCoefficient,
        calculatePriceWithCoefficient,
        updateAllPrices
    };
}