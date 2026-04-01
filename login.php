<?php
/* Reseta as margens e define o modelo de caixa */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    /* Fundo escuro simulando o espaço profundo */
    background: #090a0f;
    background-image: radial-gradient(ellipse at bottom, #1b2735 0%, #090a0f 100%);
    color: #e0e6ed;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 40px;
    min-height: 100vh;
}

/* Estilo do cabeçalho */
h2 {
    color: #00ffff; /* Ciano néon */
    margin-bottom: 20px;
    font-size: 2.5em;
    text-transform: uppercase;
    letter-spacing: 2px;
    text-shadow: 0 0 10px rgba(0, 255, 255, 0.5), 0 0 20px rgba(0, 255, 255, 0.3);
}

/* Navegação (botões Anterior/Próximo) e Botões Padrão */
.nav {
    margin-bottom: 25px;
    font-size: 1.1em;
}

button, .btn, .nav a {
    font-family: inherit;
    cursor: pointer;
    text-decoration: none;
    background-color: rgba(0, 255, 255, 0.05);
    color: #00ffff;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    margin: 0 10px;
    display: inline-block;
    border: 1px solid #00ffff;
    box-shadow: 0 0 5px rgba(0, 255, 255, 0.2);
    text-transform: uppercase;
    letter-spacing: 1px;
}

button:hover, .btn:hover, .nav a:hover {
    background-color: #00ffff;
    color: #090a0f;
    box-shadow: 0 0 15px rgba(0, 255, 255, 0.8), 0 0 30px rgba(0, 255, 255, 0.4);
    transform: translateY(-2px);
}

/* Estilização da Tabela do Calendário (Glassmorphism) */
table {
    border-collapse: collapse;
    background-color: rgba(15, 20, 30, 0.6); /* Fundo translúcido */
    backdrop-filter: blur(10px); /* Efeito de vidro */
    -webkit-backdrop-filter: blur(10px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5), 0 0 15px rgba(0, 255, 255, 0.1);
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.05);
}

thead {
    background-color: rgba(0, 0, 0, 0.6);
    color: #00ffff;
    border-bottom: 1px solid rgba(0, 255, 255, 0.2);
}

th {
    padding: 15px 20px;
    text-transform: uppercase;
    font-size: 0.9em;
    letter-spacing: 0.1em;
    font-weight: 600;
}

td {
    width: 80px;
    height: 80px;
    text-align: center;
    vertical-align: middle;
    border: 1px solid rgba(255, 255, 255, 0.05);
    font-size: 1.2em;
    transition: all 0.3s ease;
    color: #c8d6e5;
}

/* Efeito hover apenas em células que têm número (não vazias) */
td:not(:empty):hover {
    background-color: rgba(0, 255, 255, 0.1);
    cursor: pointer;
    transform: scale(1.1);
    box-shadow: inset 0 0 15px rgba(0, 255, 255, 0.3), 0 0 10px rgba(0, 255, 255, 0.2);
    border-radius: 8px; /* Arredonda ligeiramente ao fazer hover para parecer um botão */
    color: #fff;
    z-index: 10;
    position: relative; /* Necessário para o z-index e scale funcionarem perfeitamente na tabela */
}

/* --- CLASSES DINÂMICAS DO PHP --- */

/* Destaca os finais de semana (Magenta Néon) */
.fim-semana {
    color: #ff007f;
    background-color: rgba(255, 0, 127, 0.03);
}

/* Destaca o dia de hoje (Ciano Brilhante) */
.hoje {
    background-color: rgba(0, 255, 255, 0.15);
    color: #ffffff;
    font-weight: bold;
    box-shadow: inset 0 0 0 2px #00ffff, 0 0 15px rgba(0, 255, 255, 0.4);
    text-shadow: 0 0 5px #00ffff;
}

/* Se "hoje" cair num fim de semana, altera a cor de destaque para Magenta */
.hoje.fim-semana {
    background-color: rgba(255, 0, 127, 0.15);
    box-shadow: inset 0 0 0 2px #ff007f, 0 0 15px rgba(255, 0, 127, 0.4);
    text-shadow: 0 0 5px #ff007f;
}

/* --- ESTILOS PARA DADO E NOME DO EVENTO (Inputs / Caixas de Texto) --- */

/* Aplica-se a IDs, Classes ou Inputs padrão de texto/número */
.dado, #dado, .nome-evento, #nome-evento, input[type="text"], input[type="number"], input[type="date"], textarea {
    background-color: rgba(15, 20, 30, 0.6);
    border: 1px solid rgba(0, 255, 255, 0.3);
    color: #00ffff;
    padding: 12px 15px;
    border-radius: 8px;
    font-family: inherit;
    font-size: 1em;
    outline: none;
    transition: all 0.3s ease;
    box-shadow: inset 0 0 10px rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
    margin-bottom: 15px;
    /* Adiciona um brilho subtil ao texto inserido */
    text-shadow: 0 0 5px rgba(0, 255, 255, 0.3);
}

/* Efeito de brilho intenso ao interagir (Hover e Focus) */
.dado:focus, #dado:focus, .nome-evento:focus, #nome-evento:focus, input:focus, textarea:focus,
.dado:hover, #dado:hover, .nome-evento:hover, #nome-evento:hover, input:hover, textarea:hover {
    border-color: #00ffff;
    box-shadow: 0 0 15px rgba(0, 255, 255, 0.6), inset 0 0 10px rgba(0, 255, 255, 0.2);
    background-color: rgba(0, 255, 255, 0.05);
    transform: translateY(-1px);
}

/* Placeholder (texto de dica dentro do input) */
::placeholder {
    color: rgba(200, 214, 229, 0.4);
    text-shadow: none;
}

/* Estilo para as labels (rótulos dos campos) */
label {
    color: #c8d6e5;
    font-size: 0.9em;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-bottom: 8px;
    display: inline-block; 
    text-shadow: 0 0 5px rgba(200, 214, 229, 0.3);
}

?>