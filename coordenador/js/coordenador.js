/* ================================================
   coordenador.js
   Responsabilidade: carregar páginas no painel
   O submit do #formTurma é gerido internamente
   pelo turmas.php — NÃO duplicar aqui.
================================================ */

function carregarPagina(pagina) {
    $("#conteudo").load(pagina);
}