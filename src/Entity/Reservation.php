<?php

namespace App\Entity;

use App\Repository\ReservationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ReservationRepository::class)]
class Reservation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20)]
    private ?string $statut = null;

    #[ORM\Column(name: 'cree_le', type: 'datetime_immutable')]
    private ?\DateTimeImmutable $creLe = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $expireLe = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Livre $livre = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $etudiant = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getCreLe(): ?\DateTimeInterface
    {
        return $this->creLe;
    }

    public function getCreeLe(): ?\DateTimeInterface
    {
        return $this->creLe;
    }

    public function setCreLe(\DateTimeInterface $creLe): static
    {
        $this->creLe = $creLe;

        return $this;
    }

    public function setCreeLe(\DateTimeInterface $creLe): static
    {
        $this->creLe = $creLe;

        return $this;
    }

    public function getExpireLe(): ?\DateTimeInterface
    {
        return $this->expireLe;
    }

    public function setExpireLe(\DateTimeInterface $expireLe): static
    {
        $this->expireLe = $expireLe;

        return $this;
    }

    public function getLivre(): ?Livre
    {
        return $this->livre;
    }

    public function setLivre(?Livre $livre): static
    {
        $this->livre = $livre;

        return $this;
    }

    public function getEtudiant(): ?User
    {
        return $this->etudiant;
    }

    public function setEtudiant(?User $etudiant): static
    {
        $this->etudiant = $etudiant;

        return $this;
    }
}