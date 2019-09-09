<?php

namespace App;

trait SyncTrait {
    /**
     * 
     */
    public function changeStatus(bool $status, $message = null)
    {
        $this->sync_status = $status;
        if(isset($message)){
            $this->sync_message = $message;
        }
    }
}