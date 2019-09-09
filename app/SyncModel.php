<?php

namespace App;

interface SyncModel {
    /**
     * 
     */
    public function changeStatus(bool $status, $message = '');

    public function createSync(array $attributes, bool $sync = true);

    public function updateSync(array $attributes, bool $sync = true);

    public function deleteSync(bool $sync = true);
}