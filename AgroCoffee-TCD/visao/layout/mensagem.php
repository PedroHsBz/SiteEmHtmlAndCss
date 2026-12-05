<?php
/* ============================================================
    mensagem.php
    Camada: VISÃO -> Layout
    Mostra as mensagens que o CONTROLE manda para a tela:
      $status -> deu certo (verde)
      $erro   -> deu errado (vermelho)
   ============================================================ */

if (isset($status)) {
    // role: o leitor de tela anuncia a mensagem assim que ela aparece
    echo "<p class='mensagem' role='status'>" . texto($status) . "</p>";
}
if (isset($erro)) {
    echo "<p class='erro' role='alert'>" . texto($erro) . "</p>";
}
