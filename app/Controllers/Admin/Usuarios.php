<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Usuarios extends BaseController
{
    public function index()
    {
        $usuarioModel = model('UsuarioModel');

        $dados['usuarios'] = $usuarioModel
            ->select('id, nome, usuario, tipo')
            ->orderBy('id', 'ASC')
            ->findAll();

        return view('admin/usuarios', $dados);
    }

    public function inserir()
    {
        $dados = [
            'msg' => '',
            'formulario' => (object) []
        ];

        if (!$this->request->is('post')) {
            return view('admin/usuarios_form', $dados);
        }

        $formulario = $this->request->getPost();
        $dados['formulario'] = (object) $formulario;

        $tipo = $formulario['tipo'] ?? '';

        if (!in_array($tipo, ['admin', 'empresa', 'candidato'], true)) {
            $dados['msg'] = 'Selecione um tipo de usuário válido.';
            return view('admin/usuarios_form', $dados);
        }

        $dadosUsuario = [
            'nome' => trim((string) ($formulario['nome'] ?? '')),
            'usuario' => trim((string) ($formulario['usuario'] ?? '')),
            'senha' => (string) ($formulario['senha'] ?? ''),
            'tipo' => $tipo
        ];

        $usuarioModel = model('UsuarioModel');

        if ($usuarioModel->where('usuario', $dadosUsuario['usuario'])->first()) {
            $dados['msg'] = 'Esse nome de usuário já está cadastrado.';
            return view('admin/usuarios_form', $dados);
        }

        $perfilModel = null;
        $dadosPerfil = [];

        if ($tipo === 'candidato') {
            $email = trim((string) ($formulario['email_candidato'] ?? ''));
            $perfilModel = model('CandidatoModel');

            if ($email !== '' && $perfilModel->where('email', $email)->first()) {
                $dados['msg'] = 'Esse e-mail já está cadastrado para outro candidato.';
                return view('admin/usuarios_form', $dados);
            }

            $dadosPerfil = [
                'nome' => $dadosUsuario['nome'],
                'email' => $email,
                'telefone' => trim((string) ($formulario['telefone'] ?? ''))
            ];
        } elseif ($tipo === 'empresa') {
            $cnpj = trim((string) ($formulario['cnpj'] ?? ''));
            $perfilModel = model('EmpresaModel');

            if ($cnpj !== '' && $perfilModel->where('cnpj', $cnpj)->first()) {
                $dados['msg'] = 'Esse CNPJ já está cadastrado para outra empresa.';
                return view('admin/usuarios_form', $dados);
            }

            $dadosPerfil = [
                'nome' => $dadosUsuario['nome'],
                'cnpj' => $cnpj,
                'email' => trim((string) ($formulario['email_empresa'] ?? '')),
                'cidade' => trim((string) ($formulario['cidade'] ?? ''))
            ];
        }

        $db = \Config\Database::connect();

        if (!$db->transBegin()) {
            $dados['msg'] = 'Não foi possível iniciar o cadastro.';
            return view('admin/usuarios_form', $dados);
        }

        $idUsuario = $usuarioModel->insert($dadosUsuario);

        if (!$idUsuario) {
            $db->transRollback();

            $erros = $usuarioModel->errors();
            $dados['msg'] = $erros
                ? implode(' ', $erros)
                : 'Não foi possível criar a conta.';

            return view('admin/usuarios_form', $dados);
        }

        $perfilCriado = true;
        $errosPerfil = [];

        if ($perfilModel !== null) {
            $dadosPerfil['id_usuario'] = $idUsuario;
            $perfilCriado = $perfilModel->insert($dadosPerfil);
            $errosPerfil = $perfilModel->errors();
        }

        if (!$perfilCriado || !$db->transStatus()) {
            $db->transRollback();

            $dados['msg'] = $errosPerfil
                ? implode(' ', $errosPerfil)
                : 'Não foi possível criar o perfil. O cadastro foi cancelado.';

            return view('admin/usuarios_form', $dados);
        }

        if (!$db->transCommit()) {
            $db->transRollback();
            $dados['msg'] = 'Não foi possível confirmar o cadastro.';
            return view('admin/usuarios_form', $dados);
        }

        return redirect()->to('admin/usuarios')
            ->with('msg', 'Usuário cadastrado com sucesso.');
    }
    public function editar($id)
    {
        $usuarioModel = model('UsuarioModel');
        $usuario = $usuarioModel->find($id);

        if (!$usuario) {
            return redirect()->to('admin/usuarios')
                ->with('msg', 'Usuário não encontrado.');
        }

        $perfilModel = null;
        $perfil = null;

        if ($usuario->tipo === 'candidato') {
            $perfilModel = model('CandidatoModel');
            $perfil = $perfilModel->where('id_usuario', $id)->first();
        } elseif ($usuario->tipo === 'empresa') {
            $perfilModel = model('EmpresaModel');
            $perfil = $perfilModel->where('id_usuario', $id)->first();
        }

        $formulario = [
            'nome' => $usuario->nome,
            'usuario' => $usuario->usuario,
            'tipo' => $usuario->tipo,
            'email_candidato' => $perfil->email ?? '',
            'telefone' => $perfil->telefone ?? '',
            'cnpj' => $perfil->cnpj ?? '',
            'email_empresa' => $perfil->email ?? '',
            'cidade' => $perfil->cidade ?? ''
        ];

        $dados = [
            'msg' => '',
            'formulario' => (object) $formulario,
            'modoEdicao' => true,
            'usuarioId' => $id,
            'perfilVinculado' => $perfil !== null
        ];

        if (!$this->request->is('post')) {
            return view('admin/usuarios_form', $dados);
        }

        $entrada = $this->request->getPost();
        $formulario = array_merge($formulario, $entrada);
        $formulario['tipo'] = $usuario->tipo;
        $dados['formulario'] = (object) $formulario;

        $nome = trim((string) ($entrada['nome'] ?? ''));
        $nomeUsuario = trim((string) ($entrada['usuario'] ?? ''));
        $novaSenha = (string) ($entrada['senha'] ?? '');

        $usuarioDuplicado = $usuarioModel
            ->where('usuario', $nomeUsuario)
            ->first();

        if ($usuarioDuplicado && (int) $usuarioDuplicado->id !== (int) $id) {
            $dados['msg'] = 'Esse nome de usuário já está cadastrado.';
            return view('admin/usuarios_form', $dados);
        }

        if ($novaSenha !== '' && strlen($novaSenha) < 8) {
            $dados['msg'] = 'A nova senha precisa ter pelo menos 8 caracteres.';
            return view('admin/usuarios_form', $dados);
        }

        $dadosUsuario = [
            'nome' => $nome,
            'usuario' => $nomeUsuario,
            'senha' => $novaSenha === ''
                ? $usuario->senha
                : password_hash($novaSenha, PASSWORD_DEFAULT),
            'tipo' => $usuario->tipo
        ];

        $dadosPerfil = [];

        if ($perfilModel !== null && $perfil !== null) {
            if ($usuario->tipo === 'candidato') {
                $email = trim((string) ($entrada['email_candidato'] ?? ''));
                $perfilDuplicado = $perfilModel->where('email', $email)->first();

                if ($perfilDuplicado && (int) $perfilDuplicado->id !== (int) $perfil->id) {
                    $dados['msg'] = 'Esse e-mail já está cadastrado para outro candidato.';
                    return view('admin/usuarios_form', $dados);
                }

                $dadosPerfil = [
                    'nome' => $nome,
                    'email' => $email,
                    'telefone' => trim((string) ($entrada['telefone'] ?? ''))
                ];
            } else {
                $cnpj = trim((string) ($entrada['cnpj'] ?? ''));
                $perfilDuplicado = $perfilModel->where('cnpj', $cnpj)->first();

                if ($perfilDuplicado && (int) $perfilDuplicado->id !== (int) $perfil->id) {
                    $dados['msg'] = 'Esse CNPJ já está cadastrado para outra empresa.';
                    return view('admin/usuarios_form', $dados);
                }

                $dadosPerfil = [
                    'nome' => $nome,
                    'cnpj' => $cnpj,
                    'email' => trim((string) ($entrada['email_empresa'] ?? '')),
                    'cidade' => trim((string) ($entrada['cidade'] ?? ''))
                ];
            }
        }

        $db = \Config\Database::connect();

        if (!$db->transBegin()) {
            $dados['msg'] = 'Não foi possível iniciar a edição.';
            return view('admin/usuarios_form', $dados);
        }

        if (!$usuarioModel->update($id, $dadosUsuario)) {
            $db->transRollback();

            $erros = $usuarioModel->errors();
            $dados['msg'] = $erros
                ? implode(' ', $erros)
                : 'Não foi possível atualizar a conta.';

            return view('admin/usuarios_form', $dados);
        }

        $perfilAtualizado = true;
        $errosPerfil = [];

        if ($perfilModel !== null && $perfil !== null) {
            $perfilAtualizado = $perfilModel->update($perfil->id, $dadosPerfil);
            $errosPerfil = $perfilModel->errors();
        }

        if (!$perfilAtualizado || !$db->transStatus()) {
            $db->transRollback();

            $dados['msg'] = $errosPerfil
                ? implode(' ', $errosPerfil)
                : 'Não foi possível atualizar o perfil. Nenhuma alteração foi confirmada.';

            return view('admin/usuarios_form', $dados);
        }

        if (!$db->transCommit()) {
            $db->transRollback();
            $dados['msg'] = 'Não foi possível confirmar a edição.';
            return view('admin/usuarios_form', $dados);
        }

        return redirect()->to('admin/usuarios')
            ->with('msg', 'Usuário atualizado com sucesso.');
    }
    public function excluir($id)
    {
        $usuarioModel = model('UsuarioModel');
        $usuario = $usuarioModel->find($id);

        if (!$usuario) {
            return redirect()->to('admin/usuarios')
                ->with('msg', 'Usuário não encontrado.');
        }

        if (!in_array($usuario->tipo, ['admin', 'empresa', 'candidato'], true)) {
            return redirect()->to('admin/usuarios')
                ->with('msg', 'Tipo de usuário não reconhecido; a conta não foi excluída.');
        }

        $idUsuarioLogado = service('session')->get('id');

        if (
            $usuario->tipo === 'admin'
            && (int) $usuario->id === (int) $idUsuarioLogado
        ) {
            return redirect()->to('admin/usuarios')
                ->with('msg', 'Você não pode excluir a própria conta admin.');
        }

        $db = \Config\Database::connect();

        if (!$db->transBegin()) {
            return redirect()->to('admin/usuarios')
                ->with('msg', 'Não foi possível iniciar a exclusão.');
        }

        $ok = true;
        $mensagem = 'Conta excluída.';

        if ($usuario->tipo === 'admin') {
            $totalAdmins = $db->table('usuarios')
                ->where('tipo', 'admin')
                ->countAllResults();

            if ($totalAdmins <= 1) {
                $db->transRollback();

                return redirect()->to('admin/usuarios')
                    ->with('msg', 'Não é possível excluir o último admin.');
            }
        } elseif ($usuario->tipo === 'candidato') {
            $candidatoModel = model('CandidatoModel');
            $candidato = $candidatoModel
                ->where('id_usuario', $id)
                ->first();

            if ($candidato) {
                $ok = $db->table('candidaturas')
                    ->where('id_candidato', $candidato->id)
                    ->delete();

                if ($ok) {
                    $ok = $candidatoModel->delete($candidato->id);
                }
            }

            $mensagem = 'Conta, perfil de candidato e candidaturas excluídos.';
        } elseif ($usuario->tipo === 'empresa') {
            $empresaModel = model('EmpresaModel');
            $empresa = $empresaModel
                ->where('id_usuario', $id)
                ->first();

            if ($empresa) {
                $vagas = $db->table('vagas')
                    ->select('id')
                    ->where('id_empresa', $empresa->id)
                    ->get()
                    ->getResultArray();

                $idsVagas = array_column($vagas, 'id');

                if (!empty($idsVagas)) {
                    $ok = $db->table('candidaturas')
                        ->whereIn('id_vaga', $idsVagas)
                        ->where('status !=', 'Aprovada')
                        ->update(['status' => 'Rejeitada']);

                    if ($ok) {
                        $ok = $db->table('vagas')
                            ->where('id_empresa', $empresa->id)
                            ->delete();
                    }
                }

                if ($ok) {
                    $ok = $empresaModel->delete($empresa->id);
                }
            }

            $mensagem = 'Conta e perfil da empresa excluídos. Candidaturas preservadas; as não aprovadas foram rejeitadas.';
        }

        if ($ok) {
            $ok = $usuarioModel->delete($id);
        }

        if (!$ok || !$db->transStatus()) {
            $db->transRollback();

            return redirect()->to('admin/usuarios')
                ->with('msg', 'Não foi possível excluir a conta; nenhuma alteração foi confirmada.');
        }

        if (!$db->transCommit()) {
            $db->transRollback();

            return redirect()->to('admin/usuarios')
                ->with('msg', 'Não foi possível confirmar a exclusão.');
        }

        return redirect()->to('admin/usuarios')->with('msg', $mensagem);
    }
}