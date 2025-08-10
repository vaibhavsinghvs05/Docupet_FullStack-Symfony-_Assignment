<?php
declare(strict_types=1);

namespace App\Entity;

use App\Repository\PetRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PetRepository::class)]
#[ORM\Table(name: 'dp_pet')]
class Pet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'bigint')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    #[Assert\NotBlank(message: "Pet name is required.")]
    private ?string $petName = null;

    #[ORM\Column(type: 'string', length: 32)]
    #[Assert\NotBlank(message: "Gender is required.")]
    #[Assert\Choice(choices: ['Male', 'Female'], message: "Gender must be Male or Female.")]
    private ?string $gender = null;

    #[ORM\Column(type: 'string', length: 50)]
    #[Assert\NotBlank(message: "Pet type is required.")]
    private ?string $petType = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $breed = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $dob = null;

    #[ORM\Column(type: 'integer', nullable: true)]
    private ?int $approxAge = null;

    #[ORM\Column(type: 'boolean')]
    private bool $isDangerous = false;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->isDangerous = false;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPetName(): ?string
    {
        return $this->petName;
    }

    public function setPetName(string $petName): static
    {
        $this->petName = $petName;
        return $this;
    }

    public function getGender(): ?string
    {
        return $this->gender;
    }

    public function setGender(string $gender): static
    {
        $this->gender = $gender;
        return $this;
    }

    public function getPetType(): ?string
    {
        return $this->petType;
    }

    public function setPetType(string $petType): static
    {
        $this->petType = $petType;
        return $this;
    }

    public function getBreed(): ?string
    {
        return $this->breed;
    }

    public function setBreed(?string $breed): static
    {
        $this->breed = $breed;
        return $this;
    }

    public function getDob(): ?\DateTimeImmutable
    {
        return $this->dob;
    }

    public function setDob(?\DateTimeImmutable $dob): static
    {
        $this->dob = $dob;
        return $this;
    }

    public function getApproxAge(): ?int
    {
        return $this->approxAge;
    }

    public function setApproxAge(?int $approxAge): static
    {
        $this->approxAge = $approxAge;
        return $this;
    }

    public function isDangerous(): bool
    {
        return $this->isDangerous;
    }

    public function setIsDangerous(bool $isDangerous): static
    {
        $this->isDangerous = $isDangerous;
        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    /**
     * Returns integer age in years:
     * - if DOB is set, Take from DOB
     * - otherwise return approxAge
     */
    public function getAge(): ?int
    {
        if ($this->dob instanceof \DateTimeImmutable) {
            $now = new \DateTimeImmutable();
            $diff = $now->diff($this->dob);
            return (int) $diff->y;
        }
        return $this->approxAge;
    }
}
