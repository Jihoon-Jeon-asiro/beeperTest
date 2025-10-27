<?php

use Illuminate\Http\Request;
use App\Jobs\ProcessSlackEvent;

class SlackEventController
{
    public function handle(Request $request)
    {
        // 1. URL 검증 (Slack이 처음 설정할 때 보내는 챌린지)
        if ($request->has('challenge')) {
            return $request->input('challenge');
        }

        // ⭐️ 중요: Slack Signature Verification (미들웨어로 분리 권장)
        // $this->verifySignature($request);

        $payload = $request->all();

        // 2. 즉시 200 OK 응답 (Slack은 3초 내 응답을 원함)
        // 실제 처리는 큐(Job)로 넘깁니다.
        ProcessSlackEvent::dispatch($payload);

        return response()->json(['status' => 'ok']);
    }
}