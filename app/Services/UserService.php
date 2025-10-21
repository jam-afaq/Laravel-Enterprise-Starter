<?php

namespace App\Services;

use App\Events\UserCreated;
use App\Events\UserUpdated;
use App\Events\UserDeleted;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserService
{
    private UserRepositoryInterface $userRepository;

    /**
     * @param UserRepositoryInterface $userRepository
     */
    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * @param array|null $with
     * @return Collection
     */
    public function getAllUsers(array $with = null): Collection
    {
        return $this->userRepository->all($with);
    }

    /**
     * @param int $perPage
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function getPaginatedUsers(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return $this->userRepository->paginate($perPage, null, ['*'], $filters);
    }

    /**
     * @param int $id
     * @return mixed
     */
    public function findUser(int $id): mixed
    {
        return $this->userRepository->findOrFail($id);
    }

    /**
     * @param array $data
     * @return mixed
     */
    public function createUser(array $data): mixed
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user = $this->userRepository->create($data);

        event(new UserCreated($user));

        return $user;
    }

    /**
     * @param int $id
     * @param array $data
     * @return mixed
     */
    public function updateUser(int $id, array $data): mixed
    {
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user = $this->userRepository->update($id, $data);

        event(new UserUpdated($user));

        return $user;
    }

    /**
     * @param int $id
     * @return bool|null
     */
    public function deleteUser(int $id): ?bool
    {
        $user = $this->findUser($id);
        $result = $this->userRepository->delete($id);

        if ($result) {
            event(new UserDeleted($user));
        }

        return $result;
    }

    /**
     * @param string $email
     * @return mixed
     */
    public function findByEmail(string $email): mixed
    {
        return $this->userRepository->findBy('email', $email);
    }
}
