<?php
require_once __DIR__ . '/User.php';

/**
 * Traveler Class (Entity - Subclass of User)
 * Represents customers who register, search, and book travel services.
 * Package: Domain (Entity)
 */
class Traveler extends User
{
    private ?string $passportNumber;
    private int $loyaltyPoints;

    public function __construct(
        string $name,
        string $email,
        string $passwordHash,
        string $phone,
        ?string $passportNumber = null,
        int $loyaltyPoints = 0,
        ?int $id = null,
        ?string $createdAt = null
    ) {
        parent::__construct($name, $email, $passwordHash, $phone, 'traveler', $id, $createdAt);
        $this->passportNumber = $passportNumber;
        $this->loyaltyPoints = $loyaltyPoints;
    }

    public function getPassportNumber(): ?string
    {
        return $this->passportNumber;
    }

    public function getLoyaltyPoints(): int
    {
        return $this->loyaltyPoints;
    }
}