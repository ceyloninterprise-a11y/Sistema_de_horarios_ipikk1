$(document).ready(function () {

    const tempos = [
        "07:00 - 07:50","07:55 - 08:45","08:50 - 09:40",
        "INTERVALO",
        "10:00 - 10:50","10:55 - 11:45","11:50 - 12:40",
        "INTERVALO",
        "13:00 - 13:50","13:55 - 14:45","14:50 - 15:40",
        "INTERVALO",
        "16:00 - 16:50","16:55 - 17:45"
    ];

    const dias = {
        "Seg": "Segunda",
        "Ter": "Terca",
        "Qua": "Quarta",
        "Qui": "Quinta",
        "Sex": "Sexta"
    };

    const tbody = $("#grade-horarios-body");

    // ── GERAR GRADE ──
    tempos.forEach((tempo, index) => {
        let linha = "<tr>";
        linha += `<td class="td-tempo"><strong>${tempo}</strong></td>`;

        Object.entries(dias).forEach(([sigla, nomeDia]) => {
            if (tempo === "INTERVALO") {
                linha += `<td class="intervalo">—</td>`;
            } else {
                linha += `<td class="celula" data-dia="${nomeDia}" data-tempo="${index + 1}"></td>`;
            }
        });

        linha += "</tr>";
        tbody.append(linha);
    });

    // ── CARREGAR SELECTS ──
    $("#disciplina").load("../coordenador/buscar_disciplinas.php");
    $("#professor").load("../coordenador/buscar_professores.php");

    let celulaSelecionada = null;

    // ── CLICK NA CÉLULA ──
    $(document).on("click", ".celula", function () {
        let turma = $("#turma").val();
        if (!turma) { alert("Selecione uma turma!"); return; }

        celulaSelecionada = $(this);
        $("#dia").val($(this).data("dia"));
        $("#tempo").val($(this).data("tempo"));

        if ($(this).hasClass("celula-preenchida")) {
            $("#salvarAula").hide();
            $("#alterarAula").show();
            $("#eliminarAula").show();
        } else {
            $("#salvarAula").show();
            $("#alterarAula").hide();
            $("#eliminarAula").hide();
        }

        $("#modal-aula").show();
    });

    // ── SALVAR ──
    $("#salvarAula").click(function () { enviarDados("salvar"); });

    // ── ALTERAR ──
    $("#alterarAula").click(function () { enviarDados("alterar"); });

    // ── ELIMINAR ──
    $("#eliminarAula").click(function () {
        if (!confirm("Deseja eliminar esta aula?")) return;

        $.post("../coordenador/eliminar_horario.php", {
            id_turma: $("#turma").val(),
            dia_semana: $("#dia").val(),
            tempo: $("#tempo").val()
        }, function () {
            celulaSelecionada
                .html("")
                .css("background", "")
                .removeClass("celula-preenchida");
            $("#modal-aula").hide();
        });
    });

    // ── FUNÇÃO PRINCIPAL ──
    function enviarDados(tipo) {
        $.post("../coordenador/salvar_horario.php", {
            id_turma:      $("#turma").val(),
            dia_semana:    $("#dia").val(),
            tempo:         $("#tempo").val(),
            id_disciplina: $("#disciplina").val(),
            id_professor:  $("#professor").val(),
            modo:          tipo
        }, function (res) {
            if (res.includes("SALVO") || res.includes("ATUALIZADO")) {
                let disc = $("#disciplina option:selected").text();
                let prof = $("#professor option:selected").text();

                // SEM fundo colorido — apenas texto estilizado
                celulaSelecionada
                    .html(`<span class="aula-disc">${disc}</span><br><small class="aula-prof">${prof}</small>`)
                    .css("background", "")
                    .addClass("celula-preenchida");

                $("#modal-aula").hide();
            } else {
                alert(res);
            }
        });
    }

    // ── FECHAR MODAL ──
    $("#fecharModal").click(function () { $("#modal-aula").hide(); });

    // ── CARREGAR HORÁRIO DA TURMA ──
    $("#turma").change(function () {
        let turma = $(this).val();

        // Limpar TUDO sem cor de fundo
        $(".celula")
            .html("")
            .css("background", "")
            .removeClass("celula-preenchida");

        if (!turma) return;

        $.get("../coordenador/carregar_horario.php", { id_turma: turma }, function (dados) {
            dados = JSON.parse(dados);

            dados.forEach(function (aula) {
                $(".celula").each(function () {
                    if (
                        $(this).data("dia") === aula.dia_semana &&
                        $(this).data("tempo") == aula.tempo
                    ) {
                        // SEM fundo verde — estilo limpo
                        $(this)
                            .html(`<span class="aula-disc">${aula.disciplina}</span><br><small class="aula-prof">${aula.professor}</small>`)
                            .css("background", "")
                            .addClass("celula-preenchida");
                    }
                });
            });
        });
    });
});
