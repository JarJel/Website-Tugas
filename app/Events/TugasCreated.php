<?php

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class TugasCreated implements ShouldBroadcast
{
    public $tugas;

    public function __construct($tugas)
    {
        $this->tugas = $tugas;
    }

    public function broadcastOn()
    {
        return new Channel('tugas-channel');
    }

    public function broadcastAs()
    {
        return 'tugas.created';
    }
}
