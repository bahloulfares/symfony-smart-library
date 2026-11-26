<?php

namespace App\Entity;

use App\Repository\LivreRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=LivreRepository::class)
 * @ORM\Table(name="livre")
 */
class Livre
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column
     */
    private ?int $id = null;

    /**
     * @ORM\Column(length=200)
     */
    private ?string $titre = null;

    /**
     * @ORM\Column(length=13, unique=true)
     */
    private ?string $isbn = null;

    /**
     * @ORM\Column
     */
    private ?int $anneePublication = null;

    /**
     * @ORM\Column(type="text", nullable=true)
     */
    private ?string $resume = null;

    /**
     * @ORM\Column
     */
    private ?int $quantite = null; // nombre d'exemplaires

    /**
     * @ORM\ManyToOne(inversedBy="livres")
     * @ORM\JoinColumn(nullable=false)
     */
    private ?Categorie $categorie = null;

    /**
     * @ORM\ManyToOne(inversedBy="livres")
     * @ORM\JoinColumn(nullable=false)
     */
    private ?Editeur $editeur = null;

    /**
     * @ORM\ManyToMany(inversedBy="livres")
     * @ORM\JoinTable(name="livre_auteur")
     */
    private ?Collection $auteurs;

    public function __construct()
    {
        $this->auteurs = new \Doctrine\Common\Collections\ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getIsbn(): ?string
    {
        return $this->isbn;
    }

    public function setIsbn(string $isbn): static
    {
        $this->isbn = $isbn;

        return $this;
    }

    public function getAnneePublication(): ?int
    {
        return $this->anneePublication;
    }

    public function setAnneePublication(int $anneePublication): static
    {
        $this->anneePublication = $anneePublication;

        return $this;
    }

    public function getResume(): ?string
    {
        return $this->resume;
    }

    public function setResume(?string $resume): static
    {
        $this->resume = $resume;

        return $this;
    }

    public function getQuantite(): ?int
    {
        return $this->quantite;
    }

    public function setQuantite(int $quantite): static
    {
        $this->quantite = $quantite;

        return $this;
    }

    public function getCategorie(): ?Categorie
    {
        return $this->categorie;
    }

    public function setCategorie(?Categorie $categorie): static
    {
        $this->categorie = $categorie;

        return $this;
    }

    public function getEditeur(): ?Editeur
    {
        return $this->editeur;
    }

    public function setEditeur(?Editeur $editeur): static
    {
        $this->editeur = $editeur;

        return $this;
    }

    /** @return Auteur[] */
    public function getAuteurs(): Collection
    {
        return $this->auteurs;
    }

    public function addAuteur(Auteur $auteur): static
    {
        if (!$this->auteurs->contains($auteur)) {
            $this->auteurs->add($auteur);
        }

        return $this;
    }

    public function removeAuteur(Auteur $auteur): static
    {
        $this->auteurs->removeElement($auteur);

        return $this;
    }

    public function getTitreAffichage(): string
    {
        return sprintf('%s (%d)', $this->titre, $this->anneePublication ?? '-');
    }

    public function getDisponible(): int
    {
        // disponibilité = quantité - réservations ACTIVE - emprunts non retournés
        // Calcul via repository requête SQL
        return $this->quantite;
    }

    public function __toString(): string
    {
        return $this->titre;
    }
}