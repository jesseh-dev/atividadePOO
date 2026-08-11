<?php

class GerenciadorDeContatos
{
    private $contatos = [];

    public function adicionarContato($nome, $email, $telefone)
    {
        $contato = new Contato($nome, $email, $telefone);
        $this->contatos[] = $contato;
    }

    public function getContatos()
    {
        return $this->contatos;
    }

    public function deletarContato($indice)
    {
        if (isset($this->contatos[$indice])) {
            array_splice($this->contatos, $indice, 1);
        }
    }

    public function atualizarContato($indice, $nome, $email, $telefone)
    {
        if (isset($this->contatos[$indice])) {
            $this->contatos[$indice]->setNome($nome);
            $this->contatos[$indice]->setEmail($email);
            $this->contatos[$indice]->setTelefone($telefone);

            return true;
        }

        return false;
    }
    public function buscarContatos($nome)
{
    $resultado = [];

    foreach ($this->contatos as $contato) {
        if (stripos($contato->getNome(), $nome) !== false) {
            $resultado[] = $contato;
        }
    }

    return $resultado;
}
    public function contarContatos()
{
    return count($this->contatos);
}
}