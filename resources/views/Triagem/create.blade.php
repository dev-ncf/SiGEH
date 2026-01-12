<!DOCTYPE html>
<html>
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Triagem</title>
</head>
<body>

<h2>Triagem – Banco de Socorro</h2>

<form id="triagemForm">
    <input name="nome" placeholder="Nome do paciente" required>
    <input name="contacto" placeholder="Contacto">

    <select name="classificacao_risco">
        <option value="vermelho">Vermelho</option>
        <option value="laranja">Laranja</option>
        <option value="amarelo">Amarelo</option>
        <option value="verde">Verde</option>
    </select>

    <textarea name="queixa_principal" placeholder="Queixa principal"></textarea>

    <input name="temperatura" placeholder="Temperatura">
    <input name="pressao_arterial" placeholder="Pressão arterial">
    <input name="frequencia_cardiaca" placeholder="Frequência cardíaca">
    <input name="saturacao_oxigenio" placeholder="Saturação O₂">

    <button>Guardar</button>
</form>

<script src="/js/db.js"></script>
<script src="/js/triagem.js"></script>
</body>
</html>
