<?php

namespace App;

interface SyncModel {
    /**
     * 
     */
    public function setStatus(bool $status, $message = '');

    public function createSync(array $attributes, bool $sync = true);

    public function updateSync(array $attributes, bool $sync = true);

    public function deleteSync(bool $sync = true);
}