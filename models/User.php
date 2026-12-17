<?php
/**
 * User Class (Base Entity)
 * Represents shared identity attributes for Travelers and Administrators.
 * Package: Domain (Entity)
 */
class User
{
    protected ?int $id;
    protected string $name;
    protected string $email;
    protected string $passwordHash;
    protected string $phone;
    protected string $role;
    protected ?string $createdAt;

    public function __construct(
        string $name,
        string $email,
        string $passwordHash,
        string $phone,
        string $role = 'traveler',
        ?int $id = null,
        ?string $createdAt = null
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->passwordHash = $passwordHash;
        $this->phone = $phone;
        $this->role = $role;
        $this->createdAt = $createdAt;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }
}