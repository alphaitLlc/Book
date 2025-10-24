<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\String\Slugger\SluggerInterface;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Product
{
    public const MAX_TITLE_LENGTH = 255;
    public const MAX_SLUG_LENGTH = 255;
    public const MAX_SUBTITLE_LENGTH = 255;
    public const MAX_LINK_LENGTH = 255;
    public const MAX_MEDIA_LENGTH = 255;
    public const PRICE_PRECISION = 10;
    public const PRICE_SCALE = 2;
    public const RATING_PRECISION = 3;
    public const RATING_SCALE = 1;
    public const MAX_DISCOUNT = 100;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: self::MAX_TITLE_LENGTH)]
    #[Assert\NotBlank(message: "Le titre du produit est obligatoire")]
    #[Assert\Length(
        max: self::MAX_TITLE_LENGTH,
        maxMessage: "Le titre ne peut pas dépasser {{ limit }} caractères"
    )]
    private ?string $title = null;

    #[ORM\Column(type: Types::DECIMAL, precision: self::PRICE_PRECISION, scale: self::PRICE_SCALE)]
    #[Assert\NotBlank(message: "Le prix est obligatoire")]
    #[Assert\PositiveOrZero(message: "Le prix doit être positif")]
    private ?string $price = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    #[Assert\Range(
        min: 0,
        max: self::MAX_DISCOUNT,
        notInRangeMessage: "La réduction doit être entre {{ min }}% et {{ max }}%"
    )]
    private ?int $discount = null;

    #[ORM\Column(length: self::MAX_SLUG_LENGTH, unique: true)]
    private ?string $slug = null;

    #[ORM\Column(length: self::MAX_SUBTITLE_LENGTH)]
    #[Assert\Length(max: self::MAX_SUBTITLE_LENGTH)]
    private ?string $subtitle = null;
    
    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: "La description est obligatoire")]
    private ?string $description = null;

    #[ORM\Column(length: self::MAX_LINK_LENGTH, nullable: true)]
    #[Assert\Url(message: "Le lien doit être une URL valide")]
    private ?string $link = null;

    #[ORM\Column(length: self::MAX_MEDIA_LENGTH)]
    #[Assert\NotBlank(message: "L'image est obligatoire")]
    private ?string $image = null;

    #[ORM\Column(length: self::MAX_MEDIA_LENGTH, nullable: true)]
    private ?string $video = null;

    #[ORM\ManyToOne(inversedBy: 'products')]
    private ?User $user = null;

    #[ORM\ManyToOne(inversedBy: 'products')]
    #[Assert\NotNull(message: "La catégorie est obligatoire")]
    private ?Category $category = null;

    #[ORM\Column(type: Types::DECIMAL, precision: self::RATING_PRECISION, scale: self::RATING_SCALE, nullable: true)]
    #[Assert\Range(
        min: 0,
        max: 5,
        notInRangeMessage: "La note doit être entre {{ min }} et {{ max }}"
    )]
    private ?string $rating = null;

    #[ORM\Column(nullable: true)]
    #[Assert\PositiveOrZero(message: "Le nombre d'avis doit être positif")]
    private ?int $ratingCount = null;

    #[ORM\ManyToOne(inversedBy: 'products')]
    private ?Testimonials $testimonial = null;

    #[ORM\ManyToOne(inversedBy: 'products')]
    private ?Pricing $pricing = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $updatedAt = null;

    #[ORM\Column]
    private ?int $stock = null;

    private SluggerInterface $slugger;

    public function __construct(SluggerInterface $slugger)
    {
        $this->slugger = $slugger;
        $this->createdAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;
        return $this;
    }

    public function getPrice(): ?string
    {
        return $this->price;
    }

    public function setPrice(string $price): static
    {
        $this->price = $price;
        return $this;
    }

    public function getDiscount(): ?int
    {
        return $this->discount;
    }

    public function setDiscount(?int $discount): static
    {
        $this->discount = $discount;
        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): static
    {
        $this->slug = $slug;
        return $this;
    }

    public function getSubtitle(): ?string
    {
        return $this->subtitle;
    }

    public function setSubtitle(string $subtitle): static
    {
        $this->subtitle = $subtitle;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getLink(): ?string
    {
        return $this->link;
    }

    public function setLink(?string $link): static
    {
        $this->link = $link;
        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(string $image): static
    {
        $this->image = $image;
        return $this;
    }

    public function getVideo(): ?string
    {
        return $this->video;
    }

    public function setVideo(?string $video): static
    {
        $this->video = $video;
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

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): static
    {
        $this->category = $category;
        return $this;
    }

    public function getRating(): ?string
    {
        return $this->rating;
    }

    public function setRating(?string $rating): static
    {
        $this->rating = $rating;
        return $this;
    }

    public function getRatingCount(): ?int
    {
        return $this->ratingCount;
    }

    public function setRatingCount(?int $ratingCount): static
    {
        $this->ratingCount = $ratingCount;
        return $this;
    }

    public function getTestimonial(): ?Testimonials
    {
        return $this->testimonial;
    }

    public function setTestimonial(?Testimonials $testimonial): static
    {
        $this->testimonial = $testimonial;
        return $this;
    }

    public function getPricing(): ?Pricing
    {
        return $this->pricing;
    }

    public function setPricing(?Pricing $pricing): static
    {
        $this->pricing = $pricing;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeInterface $updatedAt): static
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    #[ORM\PreUpdate]
    public function updateTimestamps(): void
    {
        $this->updatedAt = new \DateTime();
    }

    /**
     * Calcule le prix après réduction
     */
    public function getFinalPrice(): ?string
    {
        if (null === $this->discount || $this->discount <= 0) {
            return $this->price;
        }

        $discountMultiplier = bcdiv((string)$this->discount, '100', self::PRICE_SCALE);
        $discountAmount = bcmul($this->price, $discountMultiplier, self::PRICE_SCALE);
        
        return bcsub($this->price, $discountAmount, self::PRICE_SCALE);
    }

    /**
     * Génère un slug à partir du titre
     */
    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function generateSlug(): void
    {
        if (empty($this->slug) && !empty($this->title)) {
            $slug = $this->slugger->slug($this->title)->lower();
            $this->slug = substr($slug, 0, self::MAX_SLUG_LENGTH);
        }
    }

    /**
     * Vérifie si le produit est en promotion
     */
    public function isOnSale(): bool
    {
        return $this->discount > 0 && $this->discount <= self::MAX_DISCOUNT;
    }

    /**
     * Retourne les informations principales du produit sous forme de tableau
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'price' => $this->price,
            'finalPrice' => $this->getFinalPrice(),
            'discount' => $this->discount,
            'image' => $this->image,
            'rating' => $this->rating
        ];
    }

    public function getStock(): ?int
    {
        return $this->stock;
    }

    public function setStock(int $stock): static
    {
        $this->stock = $stock;

        return $this;
    }
}