<?php
date_default_timezone_set('America/Sao_Paulo');
$hora = date("H");
$nome = isset($_GET['nome']) ? htmlspecialchars($_GET['nome']) : "Usuário";
if ($hora < 12) {
    $saudacao = "☀️ Bom dia, $nome!";
} elseif ($hora < 18) {
    $saudacao = "🌤️ Boa tarde, $nome!";
} else {
    $saudacao = "🌙 Boa noite, $nome!";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bem-vindo</title>
<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🚀</text></svg>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
/*
  Gemini Code Assist:
  Adicionei um sistema de temas (claro/escuro) usando variáveis CSS.
  O tema claro é definido na classe .light-theme.
  Um botão no HTML controlará a troca de tema via JavaScript.
*/

:root {
    --bg-color: #0d1117;
    --widget-color: rgba(22, 27, 34, 0.6);
    --text-color: #e0e0e0;
    --text-secondary-color: #8b949e;
    --accent-color: #0ea5e9;
    --accent-hover-color: #38bdf8;
    --border-color: #4a5568;
    --input-bg: #2d3748;
}

.light-theme {
    --bg-color: #eef2f9;
    --widget-color: rgba(255, 255, 255, 0.6);
    --text-color: #1f2937;
    --text-secondary-color: #4b5563;
    --accent-color: #0ea5e9;
    --accent-hover-color: #38bdf8;
    --border-color: #e5e7eb;
    --input-bg: #edf2f7;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes background-pan {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

body {
    margin: 0;
    padding: 2rem;
    font-family: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    background: linear-gradient(-45deg, #121829, #0d1117, #1a202c, #2d3748);
    background-size: 400% 400%;
    animation: background-pan 15s ease infinite;
    /* background-color: var(--bg-color); */
    color: var(--text-color);
    min-height: 100vh;
    box-sizing: border-box;
    transition: background-color 0.3s, color 0.3s, border-color 0.3s;
}

.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
    width: 100%;
    max-width: 1400px;
    margin: 0 auto;
}

.widget {
    background-color: var(--widget-color);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    padding: 1.5rem;
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.3), 0 0 5px var(--accent-color);
    display: flex;
    flex-direction: column;
    animation: fadeIn 0.5s ease-out forwards;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.widget:hover {
    transform: scale(1.02);
    box-shadow: 0 0 25px rgba(0, 0, 0, 0.5), 0 0 10px var(--accent-color);
}

.widget-header {
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
    color: var(--text-secondary-color);
    font-weight: 600;
}

.widget-header i {
    margin-right: 0.75rem;
    color: var(--accent-color);
    font-size: 1.2rem;
}

.widget h2 {
    margin: 0;
    font-size: 1.1rem;
}

/* Widgets Específicos */
.widget-welcome {
    grid-column: span 2;
    background: linear-gradient(135deg, var(--accent-color), #3b82f6);
    color: white;
}
.widget-welcome h1 { margin: 0; font-size: 2rem; }
.widget-welcome p { margin: 0.5rem 0 0; font-size: 1.1rem; opacity: 0.9; }

.widget-quotes { text-align: center; font-style: italic; font-size: 1.1rem; justify-content: center; }

.widget-todo ul { list-style: none; padding: 0; margin: 0; }
.widget-todo li { display: flex; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid var(--border-color); cursor: pointer; }
.widget-todo li:last-child { border-bottom: none; }
.widget-todo li.done { text-decoration: line-through; color: var(--text-secondary-color); }
.widget-todo li i { margin-right: 1rem; color: var(--text-secondary-color); }
.widget-todo li.done i { color: #22c55e; }
.widget-todo .todo-input { display: flex; gap: 0.5rem; margin-top: 1rem; }
.widget-todo input { flex-grow: 1; }

.widget-notes textarea {
    flex-grow: 1;
    background: var(--input-bg);
    border: 1px solid var(--border-color);
    color: var(--text-color);
    border-radius: 6px;
    padding: 0.75rem;
    resize: vertical;
    min-height: 120px;
}
.widget-notes textarea:focus { outline: 1px solid var(--accent-color); }

.widget-links ul { list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.widget-links a { color: var(--text-color); text-decoration: none; display: flex; align-items: center; padding: 0.75rem; border-radius: 8px; transition: background-color 0.2s; }
.widget-links a:hover { background-color: #2d3748; }
.widget-links i { margin-right: 1rem; font-size: 1.5rem; width: 30px; text-align: center; }

.widget-agenda iframe { width: 100%; height: 400px; border-radius: 8px; border: none; }
.widget-profile { align-items: center; text-align: center; justify-content: center; }
.widget-profile h3 { margin: 0; font-size: 1.3rem; color: var(--text-color); }

.widget-weather .weather-info { text-align: center; }
.widget-weather .weather-info i { font-size: 4rem; margin-bottom: 1rem; }
.widget-weather .weather-info .temp { font-size: 2.5rem; font-weight: bold; margin: 0; }
.widget-weather .weather-info .desc { margin: 0.5rem 0 0; text-transform: capitalize; }

.widget-music .player { text-align: center; }
.widget-music .track-info { margin-bottom: 1.5rem; }
.widget-music .track-info p { margin: 0; }
.widget-music .track-title { font-weight: bold; font-size: 1.1rem; }
.widget-music .track-artist { font-size: 0.9rem; color: var(--text-secondary-color); }
.widget-music .controls button { background: none; border: none; color: var(--text-color); font-size: 1.5rem; cursor: pointer; margin: 0 1rem; transition: color 0.2s ease, transform 0.2s ease; }
.widget-music .controls button:hover { color: var(--accent-color); transform: scale(1.1); }

.widget-system .stat-bar { margin-bottom: 1rem; }
.widget-system .stat-bar p { margin: 0 0 0.5rem; }
.widget-system .progress-bar { background-color: #2d3748; border-radius: 5px; height: 10px; overflow: hidden; }
.widget-system .progress { background-color: var(--accent-color); height: 100%; width: 0; transition: width 0.5s ease-in-out; }

/* Botão de Tema */
.theme-switcher {
    position: fixed;
    top: 20px;
    right: 20px;
    background-color: var(--widget-color);
    border: 1px solid var(--border-color);
    color: var(--text-color);
    width: 45px;
    height: 45px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 1.2rem;
    transition: all 0.3s ease;
    z-index: 1000;
}
.theme-switcher:hover {
    transform: scale(1.1) rotate(15deg);
}

/* Elementos genéricos */
input[type="text"] {
    width: 100%;
    padding: 10px;
    background: #2d3748;
    border: 1px solid transparent;
    border-radius: 6px;
    color: var(--text-color);
    font-size: 1rem;
    box-sizing: border-box;
}
input:focus { outline: 1px solid var(--accent-color); }

button {
    padding: 10px 15px;
    background-color: var(--accent-color);
    border: none;
    color: #fff;
    font-weight: bold;
    border-radius: 6px;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.2s;
}
button:hover {
    background-color: var(--accent-hover-color);    
}
</style>
</head>
<body>

<button id="theme-toggle" class="theme-switcher">
    <i class="fa-solid fa-sun"></i>
</button>

<div class="dashboard-grid">
    <div class="widget widget-welcome" style="grid-column: 1 / -1;">
        <h1><?php echo $saudacao; ?></h1>
        <p>Que seu dia seja produtivo e inspirador.</p>
    </div>

    <div class="widget widget-info">
        <div class="widget-header">
            <i class="fa-solid fa-circle-info"></i>
            <h2>Informações</h2>
        </div>
        <p id="horaData"></p>
        <p>Navegador: <span id="browserInfo"></span></p>
    </div>
    
    <div class="widget widget-quotes">
        <div class="widget-header">
            <i class="fa-solid fa-quote-left"></i>
            <h2>Citação do Dia</h2>
        </div>
        <p id="quoteText">"Acredite em você e em tudo que é capaz de conquistar."</p>
    </div>

    <div class="widget widget-todo">
        <div class="widget-header">
            <i class="fa-solid fa-list-check"></i>
            <h2>Lista de Tarefas</h2>
        </div>
        <ul id="todoList"></ul>
        <div class="todo-input">
            <input type="text" id="newTodo" placeholder="Nova tarefa...">
            <button id="addTodoBtn"><i class="fa-solid fa-plus"></i></button>
        </div>
    </div>

    <div class="widget widget-notes">
        <div class="widget-header">
            <i class="fa-solid fa-note-sticky"></i>
            <h2>Anotações Rápidas</h2>
        </div>
        <textarea id="notes" placeholder="Digite suas anotações aqui..."></textarea>
    </div>

    <div class="widget widget-links">
        <div class="widget-header">
            <i class="fa-solid fa-link"></i>
            <h2>Links Rápidos</h2>
        </div>
        <ul>
            <li><a href="https://github.com" target="_blank"><i class="fa-brands fa-github"></i> GitHub</a></li>
            <li><a href="https://linkedin.com" target="_blank"><i class="fa-brands fa-linkedin"></i> LinkedIn</a></li>
            <li><a href="https://youtube.com" target="_blank"><i class="fa-brands fa-youtube"></i> YouTube</a></li>
            <li><a href="https://google.com" target="_blank"><i class="fa-brands fa-google"></i> Google</a></li>
        </ul>
    </div>

    <div class="widget widget-profile">
        <div class="widget-header"> 
            <i class="fa-solid fa-user"></i>
            <h2>Perfil</h2>
        </div>
        <h3><?php echo $nome; ?></h3>
    </div>

    <div class="widget widget-weather">
        <div class="widget-header">
            <i class="fa-solid fa-cloud-sun"></i>
            <h2>Previsão do Tempo</h2>
        </div>
        <div class="weather-info">
            <i id="weather-icon" class="fa-solid fa-spinner fa-spin"></i>
            <p id="weather-temp" class="temp"></p>
            <p id="weather-desc"></p>
            <p id="weather-city"></p>
        </div>
    </div>

    <div class="widget widget-music">
        <div class="widget-header"><i class="fa-solid fa-music"></i><h2>Player</h2></div>
        <div class="player">
            <div class="track-info">
                <p class="track-title">Starlight</p>
                <p class="track-artist">Muse</p>
            </div>
            <div class="controls" id="music-controls">
                <button><i class="fa-solid fa-backward-step"></i></button>
                <button><i class="fa-solid fa-play"></i></button>
                <button><i class="fa-solid fa-forward-step"></i></button>
            </div>
        </div>
    </div>

    <div class="widget widget-system">
        <div class="widget-header"><i class="fa-solid fa-microchip"></i><h2>Monitor do Sistema</h2></div>
        <div class="stat-bar"><p>CPU</p><div class="progress-bar"><div id="cpu-progress" class="progress"></div></div></div>
        <div class="stat-bar"><p>Memória</p><div class="progress-bar"><div id="ram-progress" class="progress"></div></div></div>
        <div class="stat-bar"><p>Disco</p><div class="progress-bar"><div id="disk-progress" class="progress"></div></div></div>
    </div>

    <div class="widget widget-calculator">
        <div class="widget-header"><i class="fa-solid fa-calculator"></i><h2>Calculadora</h2></div>
        <div class="display" id="calc-display">0</div>
        <div class="buttons">
            <button class="operator" data-value="C">C</button>
            <button class="operator" data-value="DEL">DEL</button>
            <button class="operator" data-value="%">%</button>
            <button class="operator" data-value="/">/</button>
            <button data-value="7">7</button>
            <button data-value="8">8</button>
            <button data-value="9">9</button>
            <button class="operator" data-value="*">x</button>
            <button data-value="4">4</button>
            <button data-value="5">5</button>
            <button data-value="6">6</button>
            <button class="operator" data-value="-">-</button>
            <button data-value="1">1</button>
            <button data-value="2">2</button>
            <button data-value="3">3</button>
            <button class="operator" data-value="+">+</button>
            <button data-value="0">0</button>
            <button data-value=".">.</button>
            <button class="equals" data-value="=">=</button>
        </div>
    </div>

    <div class="widget widget-world-clock">
        <div class="widget-header"><i class="fa-solid fa-globe"></i><h2>Relógio Mundial</h2></div>
        <div id="world-clocks"></div>
    </div>

    <div class="widget widget-countdown">
        <div class="widget-header"><i class="fa-solid fa-hourglass-half"></i><h2>Contador Regressivo</h2></div>
        <div class="countdown-display" id="countdown-display"></div>
        <div class="countdown-input">
            <input type="datetime-local" id="countdown-target-input">
            <button id="set-countdown-btn">Definir</button>
        </div>
    </div>

    <div class="widget widget-search">
        <div class="widget-header"><i class="fa-solid fa-magnifying-glass"></i><h2>Pesquisa</h2></div>
        <div class="search-input">
            <input type="text" id="search-query" placeholder="Pesquisar no Google...">
            <button id="search-btn"><i class="fa-solid fa-search"></i></button>
        </div>
    </div>

    <div class="widget widget-notifications">
        <div class="widget-header"><i class="fa-solid fa-bell"></i><h2>Notificações</h2></div>
        <ul id="notification-list">
            <li><i class="fa-solid fa-circle-exclamation"></i> Lembrete: Atualizar o sistema.</li>
            <li><i class="fa-solid fa-circle-info"></i> Nova funcionalidade adicionada!</li>
            <li><i class="fa-solid fa-circle-check"></i> Seu perfil foi atualizado.</li>
        </ul>
    </div>

    <div class="widget widget-unit-converter">
        <div class="widget-header"><i class="fa-solid fa-temperature-half"></i><h2>Conversor de Temperatura</h2></div>
        <div class="converter-input"><input type="number" id="celsius-input" placeholder="Celsius"><button id="convert-celsius-btn"><i class="fa-solid fa-right-left"></i></button><input type="number" id="fahrenheit-input" placeholder="Fahrenheit"></div>
        <p class="result" id="converter-result"></p>
    </div>

    <div class="widget widget-agenda">
        <div class="widget-header">
            <i class="fa-solid fa-calendar-days"></i>
            <h2>Agenda</h2>
        </div>
        <iframe id="google-calendar" src="https://calendar.google.com/calendar/embed?src=pt_br.brazilian%23holiday%40group.v.calendar.google.com&ctz=America%2FSao_Paulo&bgcolor=%231e293b" style="border: 0" width="800" height="600" frameborder="0" scrolling="no"></iframe>
    </div>
</div>

<div id="cookie-consent">
    <p>Este site utiliza cookies para melhorar a sua experiência. Ao continuar, você concorda com o uso de cookies.</p>
    <button id="accept-cookies-btn">Aceitar</button>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // --- PHP Variables ---
    const userName = "<?php echo $nome; ?>";

    // --- Widget de Citações ---
    const frases = [
        "\"Acredite em você e em tudo que é capaz de conquistar.\"", "\"Viva o presente, abrace o agora.\"", "\"Grandes coisas levam tempo.\"",
        "\"Você é mais forte do que pensa.\"", "\"Espalhe gentileza e colha amor.\"", "\"O sucesso começa com um simples passo.\"", "\"Cada novo dia é uma nova chance.\"",
        "\"A persistência realiza o impossível.\"", "\"Seja a mudança que você deseja ver no mundo.\"", "\"O único lugar onde o sucesso vem antes do trabalho é no dicionário.\""
    ];
    let fraseIndex = 0;
    const quoteText = document.getElementById("quoteText");
    const updateQuote = () => { quoteText.innerText = frases[fraseIndex = (fraseIndex + 1) % frases.length]; };
    setInterval(updateQuote, 8000); // Mudar a cada 8 segundos

    // --- Widget de Informações ---
    const horaDataEl = document.getElementById("horaData");
    const atualizarHora = () => {
        const agora = new Date();
        const opcoes = { timeZone: "America/Sao_Paulo", hour: "2-digit", minute: "2-digit", second: "2-digit" };
        horaDataEl.innerText = `Data: ${agora.toLocaleDateString("pt-BR")} | Hora: ${agora.toLocaleTimeString("pt-BR", opcoes)}`;
    };
    setInterval(atualizarHora, 1000);
    atualizarHora();
    document.getElementById('browserInfo').textContent = navigator.userAgentData?.brands[2]?.brand || 'N/A';

    // --- Widget de To-Do List ---
    const todoList = document.getElementById('todoList');
    const newTodoInput = document.getElementById('newTodo');
    const addTodoBtn = document.getElementById('addTodoBtn');
    let todos = JSON.parse(localStorage.getItem('todos')) || [];

    const renderTodos = () => {
        todoList.innerHTML = '';
        todos.forEach((todo, index) => {
            const li = document.createElement('li');
            li.innerHTML = `<i class="fa-regular ${todo.done ? 'fa-circle-check' : 'fa-circle'}"></i><span>${todo.text}</span>`;
            if (todo.done) li.classList.add('done');
            li.addEventListener('click', () => {
                todos[index].done = !todos[index].done;
                localStorage.setItem('todos', JSON.stringify(todos));
                renderTodos();
            });
            todoList.appendChild(li);
        });
    };

    addTodoBtn.addEventListener('click', () => {
        if (newTodoInput.value.trim()) {
            todos.push({ text: newTodoInput.value.trim(), done: false });
            localStorage.setItem('todos', JSON.stringify(todos));
            newTodoInput.value = '';
            renderTodos();
        }
    });
    newTodoInput.addEventListener('keypress', (e) => { if (e.key === 'Enter') addTodoBtn.click(); });
    renderTodos();

    // --- Widget de Anotações ---
    const notesTextarea = document.getElementById('notes');
    notesTextarea.value = localStorage.getItem('notes') || '';
    notesTextarea.addEventListener('keyup', () => {
        localStorage.setItem('notes', notesTextarea.value);
    });

    // --- Troca de Tema ---
    const themeToggle = document.getElementById('theme-toggle');
    const body = document.body;
    const calendar = document.getElementById('google-calendar');
    const lightIcon = 'fa-sun';
    const darkIcon = 'fa-moon';

    themeToggle.addEventListener('click', () => {
        body.classList.toggle('light-theme');
        const isLight = body.classList.contains('light-theme');
        themeToggle.innerHTML = `<i class="fa-solid ${isLight ? darkIcon : lightIcon}"></i>`;
        // Atualiza a cor de fundo do Google Calendar
        const calendarBaseUrl = "https://calendar.google.com/calendar/embed?src=pt_br.brazilian%23holiday%40group.v.calendar.google.com&ctz=America%2FSao_Paulo";
        calendar.src = `${calendarBaseUrl}&bgcolor=${isLight ? '%23ffffff' : '%231e293b'}`;
    });

    // --- Widget de Clima ---
    const fetchWeather = () => {
        const apiKey = 'SUA_CHAVE_API_AQUI'; // <-- SUBSTITUA PELA SUA CHAVE DA OPENWEATHERMAP
        const cityId = '3448439'; // ID para São Paulo, BR. Mude se precisar.
        const url = `https://api.openweathermap.org/data/2.5/weather?id=${cityId}&appid=${apiKey}&units=metric&lang=pt_br`;

        if (apiKey === 'SUA_CHAVE_API_AQUI') {
            document.getElementById('weather-city').textContent = 'Configure a API Key';
            document.getElementById('weather-icon').className = 'fa-solid fa-triangle-exclamation';
            return;
        }

        fetch(url)
            .then(response => response.json())
            .then(data => {
                document.getElementById('weather-icon').className = `fa-solid fa-cloud-sun`; // Ícone genérico
                document.getElementById('weather-temp').textContent = `${Math.round(data.main.temp)}°C`;
                document.getElementById('weather-desc').textContent = data.weather[0].description;
                document.getElementById('weather-city').textContent = data.name;
            })
            .catch(error => {
                console.error('Erro ao buscar clima:', error);
                document.getElementById('weather-city').textContent = 'Erro ao carregar';
            });
    };
    fetchWeather();

    // --- Cookie Consent ---
    const cookieConsent = document.getElementById('cookie-consent');
    const acceptCookiesBtn = document.getElementById('accept-cookies-btn');
    if (!localStorage.getItem('cookieConsent')) {
        setTimeout(() => { cookieConsent.style.transform = 'translateY(0)'; }, 2000);
    }
    acceptCookiesBtn.addEventListener('click', () => {
        localStorage.setItem('cookieConsent', 'true');
        cookieConsent.style.transform = 'translateY(100%)';
    });

    // --- Widget de Calculadora ---
    const calcDisplay = document.getElementById('calc-display');
    const calcButtons = document.querySelector('.widget-calculator .buttons');
    let currentInput = '0';
    let operator = null;
    let firstOperand = null;
    let waitingForSecondOperand = false;

    const performCalculation = {
        '/': (first, second) => first / second,
        '*': (first, second) => first * second,
        '+': (first, second) => first + second,
        '-': (first, second) => first - second,
    };

    calcButtons.addEventListener('click', (event) => {
        const { target } = event;
        if (!target.matches('button')) return;
        const { value } = target.dataset;

        if (target.classList.contains('operator')) {
            const inputValue = parseFloat(currentInput);
            if (operator && waitingForSecondOperand) {
                operator = value;
                return;
            }
            if (firstOperand === null) {
                firstOperand = inputValue;
            } else if (operator) {
                const result = performCalculationoperator;
                currentInput = String(result);
                firstOperand = result;
            }
            waitingForSecondOperand = true;
            operator = value;
        } else if (value === '.') {
            if (!currentInput.includes('.')) currentInput += '.';
        } else if (value === '=') {
            if (operator === null || waitingForSecondOperand) return;
            const inputValue = parseFloat(currentInput);
            const result = performCalculationoperator;
            currentInput = String(result);
            operator = null;
            firstOperand = null;
            waitingForSecondOperand = false;
        } else if (value === 'C') {
            currentInput = '0';
            operator = null;
            firstOperand = null;
            waitingForSecondOperand = false;
        } else if (value === 'DEL') {
            currentInput = currentInput.length > 1 ? currentInput.slice(0, -1) : '0';
        } else if (value === '%') {
             currentInput = String(parseFloat(currentInput) / 100);
        } else { // Number
            if (waitingForSecondOperand) {
                currentInput = value;
                waitingForSecondOperand = false;
            } else {
                currentInput = currentInput === '0' ? value : currentInput + value;
            }
        }
        calcDisplay.textContent = currentInput.slice(0, 12);
    });

    // --- Widget de Relógio Mundial ---
    const worldClocksDiv = document.getElementById('world-clocks');
    const timezones = [
        { city: 'Nova Iorque', tz: 'America/New_York' },
        { city: 'Londres', tz: 'Europe/London' },
        { city: 'Tóquio', tz: 'Asia/Tokyo' },
        { city: 'Sydney', tz: 'Australia/Sydney' }
    ];
    const updateWorldClocks = () => {
        worldClocksDiv.innerHTML = '';
        timezones.forEach(zone => {
            const timeString = new Date().toLocaleTimeString('pt-BR', { timeZone: zone.tz, hour: '2-digit', minute: '2-digit' });
            worldClocksDiv.innerHTML += `<div class="clock-item"><span class="city">${zone.city}</span><span class="time">${timeString}</span></div>`;
        });
    };
    setInterval(updateWorldClocks, 1000);
    updateWorldClocks();

    // --- Widget de Contador Regressivo ---
    const countdownDisplay = document.getElementById('countdown-display');
    const countdownTargetInput = document.getElementById('countdown-target-input');
    const setCountdownBtn = document.getElementById('set-countdown-btn');
    let countdownInterval;

    const startCountdown = (target) => {
        if (countdownInterval) clearInterval(countdownInterval);
        const targetDate = new Date(target);
        countdownInterval = setInterval(() => {
            const diff = targetDate - new Date();
            if (diff <= 0) {
                clearInterval(countdownInterval);
                countdownDisplay.textContent = "Tempo esgotado!";
                return;
            }
            const d = Math.floor(diff / (1000 * 60 * 60 * 24));
            const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const s = Math.floor((diff % (1000 * 60)) / 1000);
            countdownDisplay.textContent = `${d}d ${h}h ${m}m ${s}s`;
        }, 1000);
    };

    setCountdownBtn.addEventListener('click', () => {
        if (countdownTargetInput.value) {
            localStorage.setItem('countdownTarget', countdownTargetInput.value);
            startCountdown(countdownTargetInput.value);
        }
    });

    if (localStorage.getItem('countdownTarget')) {
        countdownTargetInput.value = localStorage.getItem('countdownTarget');
        startCountdown(localStorage.getItem('countdownTarget'));
    } else {
        countdownDisplay.textContent = "Defina uma data!";
    }

    // --- Widget de Pesquisa ---
    const searchQueryInput = document.getElementById('search-query');
    const searchBtn = document.getElementById('search-btn');
    const performSearch = () => {
        if (searchQueryInput.value.trim()) {
            window.open(`https://www.google.com/search?q=${encodeURIComponent(searchQueryInput.value)}`, '_blank');
        }
    };
    searchBtn.addEventListener('click', performSearch);
    searchQueryInput.addEventListener('keypress', (e) => { if (e.key === 'Enter') performSearch(); });

    // --- Widget de Conversor de Temperatura ---
    const celsiusInput = document.getElementById('celsius-input');
    const fahrenheitInput = document.getElementById('fahrenheit-input');
    celsiusInput.addEventListener('input', () => fahrenheitInput.value = celsiusInput.value ? ((parseFloat(celsiusInput.value) * 9/5) + 32).toFixed(1) : '');
    fahrenheitInput.addEventListener('input', () => celsiusInput.value = fahrenheitInput.value ? ((parseFloat(fahrenheitInput.value) - 32) * 5/9).toFixed(1) : '');

    // --- Widget de Monitor do Sistema (Simulado) ---
    const updateSystemMonitors = () => {
        const cpu = document.getElementById('cpu-progress');
        const ram = document.getElementById('ram-progress');
        const disk = document.getElementById('disk-progress');

        cpu.style.width = `${Math.random() * 80 + 10}%`;
        ram.style.width = `${Math.random() * 60 + 20}%`;
        disk.style.width = `${Math.random() * 50 + 30}%`;
    };
    setInterval(updateSystemMonitors, 2000);
    updateSystemMonitors();

    // --- Music Player Controls (Simulated) ---
    const musicControls = document.getElementById('music-controls');
    musicControls.addEventListener('click', (event) => {
        const button = event.target.closest('button');
        if (!button) return;
        const icon = button.querySelector('i');
        if (icon.classList.contains('fa-play')) {
            icon.classList.toggle('fa-pause');
        }
    });
});
</script>
</body>

</html>
