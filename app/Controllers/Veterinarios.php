<?php

namespace App\Controllers;

use App\Models\VeterinarioModel;

class Veterinarios extends BaseController
{
    public function index()
    {
        $model = new VeterinarioModel();
        // Inclui os excluídos (exclusão lógica), que aparecem no fim como desativados
        $data['veterinarios'] = $model->withDeleted()
            ->orderBy('deleted_at IS NOT NULL', 'ASC', false)
            ->orderBy('id', 'ASC')
            ->findAll();
        return view('veterinarios/index', $data);
    }

    public function create()
    {
        return view('veterinarios/create');
    }

    public function store()
    {
        $model = new VeterinarioModel();
        $model->save($this->request->getPost());
        return redirect()->to('/veterinarios')->with('success', 'Veterinário cadastrado com sucesso!');
    }

    public function edit($id)
    {
        $model = new VeterinarioModel();
        $data['veterinario'] = $model->find($id);
        return view('veterinarios/edit', $data);
    }

    public function update($id)
    {
        $model = new VeterinarioModel();
        $model->update($id, $this->request->getPost());
        return redirect()->to('/veterinarios')->with('success', 'Veterinário atualizado com sucesso!');
    }

    public function delete($id)
    {
        $model = new VeterinarioModel();
        $model->delete($id);
        return redirect()->to('/veterinarios')->with('success', 'Veterinário removido com sucesso!');
    }

    public function reativar($id)
    {
        $model = new VeterinarioModel();

        if (!$model->onlyDeleted()->find($id)) {
            return redirect()->to('/veterinarios')->with('error', 'Veterinário desativado não encontrado.');
        }

        if (!$model->reativar((int) $id)) {
            return redirect()->to('/veterinarios')->with('error', 'Não foi possível reativar o veterinário.');
        }

        return redirect()->to('/veterinarios')->with('success', 'Veterinário reativado com sucesso!');
    }
}
