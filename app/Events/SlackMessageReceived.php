<?php

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use App\Models\User;

class SlackMessageReceived implements ShouldBroadcast
{
    public $user;
    public $messageData;

    public function __construct(User $user, array $messageData)
    {
        $this->user = $user;
        $this->messageData = $messageData;
    }

    // ⭐️ 중요: PrivateChannel을 사용하여 인증된 사용자에게만 전송
    public function broadcastOn()
    {
        return new PrivateChannel('user.' . $this->user->id);
    }

    // 이벤트 이름 (SwiftUI 클라이언트가 이 이름으로 수신)
    public function broadcastAs()
    {
        return 'slack.message.received';
    }
}