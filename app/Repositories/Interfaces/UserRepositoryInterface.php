<?php

namespace App\Repositories\Interfaces;

interface UserRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * @param string $status
     * @return mixed
     */
    public function getActiveUsers(string $status): mixed;
}
