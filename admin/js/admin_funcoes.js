/* ════════════════════════════════════════════════════════════
   admin_funcoes.js
   
   ARQUITECTURA: Todo o JavaScript do painel em um único ficheiro.
   As páginas PHP devolvem APENAS HTML puro.
   Este ficheiro é carregado UMA VEZ no painel_admin.php.
   
   Sem conflitos, sem duplicados, sem problemas de execução.
════════════════════════════════════════════════════════════ */

/* ──────────────────────────────────────────
   CARREGAR PÁGINA
────────────────────────────────────────── */
function carregarPagina(pagina) {
    $('#areaConteudo').load(pagina, function() {
        // Determinar qual módulo inicializar pelo nome do ficheiro
        var modulo = pagina.split('.')[0];
        var inits = {
            'professores'            : initProfessores,
            'disciplinas'            : initDisciplinas,
            'cursos'                 : initCursos,
            'coordenacoes'           : initCoordenacoes,
            'usuarios'               : initUsuarios,
            'folga_professor'        : initFolgas,
            'professores_disciplinas': initProfDisc,
            'cursos_disciplinas'     : initCursoDisc
        };
        if (inits[modulo]) inits[modulo]();
    });
}

/* ──────────────────────────────────────────
   UTILITÁRIOS PARTILHADOS
────────────────────────────────────────── */
// Toast
function toast(msg, tipo) {
    var c = document.getElementById('tc');
    if (!c) return;
    var d = document.createElement('div');
    d.className = 'tm ' + tipo;
    d.textContent = msg;
    c.appendChild(d);
    setTimeout(function(){ d.classList.add('show'); }, 10);
    setTimeout(function(){
        d.classList.remove('show');
        setTimeout(function(){ d.remove(); }, 280);
    }, 3500);
}

// Modal de confirmação
function abrirModal(id)  { document.getElementById(id).classList.add('on'); }
function fecharModal(id) { document.getElementById(id).classList.remove('on'); }

// Clicar fora do modal fecha-o
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('mov')) {
        e.target.classList.remove('on');
    }
});

// Animação de remoção de linha
function removerLinha(id, callback) {
    var linha = document.getElementById('l' + id);
    if (!linha) { if(callback) callback(); return; }
    linha.style.transition = 'opacity .3s';
    linha.style.opacity = '0';
    setTimeout(function() {
        linha.remove();
        if (callback) callback();
    }, 300);
}

// Chamar admin_ajax.php
function ajax(dados, callback) {
    var fd = new FormData();
    Object.keys(dados).forEach(function(k) { fd.append(k, dados[k]); });
    fetch('admin_ajax.php', { method: 'POST', body: fd })
        .then(function(r) { return r.json(); })
        .then(callback)
        .catch(function() { toast('❌ Erro de ligação ao servidor', 'e'); });
}

// Recarregar tbody via fragment
function recarregarTbody(fragmento, tbodyId) {
    fetch(fragmento)
        .then(function(r) { return r.text(); })
        .then(function(h) { document.getElementById(tbodyId).innerHTML = h; });
}

// Pesquisa em tabela
function pesquisar(inputId, tbodyId) {
    var v = document.getElementById(inputId).value.toLowerCase();
    document.querySelectorAll('#' + tbodyId + ' tr').forEach(function(tr) {
        tr.style.display = tr.textContent.toLowerCase().includes(v) ? '' : 'none';
    });
}

