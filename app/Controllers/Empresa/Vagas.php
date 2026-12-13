<?php

namespace App\Controllers\Empresa;

use App\Controllers\BaseController;

class Vagas extends BaseController{
    private function empresa_atualmente_logada(): ?object{
        $idUsuario = service('session')->get('id');
        if(!$idUsuario){
            return null;
        }
        return model('EmpresaModel')
            ->where('id_usuario', $idUsuario)
            ->first();
    }

    public function mostra_somente_vagas_da_empresa_cadastrada()
    {
        $empresa = $this->empresa_atualmente_logada();

        if (!$empresa){
            return redirect()->to('empresa');
        }
        $vagaModel = model('VagaModel');
        $dados['vagas'] = $vagaModel
            ->where('id_empresa', $empresa->id)
            ->findAll();
        return view('empresa/vagas', $dados);
    }

    public function formDaVaga_e_publicacaoDaVaga(){
        $empresa = $this->empresa_atualmente_logada();
        if(!$empresa){
            return redirect()->to('empresa');
        }
        $dados = [
            'msg' => '',
            'vaga' => null
        ];
        if($this->request->is('post')){
            $dadosDaVaga = [
                'id_empresa' => $empresa->id,
                'titulo' => $this->request->getPost('titulo'),
                'descricao' => $this->request->getPost('descricao'),
                'status' => 'Aberta'
            ];
            $salario = $this->request->getPost('salario');
            if ($salario !== null && $salario !== '') {
                $dadosDaVaga['salario'] = $salario;
            }
            $vagaModel = model('VagaModel');
            if ($vagaModel->insert($dadosDaVaga)){
                return redirect()->to('empresa/vagas')
                    ->with('msg', 'Vaga cadastrada!');
            }
            // aq é pra manter os dados pra view continuar apresentando, eu acho
            $dados['vaga'] = (object) $dadosDaVaga;
            $dados['msg'] = implode(' ', $vagaModel->errors())
                ?: 'Não deu pra cadastrar não, to cansado.';
        }
        return view('empresa/vagas_form', $dados);
    }

    public function editar_vaga_postada($id){
        $empresa = $this->empresa_atualmente_logada();
        if(!$empresa){
            return redirect()->to('empresa');
        }
        $vagaModel = model('VagaModel');
        $vaga = $vagaModel
            ->where('id', $id)
            ->where('id_empresa', $empresa->id)
            ->first();
        if(!$vaga){
            return redirect()->to('empresa/vagas')
                ->with('msg', 'Ta vendo coisa? Essa vaga não existe mn??? tipo que tipo an?');
        }
        $dados = [
            'msg' => '',
            'vaga' => $vaga,
        ];
        if($this->request->is('post')){
            $dadosDaVaga = [
                'titulo' => $this->request->getPost('titulo'),
                'descricao' => $this->request->getPost('descricao'),
            ];
            $salario = $this->request->getPost('salario');
            if ($salario !== null && $salario !== '') {
                $dadosDaVaga['salario'] = $salario;
            }
            if ($vagaModel->update($id, $dadosDaVaga)) {
                return redirect()->to('empresa/vagas')
                    ->with('msg', 'Pronto zé, atualizou');
            }
            $dados['vaga'] = (object) array_merge((array) $vaga, $dadosDaVaga);
            $dados['msg'] = implode(' ', $vagaModel->errors())
                ?: 'Não foi aqui não mn KKKKKKKKKKK.(Não foi possível atualizar a vaga)';
        }
        return view('empresa/vagas_form', $dados);
    }

    public function excluir_vaga_se_nao_tiver_nenhuma_candidatura($id){
        $empresa = $this->empresa_atualmente_logada();
        if(!$empresa){
            return redirect()->to('empresa');
        }
        $vagaModel = model('VagaModel');
        $vaga = $vagaModel
            ->where('id', $id)
            ->where('id_empresa', $empresa->id)
            ->first();
        if(!$vaga) {
            return redirect()->to('empresa/vagas')
                ->with('msg', 'Achei vaga sua não KKKKKKKK');
        }
        $candidaturaModel = model('CandidaturaModel');
        $temCandidaturaNaVaga = $candidaturaModel
            ->where('id_vaga', $id)
            ->countAllResults() > 0;
        if($temCandidaturaNaVaga){
            return redirect()->to('empresa/vagas')
                ->with('msg', 'Tem candidatura ze, como vai excluir assim? tststs');
        }
        if($vagaModel->delete($id)){
            return redirect()->to('empresa/vagas')
                ->with('msg', 'Ja era a vaga, empresa pobre');
        }
        return redirect()->to('empresa/vagas')
            ->with('msg', 'Não deu não KKKKKKKKKKK.');

    }

}