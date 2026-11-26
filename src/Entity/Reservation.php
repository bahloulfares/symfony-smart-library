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

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $creLe = null;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $expireLe = null;

    #[ORM\ManyToOne(inversedBy: 'reservations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Livre $livre = null;

    #[ORM\ManyToOne(inversedBy: 'reservations')]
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

    public function setCreLe(\DateTimeInterface $creLe): static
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

    public function getEtudiant(): ?Utilisateur
    {
        return $this->etudiant;
    }

    public function setEtudiant(?Utilisateur $etudiant): static
    {
        $this->etudiant = $etudiant;

        return $this;
    }
}