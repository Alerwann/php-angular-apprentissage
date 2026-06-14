<?php
declare(strict_types=1);

namespace App\Entity;

class Personnage
{
    private int $id;
    private string $nameAliment;
    private int $quantity;
    private int $price;
    private string $quality = "good";

    public function __construct(
        int $id,
        string $nameAliment,
        int $quantity,
        int $price,
        string $quality = "good",
    ) {
        $this->id = $id;
        $this->nameAliment = $nameAliment;
        $this->setQuantity($quantity);
        $this->quality = $quality;
        $this->setPrice($price);
    }

    public function getNameAliment(): string
    {
        return $this->nameAliment;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): void
    {
        if ($quantity < 0) {
            throw new \InvalidArgumentException(
                "La quantité ne peut pas être négative.",
            );
        }
        $this->quantity = $quantity;
    }

    public function getQuality(): string
    {
        return $this->quality;
    }

    public function getPrice(): int
    {
        return $this->price;
    }

    public function setPrice(int $price): void
    {
        if ($price < 0) {
            throw new \InvalidArgumentException(
                "La quantité ne peut pas être négative.",
            );
        }
        $this->price = $price;
    }
}
