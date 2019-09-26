<?php

namespace App;

trait SyncTrait {
    /**
     * 
     */
    public function setStatus(bool $status, $message = null)
    {
        $this->sync_status = $status;
        $this->sync_message = $message;
        $this->save();
    }
}