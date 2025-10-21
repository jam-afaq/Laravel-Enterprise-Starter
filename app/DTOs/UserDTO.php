<?php

namespace App\DTOs;

class UserDTO
{
    /**
     * @param int|null $id
     * @param string $name
     * @param string $email
     * @param string|null $password
     * @param string|null $emailVerifiedAt
     * @param string|null $createdAt
     * @param string|null $updatedAt
     */
    public function __construct(
        public readonly ?int $id = null,
        public readonly string $name = '',
        public readonly string $email = '',
        public readonly ?string $password = null,
        public readonly ?string $emailVerifiedAt = null,
        public readonly ?string $createdAt = null,
        public readonly ?string $updatedAt = null,
    ) {}

    /**
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            name: $data['name'] ?? '',
            email: $data['email'] ?? '',
            password: $data['password'] ?? null,
            emailVerifiedAt: $data['email_verified_at'] ?? null,
            createdAt: $data['created_at'] ?? null,
            updatedAt: $data['updated_at'] ?? null,
        );
    }

    /**
     * @param $user
     * @return self
     */
    public static function fromModel($user): self
    {
        return new self(
            id: $user->id,
            name: $user->name,
            email: $user->email,
            password: null, // Never expose password
            emailVerifiedAt: $user->email_verified_at?->toDateTimeString(),
            createdAt: $user->created_at?->toDateTimeString(),
            updatedAt: $user->updated_at?->toDateTimeString(),
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
            'email_verified_at' => $this->emailVerifiedAt,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ], fn($value) => $value !== null);
    }

    /**
     * @return array
     */
    public function toCreateArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
        ];
    }

    /**
     * @return array
     */
    public function toUpdateArray(): array
    {
        $data = [
            'name' => $this->name,
            'email' => $this->email,
        ];

        if ($this->password !== null) {
            $data['password'] = $this->password;
        }

        return $data;
    }
}
