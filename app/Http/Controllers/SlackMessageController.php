<?php

use App\Services\SlackService;
use Illuminate\Http\Request;

class SlackMessageController
{
    protected $slackService;

    public function __construct(SlackService $slackService)
    {
        $this->slackService = $slackService;
    }

    public function store(Request $request)
    {
        $request->validate([
            'channel' => 'required|string',
            'text' => 'required|string',
            'team_id' => 'required|string', // 어떤 워크스페이스에 보낼지
        ]);

        // 현재 인증된 유저(Auth::user())와 team_id를 기반으로
        // 해당 워크스페이스의 Access Token을 가져옵니다.
        $token = $request->user()->connectedAccounts()
                         ->where('team_id', $request->team_id)
                         ->firstOrFail()->access_token;
                         
        // SlackService를 통해 메시지 전송
        $result = $this->slackService->postMessage($token, $request->channel, $request->text);

        if (!$result['ok']) {
            return response()->json($result, 400); // Slack 에러 반환
        }

        return response()->json($result, 201);
    }
    
    // index (메시지 목록) ...
}