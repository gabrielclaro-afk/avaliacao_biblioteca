<?php

declare(strict_types=1);

class Livro{
    private ?int $codigo;
    private string $titulo;
    private string $autor;
    private int $anoPublicacao;
    private int $quantidadeDisponivel;

    public function __construct(string $titulo, string $autor, int $anoPublicacao, int $quantidadeDisponivel, ?int $codigo = null){
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->anoPublicacao = $anoPublicacao;
        $this->quantidadeDisponivel = $quantidadeDisponivel;
        $this->codigo = $codigo;
    }

    public function getCodigo(): ?int{
        return $this->codigo;
    }

    public function getTitulo(): string{
        return $this->titulo;
    }

    public function getAutor(): string{
        return $this->autor;
    }

    public function getAnoPublicacao(): int{
        return $this->anoPublicacao;

    }

    public function getQuantidadeDisponivel(): int{
        return $this->quantidadeDisponivel;
    }

    public function estaDisponivel(): bool{
        return $this->quantidadeDisponivel > 0;
    }

    public function getResumo(): string{
        return "{$this->titulo} - {$this->autor} ({$this->anoPublicacao})";
    }
  
}
?>