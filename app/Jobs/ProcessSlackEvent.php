<?php

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\ConnectedAccount;
use App\Events\SlackMessageReceived; // Laravel 이벤트

class ProcessSlackEvent implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $payload;

    public function __construct(array $payload)
    {
        $this->payload = $payload;
    }

    public function handle()
    {
        $eventData = $this->payload['event'];
        $teamId = $this->payload['team_id'];

        // 1. 이벤트 타입 분석
        if ($eventData['type'] === 'message') {
            // 2. 이 이벤트를 수신해야 할 우리 앱의 사용자를 찾습니다.
            //    (team_id와 event.user 또는 event.channel을 기반으로)
            $account = ConnectedAccount::where('team_id', $teamId)->first(); // (로직 단순화)
            if (!$account) return;
            
            $user = $account->user;

            // 3. Laravel WebSocket (Pusher)으로 이벤트를 브로드캐스트합니다.
            //    채널은 '비공개 사용자 채널'이어야 합니다.
            broadcast(new SlackMessageReceived($user, $eventData));
        }
        
        // (channel_marked 등 다른 뱃지 관련 이벤트 처리)
    }
}