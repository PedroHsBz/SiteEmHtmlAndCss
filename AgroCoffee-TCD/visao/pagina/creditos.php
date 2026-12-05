<?php
/* ============================================================
    creditos.php
    Camada: VISÃO -> Páginas
    Créditos das fotos dos produtos (licenças Creative Commons
    exigem citar autor e licença).
   ============================================================ */

$fotos = array(
    array("John Deere 5075E", "John_Deere_5075E_at_Arold_Service_M%C3%BCnchenbernsdorf.jpg", "Steffen Mokosch", "CC BY-SA 4.0", "by-sa/4.0", ""),
    array("Case IH Magnum 340", "Case_IH_Magnum_340_mit_Stoll_ProfiLine_FZ_100_Frontlader.JPG", "Otto Bolle", "CC BY-SA 4.0", "by-sa/4.0", ""),
    array("John Deere 6125J", "Maimarkt_Mannheim_2014_-_John_Deere_6125R_02.JPG", "Radosław Drożdżewski (Zwiadowca21)", "CC BY-SA 3.0", "by-sa/3.0", "foto do modelo 6125R"),
    array("John Deere 6155J", "John_Deere_6155_R.jpg", "Bene Riobó", "CC BY-SA 4.0", "by-sa/4.0", "foto do modelo 6155R"),
    array("John Deere 7230J", "John_Deere_7230.jpg", "Karen Murnane", "CC BY 2.0", "by/2.0", "foto da geração anterior"),
    array("John Deere 6110J", "John_Deere_6110.jpg", "joost j. bakker", "CC BY 2.0", "by/2.0", "foto da geração anterior"),
    array("Grade Aradora 14 discos", "John_Deere_tractor_and_disc_harrow_-_geograph.org.uk_-_5749938.jpg", "Philip Halling", "CC BY-SA 2.0", "by-sa/2.0", "grade de discos genérica"),
);
?>
<main class="conteudo container">
    <h1>Créditos das imagens</h1>
    <p>As fotos dos produtos vêm do <a href="https://commons.wikimedia.org" target="_blank" rel="noopener">Wikimedia Commons</a> e são usadas conforme a licença de cada uma. Algumas mostram um modelo parecido com o do catálogo, porque não há foto livre do modelo exato.</p>

    <table class="tabela">
        <tr>
            <th>Produto</th>
            <th>Foto original</th>
            <th>Autor</th>
            <th>Licença</th>
        </tr>
        <?php foreach ($fotos as $f): ?>
            <tr>
                <td><?php echo $f[0]; ?></td>
                <td>
                    <a href="https://commons.wikimedia.org/wiki/File:<?php echo $f[1]; ?>" target="_blank" rel="noopener">Ver no Wikimedia</a>
                    <?php if ($f[5] != ""): ?>
                        <small class="detalheConta"><?php echo $f[5]; ?></small>
                    <?php endif; ?>
                </td>
                <td><?php echo $f[2]; ?></td>
                <td><a href="https://creativecommons.org/licenses/<?php echo $f[4]; ?>/" target="_blank" rel="noopener"><?php echo $f[3]; ?></a></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <p>As fotos não foram alteradas, só redimensionadas pelo próprio Wikimedia (até 1280 px de largura).</p>
</main>