// Entrar em modo edição (mostra barre, troca btn)
function modoEdicao(nome, btnTexto) {
    document.getElementById('barreNome').textContent = nome;
    document.getElementById('barre').style.display = 'flex';
    document.getElementById('btnSalvar').textContent = btnTexto || '✏️ Actualizar';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Cancelar e limpar estado
function resetEstado(campos, btnTexto) {
    campos.forEach(function(id) {
        var el = document.getElementById(id);
        if (el) el.value = '';
    });
    var barre = document.getElementById('barre');
    if (barre) barre.style.display = 'none';
    var btn = document.getElementById('btnSalvar');
    if (btn) btn.textContent = btnTexto || '💾 Salvar';
}

/* ══════════════════════════════════════════════════════
   MÓDULO: PROFESSORES
══════════════════════════════════════════════════════ */
var _profDelId = null;

function initProfessores() {
    // Botão confirmar eliminar
    var btnOk = document.getElementById('mElimOk');
    if (btnOk) {
        btnOk.onclick = function() {
            if (!_profDelId) return;
            fecharModal('mElim');
            var id = _profDelId; _profDelId = null;
            var linha = document.getElementById('l' + id);
            if (linha) linha.style.opacity = '.4';
            ajax({ modulo: 'professores', acao: 'eliminar', id: id }, function(d) {
                if (d.status === 'ok') {
                    removerLinha(id);
                    toast('✅ Professor eliminado', 's');
                } else {
                    if (linha) linha.style.opacity = '1';
                    toast('❌ ' + d.msg, 'e');
                }
            });
        };
    }
}

function profSalvar() {
    var id    = document.getElementById('hId').value;
    var nome  = document.getElementById('fNome').value.trim();
    var carga = document.getElementById('fCarga').value;
    if (!nome) { toast('❌ Nome obrigatório', 'e'); return; }
    var btn = document.getElementById('btnSalvar'); btn.disabled = true;
    ajax({ modulo: 'professores', acao: id ? 'editar' : 'salvar', id: id, nome: nome, carga_maxima: carga }, function(d) {
        btn.disabled = false;
        if (d.status === 'ok') {
            toast('✅ ' + d.msg, 's');
            if (id) {
                var l = document.getElementById('l' + id);
                if (l) {
                    l.cells[0].innerHTML = '<span class="fw-semibold">' + nome + '</span>';
                    l.cells[1].innerHTML = '<span class="badge bg-secondary">' + carga + ' aulas</span>';
                }
            } else {
                recarregarTbody('prof_fragment.php', 'tbody');
            }
            profCancelar();
        } else { toast('❌ ' + d.msg, 'e'); }
    });
}

function profEditar(id, nome, carga) {
    document.getElementById('hId').value   = id;
    document.getElementById('fNome').value = nome;
    document.getElementById('fCarga').value = carga;
    modoEdicao(nome, '✏️ Actualizar');
}

function profConfirmar(id, nome) {
    _profDelId = id;
    document.getElementById('mElimTxt').textContent = 'Vai eliminar "' + nome + '".';
    abrirModal('mElim');
}

function profCancelar() {
    resetEstado(['hId', 'fNome'], '💾 Salvar');
    document.getElementById('fCarga').value = '25';
}

function profLimpar() { profCancelar(); }
function profPesquisar() { pesquisar('pesq', 'tbody'); }

/* ══════════════════════════════════════════════════════
   MÓDULO: DISCIPLINAS
══════════════════════════════════════════════════════ */
var _discDelId = null;

function initDisciplinas() {
    var btnOk = document.getElementById('mElimOk');
    if (btnOk) {
        btnOk.onclick = function() {
            if (!_discDelId) return;
            fecharModal('mElim');
            var id = _discDelId; _discDelId = null;
            var linha = document.getElementById('l' + id);
            if (linha) linha.style.opacity = '.4';
            ajax({ modulo: 'disciplinas', acao: 'eliminar', id: id }, function(d) {
                if (d.status === 'ok') { removerLinha(id); toast('✅ Eliminado', 's'); }
                else { if (linha) linha.style.opacity = '1'; toast('❌ ' + d.msg, 'e'); }
            });
        };
    }
}

function discSalvar() {
    var id    = document.getElementById('hId').value;
    var nome  = document.getElementById('fNome').value.trim();
    var carga = document.getElementById('fCarga').value;
    if (!nome) { toast('❌ Nome obrigatório', 'e'); return; }
    var btn = document.getElementById('btnSalvar'); btn.disabled = true;
    ajax({ modulo: 'disciplinas', acao: id ? 'editar' : 'salvar', id: id, nome: nome, carga_semanal: carga }, function(d) {
        btn.disabled = false;
        if (d.status === 'ok') {
            toast('✅ ' + d.msg, 's');
            if (id) {
                var l = document.getElementById('l' + id);
                if (l) {
                    l.cells[0].innerHTML = '<span class="fw-semibold">' + nome + '</span>';
                    l.cells[1].innerHTML = '<span class="badge bg-info text-dark">' + carga + ' tempos</span>';
                }
            } else { recarregarTbody('disc_fragment.php', 'tbody'); }
            discCancelar();
        } else { toast('❌ ' + d.msg, 'e'); }
    });
}

function discEditar(id, nome, carga) {
    document.getElementById('hId').value    = id;
    document.getElementById('fNome').value  = nome;
    document.getElementById('fCarga').value = carga;
    modoEdicao(nome, '✏️ Actualizar');
}

function discConfirmar(id, nome) {
    _discDelId = id;
    document.getElementById('mElimTxt').textContent = 'Vai eliminar "' + nome + '".';
    abrirModal('mElim');
}

function discCancelar() {
    resetEstado(['hId', 'fNome'], '💾 Salvar');
    document.getElementById('fCarga').value = '6';
}

function discPesquisar() { pesquisar('pesq', 'tbody'); }

/* ══════════════════════════════════════════════════════
   MÓDULO: CURSOS
══════════════════════════════════════════════════════ */
var _cursoDelId = null;

function initCursos() {
    var btnOk = document.getElementById('mElimOk');
    if (btnOk) {
        btnOk.onclick = function() {
            if (!_cursoDelId) return;
            fecharModal('mElim');
            var id = _cursoDelId; _cursoDelId = null;
            var linha = document.getElementById('l' + id);
            if (linha) linha.style.opacity = '.4';
            ajax({ modulo: 'cursos', acao: 'eliminar', id: id }, function(d) {
                if (d.status === 'ok') { removerLinha(id); toast('✅ Eliminado', 's'); }
                else { if (linha) linha.style.opacity = '1'; toast('❌ ' + d.msg, 'e'); }
            });
        };
    }
}

function cursoSalvar() {
    var id    = document.getElementById('hId').value;
    var nome  = document.getElementById('fNome').value.trim();
    var sigla = document.getElementById('fSigla').value.trim();
    var coo   = document.getElementById('fCoo').value;
    if (!nome || !sigla || !coo) { toast('❌ Preencha todos os campos', 'e'); return; }
    var btn = document.getElementById('btnSalvar'); btn.disabled = true;
    ajax({ modulo: 'cursos', acao: id ? 'editar' : 'salvar', id: id, nome: nome, sigla: sigla, id_coordenacao: coo }, function(d) {
        btn.disabled = false;
        if (d.status === 'ok') {
            toast('✅ ' + d.msg, 's');
            recarregarTbody('cursos_fragment.php', 'tbody');
            cursoCancelar();
        } else { toast('❌ ' + d.msg, 'e'); }
    });
}

function cursoEditar(id, nome, sigla, id_coo) {
    document.getElementById('hId').value    = id;
    document.getElementById('fNome').value  = nome;
    document.getElementById('fSigla').value = sigla;
    document.getElementById('fCoo').value   = id_coo;
    modoEdicao(nome, '✏️ Actualizar');
}

function cursoConfirmar(id, nome) {
    _cursoDelId = id;
    document.getElementById('mElimTxt').textContent = 'Vai eliminar o curso "' + nome + '".';
    abrirModal('mElim');
}

function cursoCancelar() {
    resetEstado(['hId', 'fNome', 'fSigla', 'fCoo'], '💾 Salvar');
}

function cursoPesquisar() { pesquisar('pesq', 'tbody'); }

/* ══════════════════════════════════════════════════════
   MÓDULO: COORDENAÇÕES
══════════════════════════════════════════════════════ */
var _coordDelId = null;

function initCoordenacoes() {
    var btnOk = document.getElementById('mElimOk');
    if (btnOk) {
        btnOk.onclick = function() {
            if (!_coordDelId) return;
            fecharModal('mElim');
            var id = _coordDelId; _coordDelId = null;
            var linha = document.getElementById('l' + id);
            if (linha) linha.style.opacity = '.4';
            ajax({ modulo: 'coordenacoes', acao: 'eliminar', id: id }, function(d) {
                if (d.status === 'ok') { removerLinha(id); toast('✅ Eliminado', 's'); }
                else { if (linha) linha.style.opacity = '1'; toast('❌ ' + d.msg, 'e'); }
            });
        };
    }
}

function coordSalvar() {
    var id   = document.getElementById('hId').value;
    var nome = document.getElementById('fNome').value.trim();
    if (!nome) { toast('❌ Nome obrigatório', 'e'); return; }
    var btn = document.getElementById('btnSalvar'); btn.disabled = true;
    ajax({ modulo: 'coordenacoes', acao: id ? 'editar' : 'salvar', id: id, nome: nome }, function(d) {
        btn.disabled = false;
        if (d.status === 'ok') {
            toast('✅ ' + d.msg, 's');
            if (id) {
                var l = document.getElementById('l' + id);
                if (l) l.cells[0].innerHTML = '<span class="fw-semibold">' + nome + '</span>';
            } else { recarregarTbody('coord_fragment.php', 'tbody'); }
            coordCancelar();
        } else { toast('❌ ' + d.msg, 'e'); }
    });
}

function coordEditar(id, nome) {
    document.getElementById('hId').value   = id;
    document.getElementById('fNome').value = nome;
    modoEdicao(nome, '✏️ Actualizar');
}

function coordConfirmar(id, nome) {
    _coordDelId = id;
    document.getElementById('mElimTxt').textContent = 'Vai eliminar "' + nome + '". Cursos associados impedem a eliminação.';
    abrirModal('mElim');
}

function coordCancelar() { resetEstado(['hId', 'fNome'], '💾 Salvar'); }
function coordPesquisar() { pesquisar('pesq', 'tbody'); }

/* ══════════════════════════════════════════════════════
   MÓDULO: UTILIZADORES
══════════════════════════════════════════════════════ */
var _userDelId = null;

function initUsuarios() {
    var btnOk = document.getElementById('mElimOk');
    if (btnOk) {
        btnOk.onclick = function() {
            if (!_userDelId) return;
            fecharModal('mElim');
            var id = _userDelId; _userDelId = null;
            var linha = document.getElementById('l' + id);
            if (linha) linha.style.opacity = '.4';
            ajax({ modulo: 'usuarios', acao: 'eliminar', id: id }, function(d) {
                if (d.status === 'ok') { removerLinha(id); toast('✅ Eliminado', 's'); }
                else { if (linha) linha.style.opacity = '1'; toast('❌ ' + d.msg, 'e'); }
            });
        };
    }
}

function userSalvar() {
    var id     = document.getElementById('hId').value;
    var nome   = document.getElementById('fNome').value.trim();
    var email  = document.getElementById('fEmail').value.trim();
    var senha  = document.getElementById('fSenha').value;
    var perfil = document.getElementById('fPerfil').value;
    if (!nome || !email) { toast('❌ Nome e email obrigatórios', 'e'); return; }
    if (!id && senha.length < 6) { toast('❌ A senha deve ter pelo menos 6 caracteres', 'e'); return; }
    var btn = document.getElementById('btnSalvar'); btn.disabled = true;
    var dados = { modulo: 'usuarios', acao: id ? 'editar' : 'salvar', id: id, nome: nome, email: email, perfil: perfil };
    if (id) { dados.nova_senha = senha; } else { dados.senha = senha; }
    ajax(dados, function(d) {
        btn.disabled = false;
        if (d.status === 'ok') {
            toast('✅ ' + d.msg, 's');
            recarregarTbody('users_fragment.php', 'tbody');
            userCancelar();
        } else { toast('❌ ' + d.msg, 'e'); }
    });
}

function userEditar(id, nome, email, perfil) {
    document.getElementById('hId').value     = id;
    document.getElementById('fNome').value   = nome;
    document.getElementById('fEmail').value  = email;
    document.getElementById('fPerfil').value = perfil;
    document.getElementById('fSenha').value  = '';
    var aviso = document.getElementById('aviso-senha');
    var label = document.getElementById('lblSenha');
    if (aviso) aviso.style.display = 'block';
    if (label) label.textContent = '(opcional)';
    modoEdicao(nome, '✏️ Actualizar');
}

function userConfirmar(id, nome) {
    _userDelId = id;
    document.getElementById('mElimTxt').textContent = 'Vai eliminar o utilizador "' + nome + '".';
    abrirModal('mElim');
}

function userCancelar() {
    resetEstado(['hId', 'fNome', 'fEmail', 'fSenha'], '💾 Salvar');
    var el = document.getElementById('fPerfil');
    if (el) el.value = 'coordenador';
    var aviso = document.getElementById('aviso-senha');
    var label = document.getElementById('lblSenha');
    if (aviso) aviso.style.display = 'none';
    if (label) label.textContent = '(obrigatória)';
}

function userPesquisar() { pesquisar('pesq', 'tbody'); }

/* ══════════════════════════════════════════════════════
   MÓDULO: FOLGAS
══════════════════════════════════════════════════════ */
var _folgaDelId = null;

function initFolgas() {
    var btnOk = document.getElementById('mElimOk');
    if (btnOk) {
        btnOk.onclick = function() {
            if (!_folgaDelId) return;
            fecharModal('mElim');
            var id = _folgaDelId; _folgaDelId = null;
            var linha = document.getElementById('l' + id);
            if (linha) linha.style.opacity = '.4';
            ajax({ modulo: 'folgas', acao: 'eliminar', id: id }, function(d) {
                if (d.status === 'ok') { removerLinha(id); toast('✅ Folga removida', 's'); }
                else { if (linha) linha.style.opacity = '1'; toast('❌ ' + d.msg, 'e'); }
            });
        };
    }
}

function folgaSalvar() {
    var prof = document.getElementById('fProf').value;
    var dia  = document.getElementById('fDia').value;
    if (!prof || !dia) { toast('❌ Seleccione professor e dia', 'e'); return; }
    ajax({ modulo: 'folgas', acao: 'salvar', id_professor: prof, dia_semana: dia }, function(d) {
        if (d.status === 'ok') {
            toast('✅ ' + d.msg, 's');
            recarregarTbody('folga_fragment.php', 'tbody');
            folgaLimpar();
        } else { toast('❌ ' + d.msg, 'e'); }
    });
}

function folgaConfirmar(id, prof, dia) {
    _folgaDelId = id;
    document.getElementById('mElimTxt').textContent = 'Remover folga de "' + prof + '" na "' + dia + '".';
    abrirModal('mElim');
}

function folgaLimpar() {
    var p = document.getElementById('fProf'); if (p) p.value = '';
    var d = document.getElementById('fDia');  if (d) d.value = '';
}

function folgaPesquisar() { pesquisar('pesq', 'tbody'); }

/* ══════════════════════════════════════════════════════
   MÓDULO: PROFESSOR-DISCIPLINA
══════════════════════════════════════════════════════ */
var _pdDelId = null;

function initProfDisc() {
    var btnOk = document.getElementById('mElimOk');
    if (btnOk) {
        btnOk.onclick = function() {
            if (!_pdDelId) return;
            fecharModal('mElim');
            var id = _pdDelId; _pdDelId = null;
            var linha = document.getElementById('l' + id);
            if (linha) linha.style.opacity = '.4';
            ajax({ modulo: 'prof_disc', acao: 'eliminar', id: id }, function(d) {
                if (d.status === 'ok') { removerLinha(id); toast('✅ Removido', 's'); }
                else { if (linha) linha.style.opacity = '1'; toast('❌ ' + d.msg, 'e'); }
            });
        };
    }
}

function pdSalvar() {
    var prof = document.getElementById('fProf').value;
    var disc = document.getElementById('fDisc').value;
    if (!prof || !disc) { toast('❌ Seleccione professor e disciplina', 'e'); return; }
    ajax({ modulo: 'prof_disc', acao: 'salvar', id_professor: prof, id_disciplina: disc }, function(d) {
        if (d.status === 'ok') {
            toast('✅ ' + d.msg, 's');
            recarregarTbody('profdisc_fragment.php', 'tbody');
            document.getElementById('fProf').value = '';
            document.getElementById('fDisc').value = '';
        } else { toast('❌ ' + d.msg, 'e'); }
    });
}

function pdConfirmar(id, prof, disc) {
    _pdDelId = id;
    document.getElementById('mElimTxt').textContent = 'Remover "' + disc + '" de "' + prof + '".';
    abrirModal('mElim');
}

function pdPesquisar() { pesquisar('pesq', 'tbody'); }

/* ══════════════════════════════════════════════════════
   MÓDULO: CURSO-DISCIPLINA
══════════════════════════════════════════════════════ */
var _cdDelId = null;

function initCursoDisc() {
    var btnOk = document.getElementById('mElimOk');
    if (btnOk) {
        btnOk.onclick = function() {
            if (!_cdDelId) return;
            fecharModal('mElim');
            var id = _cdDelId; _cdDelId = null;
            var linha = document.getElementById('l' + id);
            if (linha) linha.style.opacity = '.4';
            ajax({ modulo: 'curso_disc', acao: 'eliminar', id: id }, function(d) {
                if (d.status === 'ok') { removerLinha(id); toast('✅ Removido', 's'); }
                else { if (linha) linha.style.opacity = '1'; toast('❌ ' + d.msg, 'e'); }
            });
        };
    }
}

function cdSalvar() {
    var curso = document.getElementById('fCurso').value;
    var disc  = document.getElementById('fDisc').value;
    if (!curso || !disc) { toast('❌ Seleccione curso e disciplina', 'e'); return; }
    ajax({ modulo: 'curso_disc', acao: 'salvar', id_curso: curso, id_disciplina: disc }, function(d) {
        if (d.status === 'ok') {
            toast('✅ ' + d.msg, 's');
            recarregarTbody('cursodisc_fragment.php', 'tbody');
            document.getElementById('fCurso').value = '';
            document.getElementById('fDisc').value  = '';
        } else { toast('❌ ' + d.msg, 'e'); }
    });
}

function cdConfirmar(id, curso, disc) {
    _cdDelId = id;
    document.getElementById('mElimTxt').textContent = 'Remover "' + disc + '" do curso "' + curso + '".';
    abrirModal('mElim');
}

function cdPesquisar() { pesquisar('pesq', 'tbody'); }