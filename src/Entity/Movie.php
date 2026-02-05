<?php

namespace App\Entity;

use App\Entity\Category;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\MovieRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: MovieRepository::class)]
class Movie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[GROUPS(['movie:readAll'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[GROUPS(['movie:readAll','movie:readID'])]
    private ?string $title_movie = null;

    #[ORM\Column(type: Types::TEXT)]
    #[GROUPS(['movie:readAll','movie:readID'])]
    private ?string $synopsis_movie = null;

    #[ORM\Column(length: 255)]
    #[GROUPS(['movie:readID'])]
    private ?string $image_cover = null;

    #[ORM\Column]
   #[GROUPS(['movie:readAll','movie:readID'])]
    private ?\DateTimeImmutable $createdAt = null;

    /**
     * @var Collection<int, Category>
     */
    #[ORM\ManyToMany(targetEntity: Category::class, inversedBy: 'movies')]
  #[GROUPS(['movie:readAll','movie:readID'])]
    private Collection $category;

    /**
     * @var Collection<int, Director>
     */
    #[ORM\ManyToMany(targetEntity: Director::class, inversedBy: 'movies')]
    #[GROUPS(['movie:readAll','movie:readID'])]
    private Collection $directors;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'movies')]
    #[ORM\JoinColumn(nullable: false)]
    #[GROUPS(['movie:readID'])]
    private ?User $user = null;


    public function __construct()
    {
        $this->category = new ArrayCollection();
        $this->directors = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitleMovie(): ?string
    {
        return $this->title_movie;
    }

    public function setTitleMovie(string $title_movie): static
    {
        $this->title_movie = $title_movie;

        return $this;
    }

    public function getSynopsisMovie(): ?string
    {
        return $this->synopsis_movie;
    }

    public function setSynopsisMovie(string $synopsis_movie): static
    {
        $this->synopsis_movie = $synopsis_movie;

        return $this;
    }

    public function getImageCover(): ?string
    {
        return $this->image_cover;
    }

    public function setImageCover(string $image_cover): static
    {
        $this->image_cover = $image_cover;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    /**
     * @return Collection<int, Category>
     */
    public function getCategory(): Collection
    {
        return $this->category;
    }

    public function addCategory(Category $category): static
    {
        if (!$this->category->contains($category)) {
            $this->category->add($category);
        }

        return $this;
    }

    public function removeCategory(Category $category): static
    {
        $this->category->removeElement($category);

        return $this;
    }

    /**
     * @return Collection<int, Director>
     */
    public function getDirectors(): Collection
    {
        return $this->directors;
    }

    public function addDirector(Director $director): static
    {
        if (!$this->directors->contains($director)) {
            $this->directors->add($director);
        }

        return $this;
    }

    public function removeDirector(Director $director): static
    {
        $this->directors->removeElement($director);

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }
}
