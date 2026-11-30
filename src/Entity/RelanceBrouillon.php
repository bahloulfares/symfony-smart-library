<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\RelanceBrouillonRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RelanceBrouillonRepository::class)]
class RelanceBrouillon
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Emprunt $emprunt = null;

    #[ORM\Column(length: 255)]
    private ?string $objet = null;

    #[ORM\Column(type: 'text')]
    private ?string $corps = null;

    /** EN_ATTENTE | VALIDEE | REJETEE | ENVOYEE */
    #[ORM\Column(length: 20)]
    private ?string $statut = 'EN_ATTENTE';

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $creeLe = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $valideLe = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    private ?User $validePar = null;

    public function __construct()
    {
        $this->creeLe = new \DateTimeImmutable();
        $this->statut = 'EN_ATTENTE';
    }

    public function getId(): ?int { return $this->id; }

    public function getEmprunt(): ?Emprunt { return $this->emprunt; }
    public function setEmprunt(?Emprunt $emprunt): static
    {
        $this->emprunt = $emprunt;
        return $this;
    }

    public function getObjet(): ?string { return $this->objet; }
    public function setObjet(string $objet): static
    {
        $this->objet = $objet;
        return $this;
    }

    public function getCorps(): ?string { return $this->corps; }
    public function setCorps(string $corps): static
    {
        $this->corps = $corps;
        return $this;
    }

    public function getStatut(): ?string { return $this->statut; }
    public function setStatut(string $statut): static
    {
        $this->statut = $statut;
        return $this;
    }

    public function getCreeLe(): ?\DateTimeImmutable { return $this->creeLe; }

    public function getValideLe(): ?\DateTimeImmutable { return $this->valideLe; }
    public function setValideLe(\DateTimeImmutable $valideLe): static
    {
        $this->valideLe = $valideLe;
        return $this;
    }

    public function getValidePar(): ?User { return $this->validePar; }
    public function setValidePar(?User $validePar): static
    {
        $this->validePar = $validePar;
        return $this;
    }
}
