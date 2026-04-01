<?php 
    // Define o fuso horário
    date_default_timezone_set('America/Sao_Paulo');

    // 1. CHAMA O ARQUIVO DE CONEXÃO
    require_once 'conexao.php';

    // =========================================================
    // 2. LÓGICA DE DATAS DO CALENDÁRIO
    // =========================================================
    $mesAtual = isset($_GET['mes']) ? (int)$_GET['mes'] : (int)date('m');
    $anoAtual = isset($_GET['ano']) ? (int)$_GET['ano'] : (int)date('Y');

    $dataAtual = strtotime("{$anoAtual}-{$mesAtual}-01"); 
    
    $mesAnt = date('m', strtotime('-1 month', $dataAtual));
    $anoAnt = date('Y', strtotime('-1 month', $dataAtual));
    $mesProx = date('m', strtotime('+1 month', $dataAtual));
    $anoProx = date('Y', strtotime('+1 month', $dataAtual));

    $primeiroDiaSemana = (int)date('w', $dataAtual); 
    $totalDiasMes = (int)date('t', $dataAtual);
    
    $hojeDia = (int)date('j');
    $hojeMes = (int)date('m');
    $hojeAno = (int)date('Y');

    $mesesPT = [
        1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril',
        5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto',
        9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro'
    ];

    // =========================================================
    // 3. EXCLUIR EVENTO (DELETE)
    // =========================================================
    if (isset($_GET['delete_id']) && $pdo) {
        $idDeletar = (int)$_GET['delete_id'];
        $stmt = $pdo->prepare("DELETE FROM eventos WHERE id = :id");
        $stmt->execute(['id' => $idDeletar]);
        
        // Redireciona para manter no mesmo mês após excluir
        header("Location: ?mes=$mesAtual&ano=$anoAtual");
        exit;
    }

    // =========================================================
    // 4. INSERIR OU ATUALIZAR EVENTO (CREATE / UPDATE)
    // =========================================================
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['titulo'], $_POST['data_evento']) && $pdo) {
        $titulo = trim($_POST['titulo']);
        $dataEvento = $_POST['data_evento'];
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        
        if (!empty($titulo) && !empty($dataEvento)) {
            if ($id > 0) {
                // UPDATE (Atualizar)
                $stmt = $pdo->prepare("UPDATE eventos SET data_evento = :data_evento, titulo = :titulo WHERE id = :id");
                $stmt->execute(['data_evento' => $dataEvento, 'titulo' => $titulo, 'id' => $id]);
            } else {
                // INSERT (Criar)
                $stmt = $pdo->prepare("INSERT INTO eventos (data_evento, titulo) VALUES (:data_evento, :titulo)");
                $stmt->execute(['data_evento' => $dataEvento, 'titulo' => $titulo]);
            }
            
            header("Location: ?mes=$mesAtual&ano=$anoAtual");
            exit;
        }
    }

    // =========================================================
    // 5. BUSCAR DADOS PARA O MODO DE EDIÇÃO
    // =========================================================
    $eventoEditando = null;
    if (isset($_GET['edit_id']) && $pdo) {
        $stmt = $pdo->prepare("SELECT * FROM eventos WHERE id = :id");
        $stmt->execute(['id' => (int)$_GET['edit_id']]);
        $eventoEditando = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // =========================================================
    // 6. BUSCAR EVENTOS DO MÊS ATUAL (READ)
    // =========================================================
    $eventosPorDia = [];
    if ($pdo) {
        // Agora também buscamos o 'id' para os links de editar/excluir
        $stmt = $pdo->prepare("SELECT id, titulo, DAY(data_evento) as dia FROM eventos WHERE MONTH(data_evento) = :mes AND YEAR(data_evento) = :ano");
        $stmt->execute(['mes' => $mesAtual, 'ano' => $anoAtual]);
        $eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Agrupa os eventos pelo dia do mês
        foreach ($eventos as $ev) {
            $eventosPorDia[$ev['dia']][] = [
                'id' => $ev['id'],
                'titulo' => $ev['titulo']
            ];
        }
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendário com Eventos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2><?php echo $mesesPT[(int)date('m', $dataAtual)] . ' ' . date('Y', $dataAtual); ?></h2>
    
    <?php if (!empty($erroBanco)): ?>
        <div class="erro-banco"><?php echo $erroBanco; ?></div>
    <?php endif; ?>

    <!-- Formulário Dinâmico: Adicionar ou Editar -->
    <div class="form-container <?php echo $eventoEditando ? 'modo-edicao' : ''; ?>">
        <form method="POST" action="?mes=<?php echo $mesAtual; ?>&ano=<?php echo $anoAtual; ?>">
            <?php if ($eventoEditando): ?>
                <!-- Campos ocultos para manter o ID do evento sendo editado -->
                <input type="hidden" name="id" value="<?php echo $eventoEditando['id']; ?>">
                <input type="date" name="data_evento" value="<?php echo $eventoEditando['data_evento']; ?>" required>
                <input type="text" name="titulo" value="<?php echo htmlspecialchars($eventoEditando['titulo']); ?>" required maxlength="100">
                <button type="submit" class="btn-atualizar">Atualizar Evento</button>
                <a href="?mes=<?php echo $mesAtual; ?>&ano=<?php echo $anoAtual; ?>" class="btn-cancelar">Cancelar</a>
            <?php else: ?>
                <input type="date" name="data_evento" required>
                <input type="text" name="titulo" placeholder="Nome do evento (ex: Reunião)" required maxlength="100">
                <button type="submit">Adicionar Evento</button>
            <?php endif; ?>
        </form>
    </div>

    <div class="nav">
        <a href="?mes=<?php echo $mesAnt; ?>&ano=<?php echo $anoAnt; ?>">&lt; Anterior</a>
        <a href="?mes=<?php echo $mesProx; ?>&ano=<?php echo $anoProx; ?>">Próximo &gt;</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Dom</th><th>Seg</th><th>Ter</th><th>Qua</th><th>Qui</th><th>Sex</th><th>Sáb</th>
            </tr>
        </thead>
        <tbody>
            <tr>
            <?php 
                $diaVar = 1;
                
                for ($i = 0; $i < $primeiroDiaSemana; $i++) {
                    echo "<td></td>";
                }

                for ($i = $primeiroDiaSemana; $diaVar <= $totalDiasMes; $i++) {
                    if ($i > 0 && $i % 7 == 0) {
                        echo "</tr><tr>";
                    }

                    $classe = '';
                    if ($diaVar == $hojeDia && $mesAtual == $hojeMes && $anoAtual == $hojeAno) {
                        $classe = 'hoje';
                    }
                    
                    $estiloFDS = ($i % 7 == 0 || $i % 7 == 6) ? 'fim-semana' : '';

                    echo "<td class='$classe $estiloFDS'>";
                    echo "<span class='dia-numero'>$diaVar</span>";

                    // Exibe os eventos se existirem
                    if (isset($eventosPorDia[$diaVar])) {
                        echo "<div class='eventos-lista'>";
                        foreach ($eventosPorDia[$diaVar] as $ev) {
                            $idEvento = $ev['id'];
                            $tituloEvento = htmlspecialchars($ev['titulo']);
                            
                            echo "<div class='evento-item' title='{$tituloEvento}'>";
                            // Link para editar
                            echo "<a href='?edit_id={$idEvento}&mes={$mesAtual}&ano={$anoAtual}' class='evento-titulo'>{$tituloEvento}</a>";
                            // Link para excluir (com confirmação JavaScript)
                            echo "<a href='?delete_id={$idEvento}&mes={$mesAtual}&ano={$anoAtual}' class='evento-delete' onclick=\"return confirm('Deseja realmente excluir este evento?');\">&times;</a>";
                            echo "</div>";
                        }
                        echo "</div>";
                    }

                    echo "</td>";
                    $diaVar++;
                }

                while ($i % 7 != 0) {
                    echo "<td></td>";
                    $i++;
                }
            ?>
            </tr>
        </tbody>
    </table>
</body>
</html> 

