<?php

namespace App\Models;

use CodeIgniter\Model;

class VeterinarioModel extends Model
{
    protected $table = 'veterinarios';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nome',
        'crmv',
        'registro_mapa',
        'telefone',
        'email',
        'especialidade',
        'observacoes'
    ];
    protected $useTimestamps = true;
    protected $useSoftDeletes   = true;

    /**
     * Desfaz a exclusão lógica do veterinário.
     */
    public function reativar(int $id): bool
    {
        // deleted_at fica fora de allowedFields para não ser alterado por formulários
        $ok = $this->protect(false)->update($id, ['deleted_at' => null]);
        $this->protect(true);

        return $ok;
    }

    /**
     * Lista para os selects: veterinários ativos e, ao editar um registro
     * existente, também o veterinário já vinculado a ele, mesmo que excluído.
     */
    public function listarParaSelecao($veterinarioAtualId = null): array
    {
        if (empty($veterinarioAtualId)) {
            return $this->findAll();
        }

        return $this->withDeleted()
            ->groupStart()
                ->where('veterinarios.deleted_at', null)
                ->orWhere('veterinarios.id', $veterinarioAtualId)
            ->groupEnd()
            ->findAll();
    }
}
